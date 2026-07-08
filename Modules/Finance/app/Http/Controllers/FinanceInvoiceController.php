<?php

namespace Modules\Finance\Http\Controllers;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Modules\Finance\Models\FinanceInvoice;
use Modules\Finance\Models\FinanceTransaction;
use Modules\Finance\Models\FinanceJournal;
use Modules\Finance\Models\FinanceSetting;
use Modules\Finance\Models\FinancePaymentAccount;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Facades\DB;

class FinanceInvoiceController extends Controller
{
    public function store(Request $request)
    {
        $userId = Auth::id();

        $validator = Validator::make($request->all(), [
            'type' => 'required|in:payable,receivable',
            'contact_name' => 'required|string|max:255',
            'amount' => 'required|numeric|min:1',
            'invoice_date' => 'required|date',
            'due_date' => 'nullable|date|after_or_equal:invoice_date',
            'description' => 'nullable|string',
            'currency_code' => 'required|string|size:3'
        ]);

        if ($validator->fails()) {
            return redirect()->back()->withErrors($validator)->withInput();
        }

        // --- Read settings ---
        $prefix     = FinanceSetting::get($userId, 'invoice_prefix', 'INV-');
        $ppnActive  = (bool) FinanceSetting::get($userId, 'ppn_active', false);
        $ppnRate    = (float) FinanceSetting::get($userId, 'ppn_rate', 11);
        $payTerms   = (int) FinanceSetting::get($userId, 'payment_terms', 0);

        // Generate Invoice Number using prefix + running counter
        $lastInvoice = FinanceInvoice::where('user_id', $userId)
            ->where('invoice_number', 'like', $prefix . '%')
            ->orderBy('id', 'desc')
            ->first();
        $nextNum = $lastInvoice
            ? ((int) substr($lastInvoice->invoice_number, strlen($prefix))) + 1
            : 1;
        $invNumber = $prefix . str_pad($nextNum, 5, '0', STR_PAD_LEFT);

        // --- Calculate tax ---
        $subtotal  = (float) $request->amount;
        $taxRate   = $ppnActive ? $ppnRate : 0;
        $taxAmount = round($subtotal * ($taxRate / 100), 2);
        $total     = $subtotal + $taxAmount;

        // --- Due date from settings if not provided ---
        $dueDate = $request->due_date;
        if (!$dueDate && $payTerms > 0) {
            $dueDate = date('Y-m-d', strtotime($request->invoice_date . " +{$payTerms} days"));
        }

        FinanceInvoice::create([
            'user_id'        => $userId,
            'type'           => $request->type,
            'invoice_number' => $invNumber,
            'contact_name'   => $request->contact_name,
            'description'    => $request->description,
            'subtotal'       => $subtotal,
            'tax_rate'       => $taxRate,
            'tax_amount'     => $taxAmount,
            'amount'         => $total,
            'paid_amount'    => 0,
            'invoice_date'   => $request->invoice_date,
            'due_date'       => $dueDate,
            'status'         => 'unpaid',
            'currency_code'  => $request->currency_code,
        ]);

        return redirect()->back()->with('success', 'Tagihan berhasil ditambahkan.');
    }

    public function pay(Request $request, $id)
    {
        $userId = Auth::id();
        $invoice = FinanceInvoice::where('user_id', $userId)->findOrFail($id);

        $validator = Validator::make($request->all(), [
            'amount' => 'required|numeric|min:1',
            'payment_date' => 'required|date',
            'payment_method' => 'required|string',
            'notes' => 'nullable|string'
        ]);

        if ($validator->fails()) {
            return redirect()->back()->withErrors($validator)->withInput();
        }

        $paymentAmount = $request->amount;
        
        // Cek jika payment melebihi sisa tagihan
        $remaining = $invoice->amount - $invoice->paid_amount;
        if ($paymentAmount > $remaining) {
            return redirect()->back()->withErrors(['amount' => 'Nominal bayar melebihi sisa tagihan.'])->withInput();
        }

        DB::beginTransaction();
        try {
            // Update invoice
            $invoice->paid_amount += $paymentAmount;
            if ($invoice->paid_amount >= $invoice->amount) {
                $invoice->status = 'paid';
            } else {
                $invoice->status = 'partial';
            }
            $invoice->save();

            // Buat Jurnal dan Transaksi jika mapping akun telah diset
            $journalId = null;
            $cashMapping = \Modules\Finance\Models\FinanceMapping::where('user_id', $userId)
                ->where('module_name', 'invoice')
                ->where('event_name', 'payment_cash')
                ->first();
                
            $arApMapping = \Modules\Finance\Models\FinanceMapping::where('user_id', $userId)
                ->where('module_name', 'invoice')
                ->where('event_name', $invoice->type === 'payable' ? 'ap_account' : 'ar_account')
                ->first();

            if ($cashMapping && $arApMapping) {
                $journal = FinanceJournal::create([
                    'user_id' => $userId,
                    'date' => $request->payment_date,
                    'reference_number' => 'PAY-' . $invoice->invoice_number,
                    'source_module' => 'invoice',
                    'description' => 'Pembayaran ' . ($invoice->type === 'payable' ? 'Utang' : 'Piutang') . ' - ' . $invoice->contact_name,
                ]);
                $journalId = $journal->id;

                if ($invoice->type === 'payable') {
                    // Bayar utang: Utang berkurang (Debit), Kas berkurang (Kredit)
                    FinanceTransaction::create([
                        'journal_id' => $journal->id,
                        'account_id' => $arApMapping->account_id,
                        'debit' => $paymentAmount,
                        'kredit' => 0,
                    ]);
                    FinanceTransaction::create([
                        'journal_id' => $journal->id,
                        'account_id' => $cashMapping->account_id,
                        'debit' => 0,
                        'kredit' => $paymentAmount,
                    ]);
                } else {
                    // Terima piutang: Kas bertambah (Debit), Piutang berkurang (Kredit)
                    FinanceTransaction::create([
                        'journal_id' => $journal->id,
                        'account_id' => $cashMapping->account_id,
                        'debit' => $paymentAmount,
                        'kredit' => 0,
                    ]);
                    FinanceTransaction::create([
                        'journal_id' => $journal->id,
                        'account_id' => $arApMapping->account_id,
                        'debit' => 0,
                        'kredit' => $paymentAmount,
                    ]);
                }
            }

            // Catat history cicilan
            \Modules\Finance\Models\FinanceInvoicePayment::create([
                'finance_invoice_id' => $invoice->id,
                'finance_journal_id' => $journalId,
                'amount' => $paymentAmount,
                'payment_date' => $request->payment_date,
                'payment_method' => $request->payment_method,
                'notes' => $request->notes
            ]);

            DB::commit();
            return redirect()->back()->with('success', 'Pembayaran tagihan berhasil dicatat.');
        } catch (\Exception $e) {
            DB::rollBack();
            return redirect()->back()->withErrors(['error' => 'Gagal mencatat pembayaran: ' . $e->getMessage()]);
        }
    }

    public function generatePdf($id)
    {
        $userId = Auth::id();
        $invoice = FinanceInvoice::where('user_id', $userId)->findOrFail($id);
        
        $payments = \Modules\Finance\Models\FinanceInvoicePayment::where('finance_invoice_id', $id)->get();
        
        $merchant = \App\Models\User::find($userId);

        $pdf = \Barryvdh\DomPDF\Facade\Pdf::loadView('finance::pdf.invoice', compact('invoice', 'payments', 'merchant'));
        
        return $pdf->download($invoice->invoice_number . '.pdf');
    }
}
