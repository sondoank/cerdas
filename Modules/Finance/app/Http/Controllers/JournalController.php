<?php

namespace Modules\Finance\Http\Controllers;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Inertia\Inertia;
use Modules\Finance\Models\FinanceJournal;
use Modules\Finance\Models\FinanceTransaction;
use Modules\Finance\Models\FinanceBudget;

class JournalController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        //return view('finance::index');
        return Inertia::render('Finance::Index');
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('finance::create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'date' => 'required|date',
            'reference_number' => 'nullable|string|max:100',
            'description' => 'required|string|max:255',
            'attachment' => 'nullable|file|mimes:jpeg,png,jpg,pdf|max:2048',
            'transactions' => 'required|array|min:2',
            'transactions.*.account_id' => 'required|exists:finance_accounts,id',
            'transactions.*.type' => 'required|in:debit,credit',
            'transactions.*.amount' => 'required|numeric|min:0.01',
        ]);

        // Validate Balance
        $totalDebit = 0;
        $totalCredit = 0;
        foreach ($validated['transactions'] as $trx) {
            if ($trx['type'] === 'debit') $totalDebit += $trx['amount'];
            else $totalCredit += $trx['amount'];
        }

        // Float comparison check
        if (abs($totalDebit - $totalCredit) > 0.001) {
            return redirect()->back()->with('error', __('Total Debit dan Kredit harus seimbang (balance).'));
        }

        // --- Budget check for expense accounts ---
        $currentYear  = (int) date('Y');
        $currentMonth = (int) date('n');
        $budgetWarnings = [];
        foreach ($validated['transactions'] as $trx) {
            if ($trx['type'] !== 'debit') continue;
            $account = \Modules\Finance\Models\FinanceAccount::find($trx['account_id']);
            if (!$account || $account->type !== 'expense') continue;

            $budget = FinanceBudget::where('user_id', auth()->id())
                ->where('finance_account_id', $trx['account_id'])
                ->where('year', $currentYear)
                ->where('month', $currentMonth)
                ->first();

            if ($budget) {
                $currentSpend = abs($account->balance);
                $newTotal = $currentSpend + $trx['amount'];
                if ($newTotal > $budget->budget_amount) {
                    $budgetWarnings[] = "Akun '{$account->name}': Anggaran Rp " . number_format($budget->budget_amount, 0, ',', '.') . ", total pengeluaran akan menjadi Rp " . number_format($newTotal, 0, ',', '.');
                }
            }
        }

        if (!empty($budgetWarnings)) {
            $warnMsg = 'Peringatan Anggaran Terlampaui: ' . implode('; ', $budgetWarnings);
            return redirect()->back()->with('budget_warning', $warnMsg)->withInput();
        }

        try {
            DB::beginTransaction();
            
            $attachmentPath = null;
            if ($request->hasFile('attachment')) {
                $attachmentPath = $request->file('attachment')->store('finance_proofs', 'public');
            }

            // Approval logic: if amount >= threshold, it's pending
            $threshold = \Modules\Finance\Models\FinanceSetting::get(auth()->id(), 'approval_threshold', 1000000);
            $approvalStatus = $totalDebit >= $threshold ? 'pending' : 'approved';

            $journal = FinanceJournal::create([
                'user_id' => auth()->id(),
                'date' => $validated['date'],
                'reference_number' => $validated['reference_number'],
                'source_module' => 'manual',
                'description' => $validated['description'],
                'attachment_path' => $attachmentPath,
                'approval_status' => $approvalStatus,
            ]);

            foreach ($validated['transactions'] as $trx) {
                FinanceTransaction::create([
                    'journal_id' => $journal->id,
                    'account_id' => $trx['account_id'],
                    'debit' => $trx['type'] === 'debit' ? $trx['amount'] : 0,
                    'kredit' => $trx['type'] === 'credit' ? $trx['amount'] : 0,
                ]);
            }

            DB::commit();
            
            if ($approvalStatus === 'pending') {
                return redirect()->back()->with('success', __('Jurnal manual ditambahkan, tapi status MENUNGGU PERSETUJUAN (karena nominal besar).'));
            }
            return redirect()->back()->with('success', __('Jurnal manual berhasil ditambahkan.'));

        } catch (\Exception $e) {
            DB::rollBack();
            return redirect()->back()->with('error', __('Terjadi kesalahan saat menyimpan jurnal: ') . $e->getMessage());
        }
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy($id)
    {
        $journal = FinanceJournal::where('user_id', auth()->id())->findOrFail($id);

        if ($journal->is_locked) {
            return redirect()->back()->with('error', __('Jurnal ini telah dikunci (Tutup Buku) dan tidak bisa dihapus.'));
        }

        $journal->delete();

        return redirect()->back()->with('success', __('Jurnal berhasil dihapus.'));
    }

    /**
     * Approve a pending journal.
     */
    public function approve(Request $request, $id)
    {
        $request->validate(['pin' => 'required|string']);
        $user = auth()->user();

        if (empty($user->finance_pin)) {
            return redirect()->back()->with('error', __('Anda belum mengatur PIN Keuangan. Silakan atur terlebih dahulu.'));
        }

        if ($request->pin !== $user->finance_pin) {
            return redirect()->back()->with('error', __('PIN yang Anda masukkan salah.'));
        }

        $journal = FinanceJournal::where('user_id', $user->id)->findOrFail($id);
        $journal->approval_status = 'approved';
        $journal->save();

        return redirect()->back()->with('success', __('Jurnal berhasil disetujui.'));
    }

    /**
     * Export Journals to Excel/CSV
     */
    public function export(Request $request)
    {
        $format = $request->query('format', 'xlsx');
        $userId = auth()->id();

        $journals = FinanceJournal::with(['transactions.account'])
            ->where('user_id', $userId)
            ->orderBy('date', 'desc')
            ->get();

        $exportData = collect();

        foreach ($journals as $journal) {
            foreach ($journal->transactions as $trx) {
                $exportData->push([
                    'Tanggal' => \Carbon\Carbon::parse($journal->date)->format('Y-m-d'),
                    'No_Referensi' => $journal->reference_number,
                    'Keterangan_Jurnal' => $journal->description,
                    'Kategori_Akun' => $trx->account ? $trx->account->name : '-',
                    'Debit' => $trx->debit > 0 ? 'Rp ' . number_format($trx->debit, 0, ',', '.') : '-',
                    'Kredit' => $trx->kredit > 0 ? 'Rp ' . number_format($trx->kredit, 0, ',', '.') : '-',
                ]);
            }
        }

        $fileName = 'Riwayat_Transaksi_Keuangan_' . date('Ymd_His') . '.' . $format;
        return (new \Rap2hpoutre\FastExcel\FastExcel($exportData))->download($fileName);
    }
}
