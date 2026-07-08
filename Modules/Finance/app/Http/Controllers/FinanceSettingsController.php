<?php

namespace Modules\Finance\Http\Controllers;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Modules\Finance\Models\FinanceSetting;
use Modules\Finance\Models\FinancePaymentAccount;
use Modules\Finance\Models\FinanceBudget;
use Modules\Finance\Models\FinanceJournal;
use Illuminate\Support\Facades\DB;

class FinanceSettingsController extends Controller
{
    /**
     * Save general settings (tax, invoice, period).
     */
    public function saveSettings(Request $request)
    {
        $userId = auth()->id();

        $request->validate([
            'ppn_active'       => 'nullable|boolean',
            'ppn_rate'         => 'nullable|numeric|min:0|max:100',
            'pph_active'       => 'nullable|boolean',
            'pph_rate'         => 'nullable|numeric|min:0|max:100',
            'invoice_prefix'   => 'nullable|string|max:30',
            'payment_terms'    => 'nullable|integer|min:0',
            'invoice_terms'    => 'nullable|string|max:1000',
            'fiscal_year_start'=> 'nullable|integer|min:1|max:12',
            'fiscal_year_end'  => 'nullable|integer|min:1|max:12',
            'approval_threshold' => 'nullable|numeric|min:0',
        ]);

        $fields = [
            'ppn_active', 'ppn_rate', 'pph_active', 'pph_rate',
            'invoice_prefix', 'payment_terms', 'invoice_terms',
            'fiscal_year_start', 'fiscal_year_end', 'approval_threshold'
        ];

        // Security check for approval_threshold
        if ($request->has('approval_threshold')) {
            $user = auth()->user();
            if (!empty($user->finance_pin)) {
                $request->validate([
                    'old_pin' => 'required|string',
                ]);
                if ($request->old_pin !== $user->finance_pin) {
                    return redirect()->back()->withErrors(['old_pin' => 'PIN Keuangan yang dimasukkan salah.']);
                }
            }
        }

        foreach ($fields as $field) {
            if ($request->has($field)) {
                FinanceSetting::set($userId, $field, $request->input($field));
            }
        }

        return redirect()->back()->with('success', 'Pengaturan berhasil disimpan.');
    }

    /**
     * Store a new payment account (rekening bank).
     */
    public function storePaymentAccount(Request $request)
    {
        $userId = auth()->id();

        $request->validate([
            'bank_name'      => 'required|string|max:100',
            'account_number' => 'required|string|max:50',
            'account_holder' => 'required|string|max:100',
            'type'           => 'nullable|string|in:bank,ewallet,gateway',
        ]);

        FinancePaymentAccount::create([
            'user_id'        => $userId,
            'bank_name'      => $request->bank_name,
            'account_number' => $request->account_number,
            'account_holder' => $request->account_holder,
            'type'           => $request->type ?? 'bank',
            'is_active'      => true,
        ]);

        return redirect()->back()->with('success', 'Rekening berhasil ditambahkan.');
    }

    /**
     * Toggle active status of a payment account.
     */
    public function togglePaymentAccount($id)
    {
        $account = FinancePaymentAccount::where('user_id', auth()->id())->findOrFail($id);
        $account->is_active = !$account->is_active;
        $account->save();

        return redirect()->back()->with('success', 'Status rekening diperbarui.');
    }

    /**
     * Delete a payment account.
     */
    public function destroyPaymentAccount($id)
    {
        $account = FinancePaymentAccount::where('user_id', auth()->id())->findOrFail($id);
        $account->delete();

        return redirect()->back()->with('success', 'Rekening berhasil dihapus.');
    }

    /**
     * Save or update a budget entry for a specific account + month.
     */
    public function saveBudget(Request $request)
    {
        $userId = auth()->id();

        $request->validate([
            'finance_account_id' => 'required|integer|exists:finance_accounts,id',
            'year'               => 'required|integer|min:2020|max:2100',
            'month'              => 'required|integer|min:1|max:12',
            'budget_amount'      => 'required|numeric|min:0',
        ]);

        FinanceBudget::updateOrCreate(
            [
                'user_id'            => $userId,
                'finance_account_id' => $request->finance_account_id,
                'year'               => $request->year,
                'month'              => $request->month,
            ],
            ['budget_amount' => $request->budget_amount]
        );

        return redirect()->back()->with('success', 'Anggaran berhasil disimpan.');
    }

    /**
     * Delete a budget entry.
     */
    public function destroyBudget($id)
    {
        $budget = FinanceBudget::where('user_id', auth()->id())->findOrFail($id);
        $budget->delete();

        return redirect()->back()->with('success', 'Anggaran berhasil dihapus.');
    }

    /**
     * Lock all journals for a given year (Tutup Buku).
     */
    public function closePeriod(Request $request)
    {
        $request->validate([
            'year' => 'required|integer|min:2020|max:2100',
            'pin'  => 'required|string',
        ]);

        $user = auth()->user();

        if (empty($user->finance_pin)) {
            return redirect()->back()->withErrors(['pin' => 'Anda belum mengatur PIN Keuangan.']);
        }

        if ($request->pin !== $user->finance_pin) {
            return redirect()->back()->withErrors(['pin' => 'PIN yang Anda masukkan salah.']);
        }

        $count = FinanceJournal::where('user_id', $user->id)
            ->whereYear('date', $request->year)
            ->where('is_locked', false)
            ->update(['is_locked' => true]);

        return redirect()->back()->with('success', "Tutup Buku tahun {$request->year} berhasil. {$count} jurnal telah dikunci.");
    }
}
