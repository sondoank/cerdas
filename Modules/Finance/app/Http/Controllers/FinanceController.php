<?php

namespace Modules\Finance\Http\Controllers;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Inertia\Inertia;
use Modules\Finance\Models\FinanceAccount;
use Modules\Finance\Models\FinanceJournal;
use Modules\Finance\Models\FinanceMapping;
use Modules\Finance\Models\FinanceInvoice;
use Modules\Finance\Models\FinanceSetting;
use Modules\Finance\Models\FinancePaymentAccount;
use Modules\Finance\Models\FinanceBudget;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Support\Facades\DB;

class FinanceController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $user = auth()->user();
        $userId = $user->id;
        
        $accounts = FinanceAccount::where('user_id', $userId)->get();
        $isAutoSeeded = false;

        if ($accounts->isEmpty()) {
            $industryProfile = $user->industry_profile ?? 'corporate';
            $this->seedDefaultAccounts($userId, $industryProfile);
            $accounts = FinanceAccount::where('user_id', $userId)->get();
            $isAutoSeeded = true;
        }

        // Calculate Balances Grouped By Currency
        $balancesByCurrency = [];
        
        foreach ($accounts as $account) {
            $currency = $account->currency_code ?? 'IDR';
            if (!isset($balancesByCurrency[$currency])) {
                $balancesByCurrency[$currency] = [
                    'totalKas' => 0,
                    'totalPendapatan' => 0,
                    'totalPengeluaran' => 0
                ];
            }
            
            if ($account->type === 'asset') {
                $balancesByCurrency[$currency]['totalKas'] += $account->balance;
            } elseif ($account->type === 'revenue') {
                $balancesByCurrency[$currency]['totalPendapatan'] += $account->balance;
            } elseif ($account->type === 'expense') {
                $balancesByCurrency[$currency]['totalPengeluaran'] += $account->balance;
            }
        }

        $journals = FinanceJournal::with(['transactions.account'])->where('user_id', $userId)->latest()->take(50)->get();
        $mappings = FinanceMapping::with('account')->where('user_id', $userId)->get();
        $invoices = FinanceInvoice::where('user_id', $userId)->orderBy('invoice_date', 'desc')->get();
        
        $recons = \Modules\Finance\Models\FinanceBankStatement::with('journal')->where('user_id', $userId)->orderBy('transaction_date', 'desc')->get();

        // Fetch Suppliers from Inventory Module
        $suppliers = [];
        if (class_exists(\Modules\Inventory\Models\InventorySupplier::class)) {
            $suppliers = \Modules\Inventory\Models\InventorySupplier::where('user_id', $userId)->pluck('name')->toArray();
        }

        // Fetch Customers from CRM
        $customers = [];
        if (class_exists(\App\Models\Contact::class)) {
            try {
                \App\Models\Contact::init();
                $contactModel = new \App\Models\Contact();
                $contactModel->setTable("zu{$userId}_contacts");
                $customers = $contactModel->pluck('name')->toArray();
            } catch (\Exception $e) {
                // Ignore if table doesn't exist yet
            }
        }

        // Load settings
        $settingsKeys = [
            'ppn_active', 'ppn_rate', 'pph_active', 'pph_rate',
            'invoice_prefix', 'payment_terms', 'invoice_terms',
            'fiscal_year_start', 'fiscal_year_end',
        ];
        $settingsRaw = \Modules\Finance\Models\FinanceSetting::where('user_id', $userId)
            ->whereIn('key', $settingsKeys)->get()->pluck('value', 'key');
        $financeSettings = [
            'ppn_active'        => (bool) ($settingsRaw['ppn_active'] ?? false),
            'ppn_rate'          => (float) ($settingsRaw['ppn_rate'] ?? 11),
            'pph_active'        => (bool) ($settingsRaw['pph_active'] ?? false),
            'pph_rate'          => (float) ($settingsRaw['pph_rate'] ?? 2.5),
            'invoice_prefix'    => $settingsRaw['invoice_prefix'] ?? 'INV-',
            'payment_terms'     => (int) ($settingsRaw['payment_terms'] ?? 0),
            'invoice_terms'     => $settingsRaw['invoice_terms'] ?? '',
            'fiscal_year_start' => (int) ($settingsRaw['fiscal_year_start'] ?? 1),
            'fiscal_year_end'   => (int) ($settingsRaw['fiscal_year_end'] ?? 12),
        ];

        // Load payment accounts
        $paymentAccounts = \Modules\Finance\Models\FinancePaymentAccount::where('user_id', $userId)->get();

        // Load budgets with account info for current year/month
        $currentYear  = (int) date('Y');
        $currentMonth = (int) date('n');
        $budgets = \Modules\Finance\Models\FinanceBudget::with('account')
            ->where('user_id', $userId)
            ->where('year', $currentYear)
            ->where('month', $currentMonth)
            ->get()
            ->map(function ($b) {
                return [
                    'id'             => $b->id,
                    'account_id'     => $b->finance_account_id,
                    'account_name'   => $b->account->name ?? 'Tidak Diketahui',
                    'budget_amount'  => (float) $b->budget_amount,
                    'actual_amount'  => (float) ($b->account ? abs($b->account->balance) : 0),
                    'year'           => $b->year,
                    'month'          => $b->month,
                ];
            });

        return Inertia::render('Finance::Index', [
            'accounts'        => $accounts,
            'journals'        => $journals,
            'mappings'        => $mappings,
            'invoices'        => $invoices,
            'recons'          => $recons,
            'balancesByCurrency' => $balancesByCurrency,
            'isAutoSeeded'    => $isAutoSeeded,
            'hasFinancePin'   => !empty($user->finance_pin),
            'industryProfile' => $user->industry_profile ?? 'corporate',
            'systemSuppliers' => $suppliers,
            'systemCustomers' => $customers,
            'financeSettings' => $financeSettings,
            'paymentAccounts' => $paymentAccounts,
            'budgets'         => $budgets,
        ]);
    }

    private function seedDefaultAccounts($userId, $industryProfile)
    {
        $baseAccounts = [
            ['code' => '1100', 'name' => 'Kas Utama', 'type' => 'asset'],
            ['code' => '1200', 'name' => 'Rekening Bank', 'type' => 'asset'],
            ['code' => '3100', 'name' => 'Modal Awal', 'type' => 'equity'],
            ['code' => '5100', 'name' => 'Beban Gaji Karyawan', 'type' => 'expense'],
            ['code' => '5200', 'name' => 'Beban Listrik & Air', 'type' => 'expense'],
            ['code' => '5300', 'name' => 'Beban Operasional Lainnya', 'type' => 'expense'],
        ];

        $industryAccounts = [];

        switch ($industryProfile) {
            case 'fnb':
                $industryAccounts = [
                    ['code' => '1110', 'name' => 'Kasir Depan', 'type' => 'asset'],
                    ['code' => '4100', 'name' => 'Pendapatan Makanan & Minuman', 'type' => 'revenue'],
                    ['code' => '5400', 'name' => 'Beban Bahan Baku (HPP)', 'type' => 'expense'],
                    ['code' => '5500', 'name' => 'Beban Sewa Tempat', 'type' => 'expense'],
                ];
                break;
            case 'school':
                $industryAccounts = [
                    ['code' => '1110', 'name' => 'Kas Yayasan', 'type' => 'asset'],
                    ['code' => '4100', 'name' => 'Pendapatan SPP', 'type' => 'revenue'],
                    ['code' => '4200', 'name' => 'Pendapatan Uang Gedung', 'type' => 'revenue'],
                    ['code' => '5400', 'name' => 'Beban Fasilitas Sekolah', 'type' => 'expense'],
                ];
                break;
            case 'healthcare':
                $industryAccounts = [
                    ['code' => '1110', 'name' => 'Kasir Klinik', 'type' => 'asset'],
                    ['code' => '4100', 'name' => 'Pendapatan Jasa Medis', 'type' => 'revenue'],
                    ['code' => '4200', 'name' => 'Pendapatan Obat-obatan', 'type' => 'revenue'],
                    ['code' => '5400', 'name' => 'Beban Bahan Medis', 'type' => 'expense'],
                ];
                break;
            case 'corporate':
            default:
                $industryAccounts = [
                    ['code' => '4100', 'name' => 'Pendapatan Penjualan / Jasa', 'type' => 'revenue'],
                    ['code' => '5400', 'name' => 'Beban Iklan & Marketing', 'type' => 'expense'],
                    ['code' => '5500', 'name' => 'Beban Peralatan Kantor', 'type' => 'expense'],
                ];
                break;
        }

        $allAccounts = array_merge($baseAccounts, $industryAccounts);
        
        foreach ($allAccounts as $acc) {
            FinanceAccount::create([
                'user_id' => $userId,
                'code' => $acc['code'],
                'name' => $acc['name'],
                'type' => $acc['type']
            ]);
        }
    }

    public function analytics(Request $request)
    {
        $userId = auth()->id();
        $year = date('Y');
        $currency = $request->query('currency', 'IDR');
        
        // 1. Chart Laba/Rugi (Profit & Loss)
        $transactions = DB::table('finance_transactions')
            ->join('finance_journals', 'finance_transactions.journal_id', '=', 'finance_journals.id')
            ->join('finance_accounts', 'finance_transactions.account_id', '=', 'finance_accounts.id')
            ->where('finance_journals.user_id', $userId)
            ->whereYear('finance_journals.date', $year)
            ->where('finance_accounts.currency_code', $currency)
            ->select(
                DB::raw('MONTH(finance_journals.date) as month'),
                'finance_accounts.type',
                DB::raw('SUM(finance_transactions.debit) as total_debit'),
                DB::raw('SUM(finance_transactions.kredit) as total_kredit')
            )
            ->groupBy('month', 'finance_accounts.type')
            ->get();

        $monthlyData = [];
        for ($i = 1; $i <= 12; $i++) {
            $monthlyData[$i] = ['revenue' => 0, 'expense' => 0];
        }

        foreach ($transactions as $t) {
            if ($t->type === 'revenue') {
                $monthlyData[$t->month]['revenue'] += ($t->total_kredit - $t->total_debit);
            } elseif ($t->type === 'expense') {
                $monthlyData[$t->month]['expense'] += ($t->total_debit - $t->total_kredit);
            }
        }

        // 2. Neraca (Balance Sheet)
        $accounts = FinanceAccount::where('user_id', $userId)->where('currency_code', $currency)->get();
        $assets = [];
        $liabilities = [];
        $equities = [];
        $totalAssets = 0;
        $totalLiabilities = 0;
        $totalEquities = 0;

        foreach ($accounts as $account) {
            $bal = $account->balance;
            if ($account->type === 'asset' && $bal > 0) {
                $assets[] = ['name' => $account->name, 'balance' => $bal];
                $totalAssets += $bal;
            } elseif ($account->type === 'liability' && $bal > 0) {
                $liabilities[] = ['name' => $account->name, 'balance' => $bal];
                $totalLiabilities += $bal;
            } elseif ($account->type === 'equity' && $bal > 0) {
                $equities[] = ['name' => $account->name, 'balance' => $bal];
                $totalEquities += $bal;
            }
        }
        
        // Modal bertambah dari Laba Bersih
        $labaBersihTahunIni = array_sum(array_column($monthlyData, 'revenue')) - array_sum(array_column($monthlyData, 'expense'));
        if ($labaBersihTahunIni != 0) {
            $equities[] = ['name' => 'Laba Ditahan (Retained Earnings)', 'balance' => $labaBersihTahunIni];
            $totalEquities += $labaBersihTahunIni;
        }

        $balanceSheet = [
            'assets' => $assets,
            'liabilities' => $liabilities,
            'equities' => $equities,
            'total_assets' => $totalAssets,
            'total_liabilities_equities' => $totalLiabilities + $totalEquities
        ];

        // 3. Arus Kas (Cash Flow)
        $cashAccounts = FinanceAccount::where('user_id', $userId)
            ->where('currency_code', $currency)
            ->where('type', 'asset')
            ->where(function ($q) {
                $q->where('name', 'like', '%Kas%')
                  ->orWhere('name', 'like', '%Bank%');
            })->pluck('id')->toArray();

        $cashFlowIn = DB::table('finance_transactions')
            ->join('finance_journals', 'finance_transactions.journal_id', '=', 'finance_journals.id')
            ->where('finance_journals.user_id', $userId)
            ->whereIn('finance_transactions.account_id', $cashAccounts)
            ->sum('finance_transactions.debit'); // Uang masuk ke Kas (Debit)

        $cashFlowOut = DB::table('finance_transactions')
            ->join('finance_journals', 'finance_transactions.journal_id', '=', 'finance_journals.id')
            ->where('finance_journals.user_id', $userId)
            ->whereIn('finance_transactions.account_id', $cashAccounts)
            ->sum('finance_transactions.kredit'); // Uang keluar dari Kas (Kredit)

        $cashFlow = [
            'in' => $cashFlowIn,
            'out' => $cashFlowOut,
            'net' => $cashFlowIn - $cashFlowOut
        ];

        return response()->json([
            'months' => ['Jan', 'Feb', 'Mar', 'Apr', 'May', 'Jun', 'Jul', 'Aug', 'Sep', 'Oct', 'Nov', 'Dec'],
            'revenue' => array_column($monthlyData, 'revenue'),
            'expense' => array_column($monthlyData, 'expense'),
            'balance_sheet' => $balanceSheet,
            'cash_flow' => $cashFlow
        ]);
    }

    public function exportPdf()
    {
        $userId = auth()->id();
        $accounts = FinanceAccount::where('user_id', $userId)->get();
        $totalPendapatan = 0;
        $totalPengeluaran = 0;
        
        foreach ($accounts as $account) {
            if ($account->type === 'revenue') {
                $totalPendapatan += $account->balance;
            } elseif ($account->type === 'expense') {
                $totalPengeluaran += $account->balance;
            }
        }
        $labaBeresih = $totalPendapatan - $totalPengeluaran;

        $pdf = Pdf::loadView('finance::pdf.laba_rugi', compact('accounts', 'totalPendapatan', 'totalPengeluaran', 'labaBeresih'));
        
        return $pdf->download('Laporan_Laba_Rugi_'.date('Ymd').'.pdf');
    }

    public function setPin(\Illuminate\Http\Request $request)
    {
        $user = auth()->user();
        
        $rules = ['pin' => 'required|string|min:4|max:6'];
        if (!empty($user->finance_pin)) {
            $rules['old_pin'] = 'required|string';
        }
        $request->validate($rules);

        if (!empty($user->finance_pin) && $request->old_pin !== $user->finance_pin) {
            return redirect()->back()->withErrors(['old_pin' => 'PIN lama yang Anda masukkan salah.']);
        }

        $user->finance_pin = $request->pin;
        $user->save();

        return redirect()->back()->with('success', 'PIN Keuangan berhasil diperbarui.');
    }

    public function verifyPin(\Illuminate\Http\Request $request)
    {
        $request->validate(['pin' => 'required|string']);
        $user = auth()->user();

        if (empty($user->finance_pin) || $request->pin !== $user->finance_pin) {
            return response()->json(['success' => false, 'message' => 'PIN salah.']);
        }

        return response()->json(['success' => true]);
    }
}

