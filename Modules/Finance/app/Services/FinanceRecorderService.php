<?php

namespace Modules\Finance\Services;

use Modules\Finance\Models\FinanceJournal;
use Modules\Finance\Models\FinanceMapping;
use Modules\Finance\Models\FinanceTransaction;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;

class FinanceRecorderService
{
    /**
     * Catat jurnal otomatis dari modul POS saat checkout berhasil.
     *
     * @param int $ownerId  User ID pemilik toko (bukan kasir)
     * @param float $total  Total transaksi
     * @param string $paymentMethod  Metode bayar (cash/qris/transfer)
     * @param int $orderId  ID cart/order untuk referensi
     */
    public static function recordPosCheckout(int $ownerId, float $total, string $paymentMethod, int $orderId): void
    {
        try {
            // Cari mapping: POS → Kas (debit) dan POS → Pendapatan (kredit)
            $cashMapping = FinanceMapping::where('user_id', $ownerId)
                ->where('module_name', 'pos')
                ->where('event_name', 'sale_cash')
                ->first();

            $revenueMapping = FinanceMapping::where('user_id', $ownerId)
                ->where('module_name', 'pos')
                ->where('event_name', 'sale_revenue')
                ->first();

            // Jika mapping belum diatur, skip pencatatan
            if (!$cashMapping || !$revenueMapping) {
                return;
            }

            DB::beginTransaction();

            $journal = FinanceJournal::create([
                'user_id' => $ownerId,
                'date' => now()->toDateString(),
                'reference_number' => 'POS-' . str_pad($orderId, 6, '0', STR_PAD_LEFT),
                'source_module' => 'pos',
                'description' => __('Penjualan POS Kasir') . ' (' . strtoupper($paymentMethod) . ') #' . $orderId,
            ]);

            // Debit: Kas/Bank bertambah
            FinanceTransaction::create([
                'journal_id' => $journal->id,
                'account_id' => $cashMapping->account_id,
                'debit' => $total,
                'kredit' => 0,
            ]);

            // Kredit: Pendapatan bertambah
            FinanceTransaction::create([
                'journal_id' => $journal->id,
                'account_id' => $revenueMapping->account_id,
                'debit' => 0,
                'kredit' => $total,
            ]);

            DB::commit();

        } catch (\Exception $e) {
            DB::rollBack();
            Log::error('Finance Auto-Record POS Error: ' . $e->getMessage());
            // Tidak throw exception agar tidak mengganggu checkout
        }
    }

    /**
     * Catat jurnal otomatis dari modul HRD saat payroll diproses.
     *
     * @param int $ownerId  User ID pemilik bisnis
     * @param float $totalDisbursed  Total gaji yang dibayarkan
     * @param int $payrollRunId  ID payroll run untuk referensi
     * @param string $periodStart  Periode mulai
     * @param string $periodEnd  Periode akhir
     */
    public static function recordPayrollRun(int $ownerId, float $totalDisbursed, int $payrollRunId, string $periodStart, string $periodEnd): void
    {
        try {
            if ($totalDisbursed <= 0) {
                return;
            }

            // Cari mapping: HR → Beban Gaji (debit) dan HR → Kas (kredit)
            $expenseMapping = FinanceMapping::where('user_id', $ownerId)
                ->where('module_name', 'hr')
                ->where('event_name', 'payroll_expense')
                ->first();

            $cashMapping = FinanceMapping::where('user_id', $ownerId)
                ->where('module_name', 'hr')
                ->where('event_name', 'payroll_cash')
                ->first();

            // Jika mapping belum diatur, skip pencatatan
            if (!$expenseMapping || !$cashMapping) {
                return;
            }

            DB::beginTransaction();

            $journal = FinanceJournal::create([
                'user_id' => $ownerId,
                'date' => now()->toDateString(),
                'reference_number' => 'PAYROLL-' . str_pad($payrollRunId, 4, '0', STR_PAD_LEFT),
                'source_module' => 'hr',
                'description' => __('Pembayaran Gaji Karyawan') . ' (' . $periodStart . ' s/d ' . $periodEnd . ')',
            ]);

            // Debit: Beban Gaji bertambah
            FinanceTransaction::create([
                'journal_id' => $journal->id,
                'account_id' => $expenseMapping->account_id,
                'debit' => $totalDisbursed,
                'kredit' => 0,
            ]);

            // Kredit: Kas berkurang
            FinanceTransaction::create([
                'journal_id' => $journal->id,
                'account_id' => $cashMapping->account_id,
                'debit' => 0,
                'kredit' => $totalDisbursed,
            ]);

            DB::commit();

        } catch (\Exception $e) {
            DB::rollBack();
            Log::error('Finance Auto-Record Payroll Error: ' . $e->getMessage());
            // Tidak throw exception agar tidak mengganggu proses payroll
        }
    }
}
