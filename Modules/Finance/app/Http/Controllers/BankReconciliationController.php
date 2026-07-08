<?php

namespace Modules\Finance\Http\Controllers;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Modules\Finance\Models\FinanceBankStatement;
use Modules\Finance\Models\FinanceJournal;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class BankReconciliationController extends Controller
{
    public function index()
    {
        $userId = Auth::id();
        $statements = FinanceBankStatement::with('journal')->where('user_id', $userId)->orderBy('transaction_date', 'desc')->get();
        return response()->json($statements);
    }

    public function uploadCsv(Request $request)
    {
        $request->validate([
            'csv_file' => 'required|file|mimes:csv,txt|max:2048'
        ]);

        $userId = Auth::id();
        $file = $request->file('csv_file');
        $csvData = file_get_contents($file);
        $rows = array_map("str_getcsv", explode("\n", $csvData));
        $header = array_shift($rows);

        DB::beginTransaction();
        try {
            $count = 0;
            foreach ($rows as $row) {
                if (count($row) < 4) continue;
                
                // Asumsi format CSV: Tanggal, Deskripsi, Nominal, Tipe(debit/kredit)
                // Tanggal format YYYY-MM-DD
                $date = date('Y-m-d', strtotime($row[0]));
                $description = $row[1];
                $amount = (float) str_replace(['Rp', ',', '.'], '', $row[2]);
                $type = strtolower(trim($row[3])); // debit / credit

                if ($amount <= 0) continue;

                FinanceBankStatement::create([
                    'user_id' => $userId,
                    'transaction_date' => $date,
                    'description' => $description,
                    'amount' => $amount,
                    'type' => $type === 'kredit' || $type === 'credit' ? 'credit' : 'debit',
                    'status' => 'unmatched'
                ]);
                $count++;
            }
            DB::commit();
            
            // Trigger Auto-Match
            $this->autoMatch();

            return redirect()->back()->with('success', "$count baris mutasi bank berhasil diunggah dan di-auto-match.");
        } catch (\Exception $e) {
            DB::rollBack();
            return redirect()->back()->withErrors(['error' => 'Gagal memproses CSV: ' . $e->getMessage()]);
        }
    }

    public function autoMatch()
    {
        $userId = Auth::id();
        $unmatchedStatements = FinanceBankStatement::where('user_id', $userId)
            ->where('status', 'unmatched')
            ->get();

        foreach ($unmatchedStatements as $stmt) {
            // Cari jurnal di hari yang sama dengan nominal yang sama
            $journals = FinanceJournal::with('transactions')->where('user_id', $userId)
                ->whereDate('date', $stmt->transaction_date)
                ->get();

            foreach ($journals as $journal) {
                // Periksa apakah jurnal ini sudah di-match oleh statement lain
                $isAlreadyMatched = FinanceBankStatement::where('matched_journal_id', $journal->id)->exists();
                if ($isAlreadyMatched) continue;

                $totalDebit = $journal->transactions->sum('debit');
                $totalKredit = $journal->transactions->sum('kredit');
                
                // Asumsi: 
                // Jika bank bilang 'credit' (uang masuk bank), maka di sistem kita harusnya Kas bertambah (Debit = nominal)
                // Jika bank bilang 'debit' (uang keluar bank), maka di sistem kita Kas berkurang (Kredit = nominal)
                
                if ($stmt->type === 'credit' && $totalDebit == $stmt->amount) {
                    $stmt->matched_journal_id = $journal->id;
                    $stmt->status = 'matched';
                    $stmt->save();
                    break;
                }
                
                if ($stmt->type === 'debit' && $totalKredit == $stmt->amount) {
                    $stmt->matched_journal_id = $journal->id;
                    $stmt->status = 'matched';
                    $stmt->save();
                    break;
                }
            }
        }
    }

    public function manualMatch(Request $request, $id)
    {
        $stmt = FinanceBankStatement::findOrFail($id);
        $stmt->matched_journal_id = $request->journal_id;
        $stmt->status = 'matched';
        $stmt->save();
        return redirect()->back()->with('success', 'Mutasi berhasil dicocokkan manual.');
    }
}
