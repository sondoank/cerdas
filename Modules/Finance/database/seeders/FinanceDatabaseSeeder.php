<?php

namespace Modules\Finance\Database\Seeders;

use Illuminate\Database\Seeder;
use Modules\Finance\Models\FinanceAccount;
use Modules\Finance\Models\FinanceJournal;
use Modules\Finance\Models\FinanceTransaction;
use App\Models\User;

class FinanceDatabaseSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Target SonyCRM user specifically, fallback to first user
        $user = User::where('name', 'SonyCRM')->first() ?? User::first();
        $userId = $user ? $user->id : null;

        if (!$userId) return;

        // 1. Data Dummy: Akun / Kategori Laci
        $accounts = [
            ['code' => '1-1000', 'name' => 'Kas Utama', 'type' => 'asset', 'is_default' => true],
            ['code' => '1-1100', 'name' => 'Bank BCA (Operasional)', 'type' => 'asset', 'is_default' => false],
            ['code' => '1-1200', 'name' => 'Bank Mandiri', 'type' => 'asset', 'is_default' => false],
            ['code' => '4-1000', 'name' => 'Pendapatan Penjualan', 'type' => 'revenue', 'is_default' => true],
            ['code' => '4-1100', 'name' => 'Pendapatan Jasa', 'type' => 'revenue', 'is_default' => false],
            ['code' => '6-1000', 'name' => 'Biaya Listrik, Air & Internet', 'type' => 'expense', 'is_default' => false],
            ['code' => '6-2000', 'name' => 'Biaya Gaji Karyawan', 'type' => 'expense', 'is_default' => false],
            ['code' => '6-3000', 'name' => 'Biaya Marketing & Iklan', 'type' => 'expense', 'is_default' => false],
            ['code' => '6-4000', 'name' => 'Biaya Sewa Tempat', 'type' => 'expense', 'is_default' => false],
            ['code' => '6-5000', 'name' => 'Biaya Konsumsi & Snack', 'type' => 'expense', 'is_default' => false],
            ['code' => '3-1000', 'name' => 'Modal Awal', 'type' => 'equity', 'is_default' => true],
        ];

        $accountMap = [];
        foreach ($accounts as $acc) {
            $account = FinanceAccount::firstOrCreate(
                ['code' => $acc['code'], 'user_id' => $userId],
                ['name' => $acc['name'], 'type' => $acc['type'], 'is_default' => $acc['is_default'], 'currency_code' => 'IDR']
            );
            $accountMap[$acc['code']] = $account->id;
        }

        // 2. 10 Data Dummy: Riwayat Transaksi (Jurnal)
        $journals = [
            [
                'date' => now()->subDays(15)->format('Y-m-d'),
                'reference_number' => 'JV-001',
                'description' => 'Suntikan modal awal dari owner',
                'transactions' => [
                    ['account_id' => $accountMap['1-1100'], 'debit' => 100000000, 'kredit' => 0], // Kas bertambah
                    ['account_id' => $accountMap['3-1000'], 'debit' => 0, 'kredit' => 100000000], // Modal bertambah
                ]
            ],
            [
                'date' => now()->subDays(12)->format('Y-m-d'),
                'reference_number' => 'EXP-001',
                'description' => 'Bayar sewa tempat bulanan',
                'transactions' => [
                    ['account_id' => $accountMap['6-4000'], 'debit' => 15000000, 'kredit' => 0], // Biaya sewa bertambah
                    ['account_id' => $accountMap['1-1100'], 'debit' => 0, 'kredit' => 15000000], // Bank BCA berkurang
                ]
            ],
            [
                'date' => now()->subDays(10)->format('Y-m-d'),
                'reference_number' => 'INV-2026-001',
                'description' => 'Penjualan ke pelanggan VIP (PT Maju Jaya)',
                'transactions' => [
                    ['account_id' => $accountMap['1-1000'], 'debit' => 4500000, 'kredit' => 0], // Kas bertambah
                    ['account_id' => $accountMap['4-1000'], 'debit' => 0, 'kredit' => 4500000], // Pendapatan bertambah
                ]
            ],
            [
                'date' => now()->subDays(8)->format('Y-m-d'),
                'reference_number' => 'TRF-001',
                'description' => 'Setor uang tunai ke bank',
                'transactions' => [
                    ['account_id' => $accountMap['1-1100'], 'debit' => 2000000, 'kredit' => 0], // Bank BCA bertambah
                    ['account_id' => $accountMap['1-1000'], 'debit' => 0, 'kredit' => 2000000], // Kas berkurang
                ]
            ],
            [
                'date' => now()->subDays(7)->format('Y-m-d'),
                'reference_number' => 'EXP-003',
                'description' => 'Bayar Facebook & Instagram Ads',
                'transactions' => [
                    ['account_id' => $accountMap['6-3000'], 'debit' => 1250000, 'kredit' => 0], // Biaya marketing bertambah
                    ['account_id' => $accountMap['1-1100'], 'debit' => 0, 'kredit' => 1250000], // Bank BCA berkurang
                ]
            ],
            [
                'date' => now()->subDays(5)->format('Y-m-d'),
                'reference_number' => 'EXP-002',
                'description' => 'Bayar tagihan listrik, air, dan WiFi',
                'transactions' => [
                    ['account_id' => $accountMap['6-1000'], 'debit' => 750000, 'kredit' => 0], // Biaya listrik bertambah
                    ['account_id' => $accountMap['1-1100'], 'debit' => 0, 'kredit' => 750000], // Bank BCA berkurang
                ]
            ],
            [
                'date' => now()->subDays(3)->format('Y-m-d'),
                'reference_number' => 'EXP-004',
                'description' => 'Beli kopi, gula, dan snack untuk tamu',
                'transactions' => [
                    ['account_id' => $accountMap['6-5000'], 'debit' => 250000, 'kredit' => 0], // Biaya konsumsi bertambah
                    ['account_id' => $accountMap['1-1000'], 'debit' => 0, 'kredit' => 250000], // Kas Utama berkurang
                ]
            ],
            [
                'date' => now()->subDays(2)->format('Y-m-d'),
                'reference_number' => 'INV-2026-003',
                'description' => 'Penjualan ritel harian via POS Kasir',
                'transactions' => [
                    ['account_id' => $accountMap['1-1000'], 'debit' => 1850000, 'kredit' => 0], // Kas Utama bertambah
                    ['account_id' => $accountMap['4-1000'], 'debit' => 0, 'kredit' => 1850000], // Pendapatan bertambah
                ]
            ],
            [
                'date' => now()->subDays(1)->format('Y-m-d'),
                'reference_number' => 'PAY-001',
                'description' => 'Pembayaran gaji staff operasional (Bulan lalu)',
                'transactions' => [
                    ['account_id' => $accountMap['6-2000'], 'debit' => 25000000, 'kredit' => 0], // Biaya gaji bertambah
                    ['account_id' => $accountMap['1-1100'], 'debit' => 0, 'kredit' => 25000000], // Bank BCA berkurang
                ]
            ],
            [
                'date' => now()->format('Y-m-d'),
                'reference_number' => 'INV-2026-002',
                'description' => 'Pendapatan jasa maintenance aplikasi dari klien (CV Bangun)',
                'transactions' => [
                    ['account_id' => $accountMap['1-1200'], 'debit' => 8000000, 'kredit' => 0], // Bank Mandiri bertambah
                    ['account_id' => $accountMap['4-1100'], 'debit' => 0, 'kredit' => 8000000], // Pendapatan jasa bertambah
                ]
            ]
        ];

        foreach ($journals as $j) {
            // Cek duplikasi
            if (FinanceJournal::where('reference_number', $j['reference_number'])->where('user_id', $userId)->exists()) {
                continue;
            }

            $journal = FinanceJournal::create([
                'user_id' => $userId,
                'date' => $j['date'],
                'reference_number' => $j['reference_number'],
                'description' => $j['description'],
                'approval_status' => 'approved' // Pastikan otomatis diapprove agar masuk ke saldo
            ]);

            foreach ($j['transactions'] as $t) {
                FinanceTransaction::create([
                    'journal_id' => $journal->id,
                    'account_id' => $t['account_id'],
                    'debit' => $t['debit'],
                    'kredit' => $t['kredit'],
                ]);
            }
        }

        // 3. Data Dummy: Tagihan (Utang & Piutang)
        $invoices = [
            [
                'invoice_number' => 'INV-2026-001',
                'type' => 'receivable',
                'currency_code' => 'IDR',
                'contact_name' => 'PT Maju Jaya',
                'invoice_date' => now()->subDays(10)->format('Y-m-d'),
                'due_date' => now()->addDays(5)->format('Y-m-d'),
                'amount' => 4500000,
                'paid_amount' => 4500000, // Lunas
                'status' => 'paid',
                'description' => 'Penjualan produk premium',
            ],
            [
                'invoice_number' => 'INV-2026-002',
                'type' => 'receivable',
                'currency_code' => 'IDR',
                'contact_name' => 'CV Bangun',
                'invoice_date' => now()->subDays(5)->format('Y-m-d'),
                'due_date' => now()->addDays(10)->format('Y-m-d'),
                'amount' => 8000000,
                'paid_amount' => 3000000, // Cicil
                'status' => 'partial',
                'description' => 'Jasa maintenance aplikasi termin 1',
            ],
            [
                'invoice_number' => 'INV-2026-003',
                'type' => 'receivable',
                'currency_code' => 'IDR',
                'contact_name' => 'Bapak Budi',
                'invoice_date' => now()->subDays(1)->format('Y-m-d'),
                'due_date' => now()->addDays(14)->format('Y-m-d'),
                'amount' => 1500000,
                'paid_amount' => 0, // Belum bayar
                'status' => 'unpaid',
                'description' => 'Pembelian peralatan kantor',
            ],
            [
                'invoice_number' => 'BILL-2026-001',
                'type' => 'payable',
                'currency_code' => 'IDR',
                'contact_name' => 'Supplier A (Bahan Baku)',
                'invoice_date' => now()->subDays(12)->format('Y-m-d'),
                'due_date' => now()->addDays(3)->format('Y-m-d'),
                'amount' => 10000000,
                'paid_amount' => 0,
                'status' => 'unpaid',
                'description' => 'Pembelian bahan baku mentah',
            ],
            [
                'invoice_number' => 'BILL-2026-002',
                'type' => 'payable',
                'currency_code' => 'IDR',
                'contact_name' => 'PLN & PDAM',
                'invoice_date' => now()->subDays(5)->format('Y-m-d'),
                'due_date' => now()->format('Y-m-d'),
                'amount' => 750000,
                'paid_amount' => 750000,
                'status' => 'paid',
                'description' => 'Tagihan listrik dan air bulan ini',
            ]
        ];

        foreach ($invoices as $inv) {
            if (\Modules\Finance\Models\FinanceInvoice::where('invoice_number', $inv['invoice_number'])->where('user_id', $userId)->exists()) {
                continue;
            }
            $inv['user_id'] = $userId;
            \Modules\Finance\Models\FinanceInvoice::create($inv);
        }
    }
}

