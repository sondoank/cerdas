<?php

use Illuminate\Support\Facades\Route;
use Modules\Finance\Http\Controllers\FinanceController;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
|
| Here is where you can register web routes for your application. These
| routes are loaded by the RouteServiceProvider within a group which
| contains the "web" middleware group. Now create something great!
|
*/

use Modules\Finance\Http\Controllers\AccountController;
use Modules\Finance\Http\Controllers\JournalController;
use Modules\Finance\Http\Controllers\MappingController;
use Modules\Finance\Http\Controllers\FinanceAiController;

Route::group(['middleware' => 'auth'], function () {
    // Halaman utama Finance — semua user yang login bisa akses
    Route::get('finance', [FinanceController::class, 'index'])->name('finance.dashboard');

    // Jurnal — semua user yang login bisa lihat & tambah transaksi
    Route::get('finance-journals/export', [JournalController::class, 'export'])->name('finance-journals.export');
    Route::resource('finance-journals', JournalController::class)->names('finance-journals');
    Route::post('finance-journals/{id}/approve', [JournalController::class, 'approve'])->name('finance-journals.approve');

    // Route khusus Admin/Owner (role_id === 1)
    Route::middleware([\Illuminate\Auth\Middleware\Authenticate::class])->group(function () {
        Route::group(['middleware' => function ($request, $next) {
            // Blokir akses untuk karyawan (role 3) ke pengaturan keuangan
            if (auth()->user()->role_id == 3) {
                abort(403, 'Akses ditolak. Hanya pemilik atau manajer yang dapat mengakses fitur ini.');
            }
            return $next($request);
        }], function () {
            Route::get('finance/analytics', [FinanceController::class, 'analytics'])->name('finance.analytics');
            Route::get('finance/export-pdf', [FinanceController::class, 'exportPdf'])->name('finance.exportPdf');
            Route::post('finance/set-pin', [FinanceController::class, 'setPin'])->name('finance.setPin');
            Route::post('finance/verify-pin', [FinanceController::class, 'verifyPin'])->name('finance.verifyPin');
            Route::resource('finance-accounts', AccountController::class)->names('finance-accounts');
            Route::resource('finance-mappings', MappingController::class)->names('finance-mappings');
            Route::resource('finance-invoices', \Modules\Finance\Http\Controllers\FinanceInvoiceController::class)->names('finance-invoices');
            Route::post('finance-invoices/{id}/pay', [\Modules\Finance\Http\Controllers\FinanceInvoiceController::class, 'pay'])->name('finance-invoices.pay');
            Route::get('finance-invoices/{id}/pdf', [\Modules\Finance\Http\Controllers\FinanceInvoiceController::class, 'generatePdf'])->name('finance-invoices.pdf');

            // AI Endpoints
            Route::post('finance/ai/scan-receipt', [FinanceAiController::class, 'scanReceipt'])->name('finance.ai.scan-receipt');
            Route::post('finance/ai/insight', [FinanceAiController::class, 'generateInsight'])->name('finance.ai.insight');
            Route::post('finance/ai/audit', [FinanceAiController::class, 'auditJournals'])->name('finance.ai.audit');
            Route::post('finance/ai/invoice-reminder', [FinanceAiController::class, 'invoiceReminder'])->name('finance.ai.invoice-reminder');
            Route::post('finance/ai/scan-invoice', [FinanceAiController::class, 'scanInvoice'])->name('finance.ai.scan-invoice');
            Route::post('finance/ai/cashflow-forecast', [FinanceAiController::class, 'cashflowForecast'])->name('finance.ai.cashflow-forecast');
            
            // AI Bank Recon Endpoints
            Route::post('finance/ai/scan-statement', [FinanceAiController::class, 'scanStatement'])->name('finance.ai.scan-statement');
            Route::post('finance/ai/smart-match-recon', [FinanceAiController::class, 'smartMatchRecon'])->name('finance.ai.smart-match-recon');
            Route::post('finance/ai/suggest-recon-journal', [FinanceAiController::class, 'suggestReconJournal'])->name('finance.ai.suggest-recon-journal');
            Route::post('finance/ai/save-recon-journal', [FinanceAiController::class, 'saveReconJournal'])->name('finance.ai.save-recon-journal');
            Route::post('finance/ai/audit-recon', [FinanceAiController::class, 'auditBankRecon'])->name('finance.ai.audit-recon');

            Route::get('finance-recon', [\Modules\Finance\Http\Controllers\BankReconciliationController::class, 'index'])->name('finance-recon.index');
            Route::post('finance-recon/upload', [\Modules\Finance\Http\Controllers\BankReconciliationController::class, 'uploadCsv'])->name('finance-recon.upload');
            Route::post('finance-recon/{id}/match', [\Modules\Finance\Http\Controllers\BankReconciliationController::class, 'manualMatch'])->name('finance-recon.match');

            // Finance Settings Routes
            Route::post('finance/settings', [\Modules\Finance\Http\Controllers\FinanceSettingsController::class, 'saveSettings'])->name('finance.settings.save');
            Route::post('finance/payment-accounts', [\Modules\Finance\Http\Controllers\FinanceSettingsController::class, 'storePaymentAccount'])->name('finance.payment-accounts.store');
            Route::patch('finance/payment-accounts/{id}/toggle', [\Modules\Finance\Http\Controllers\FinanceSettingsController::class, 'togglePaymentAccount'])->name('finance.payment-accounts.toggle');
            Route::delete('finance/payment-accounts/{id}', [\Modules\Finance\Http\Controllers\FinanceSettingsController::class, 'destroyPaymentAccount'])->name('finance.payment-accounts.destroy');
            Route::post('finance/budgets', [\Modules\Finance\Http\Controllers\FinanceSettingsController::class, 'saveBudget'])->name('finance.budgets.save');
            Route::delete('finance/budgets/{id}', [\Modules\Finance\Http\Controllers\FinanceSettingsController::class, 'destroyBudget'])->name('finance.budgets.destroy');
            Route::post('finance/close-period', [\Modules\Finance\Http\Controllers\FinanceSettingsController::class, 'closePeriod'])->name('finance.close-period');

            // Add currency (account) route
            Route::post('finance/accounts', [\Modules\Finance\Http\Controllers\AccountController::class, 'store'])->name('finance.accounts.store');

        });
    });
});

