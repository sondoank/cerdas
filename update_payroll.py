import re

filepath = '/www/wwwroot/aiwhat.in/aiweb/Modules/Attendance/app/Http/Controllers/AttendanceController.php'
with open(filepath, 'r') as f:
    content = f.read()

old_code = """        $payrollRun->update(['total_disbursed' => $totalDisbursed]);"""
new_code = """        $payrollRun->update(['total_disbursed' => $totalDisbursed]);

        // AUTO-JOURNALING KE MODUL FINANCE (Jika aktif dan mapping beban gaji tersedia)
        if (class_exists(\Modules\Finance\Models\FinanceTransaction::class)) {
            $expenseMapping = \Modules\Finance\Models\FinanceMapping::where('user_id', $userId)
                ->where('module', 'hrd')
                ->where('action', 'payroll_expense')
                ->first();
                
            $cashMapping = \Modules\Finance\Models\FinanceMapping::where('user_id', $userId)
                ->where('module', 'hrd')
                ->where('action', 'payroll_cash')
                ->first();

            if ($expenseMapping && $cashMapping && $totalDisbursed > 0) {
                // Buat Journal Entry
                $journal = \Modules\Finance\Models\FinanceJournal::create([
                    'user_id' => $userId,
                    'date' => now(),
                    'reference' => 'PAYROLL-' . $year . str_pad($month, 2, '0', STR_PAD_LEFT) . '-' . time(),
                    'description' => 'Pembayaran Gaji Karyawan Periode ' . $month . '/' . $year,
                    'amount' => $totalDisbursed,
                ]);

                // Debit: Beban Gaji (Expense)
                \Modules\Finance\Models\FinanceTransaction::create([
                    'journal_id' => $journal->id,
                    'account_id' => $expenseMapping->account_id,
                    'debit' => $totalDisbursed,
                    'kredit' => 0,
                    'description' => 'Beban Gaji Periode ' . $month . '/' . $year,
                ]);

                // Kredit: Kas / Bank (Asset)
                \Modules\Finance\Models\FinanceTransaction::create([
                    'journal_id' => $journal->id,
                    'account_id' => $cashMapping->account_id,
                    'debit' => 0,
                    'kredit' => $totalDisbursed,
                    'description' => 'Pembayaran Gaji Periode ' . $month . '/' . $year,
                ]);
            }
        }"""

content = content.replace(old_code, new_code)

with open(filepath, 'w') as f:
    f.write(content)

print("Auto journaling HR Payroll injected")
