@extends('layouts.solution')

@section('title', __('AiWhat Akuntansi - Sistem Keuangan & Pembukuan Cerdas'))
@section('meta_description', __('Sistem akuntansi terintegrasi penuh. AiWhat Akuntansi mengotomatisasi jurnal, laporan laba rugi, neraca, hingga manajemen faktur (invoicing) dengan mudah dan akurat.'))
@section('meta_keywords', 'Aplikasi Akuntansi, Software Keuangan, Pembukuan Bisnis, Laporan Keuangan, Jurnal Otomatis, Invoicing, AiWhat Akuntansi')

@section('content')
<!-- Hero Section -->
<section class="relative pt-24 pb-10 overflow-hidden section-glow-amber">
    <div class="content-container relative z-10">
        <div class="grid md:grid-cols-2 gap-16 items-center">
            <div class="fade-in">
                <div class="inline-flex items-center gap-2 bg-emerald-500/10 border border-emerald-500/20 px-4 py-2 rounded-full mb-6">
                    <span class="text-[10px] font-bold tracking-widest uppercase text-emerald-500">{{ __('Automated Financial System') }}</span>
                </div>
                <h1 class="text-5xl md:text-7xl font-black mb-8 leading-tight">
                    {{ __('Pembukuan Akurat,') }} <br/>
                    <span class="text-emerald-500">{{ __('Tanpa Ribet') }}</span>
                </h1>
                <p class="text-secondaryText text-xl leading-relaxed mb-10">
                    {{ __('Lupakan kerumitan membuat laporan keuangan manual di Excel. AiWhat Akuntansi secara otomatis mencatat setiap transaksi dari POS dan Inventory ke dalam jurnal dan menyusun neraca serta laba rugi bisnis Anda secara real-time.') }}
                </p>
                <div class="flex flex-wrap gap-4">
                    <a href="https://wa.me/628112663637" class="contained-button h-16 px-12 text-lg font-bold btn-glow" style="background: linear-gradient(135deg, #10b981 0%, #047857 100%); border-color: rgba(16, 185, 129, 0.3); box-shadow: 0 10px 25px -5px rgba(16, 185, 129, 0.5); color: white;">
                        {{ __('Konsultasi Akuntansi') }}
                    </a>
                </div>
                <div class="flex flex-wrap items-center gap-6 mt-8 opacity-60">
                    <span class="text-[11px] font-bold uppercase tracking-widest text-emerald-500 flex items-center gap-2">
                        <i class="fas fa-file-invoice"></i> {{ __('Auto Invoicing') }}
                    </span>
                    <span class="text-[11px] font-bold uppercase tracking-widest text-emerald-500 flex items-center gap-2">
                        <i class="fas fa-chart-pie"></i> {{ __('Real-Time Reports') }}
                    </span>
                    <span class="text-[11px] font-bold uppercase tracking-widest text-emerald-500 flex items-center gap-2">
                        <i class="fas fa-balance-scale"></i> {{ __('Balance Sheet') }}
                    </span>
                </div>
            </div>
            <div class="relative fade-in">
                <div class="relative rounded-3xl overflow-hidden border border-white/10 shadow-2xl group flex justify-center items-center h-full min-h-[400px]">
                    <img src="{{ asset('images/previews/accounting-hero.webp') }}" alt="AiWhat Akuntansi - Sistem Keuangan" class="w-full h-full object-cover grayscale-[0.2] group-hover:grayscale-0 transition-all duration-700">
                    <div class="absolute inset-0 bg-gradient-to-t from-bgDark2 via-transparent to-transparent"></div>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Dashboard Preview Section -->
<section class="py-20 border-t border-gray-200 dark:border-white/5 bg-gray-50 dark:bg-bgDark1/30 relative overflow-hidden">
    <div class="absolute top-1/2 right-0 w-64 h-64 bg-emerald-500/5 blur-[100px] rounded-full transform -translate-y-1/2"></div>
    
    <div class="content-container relative z-10">
        <div class="grid md:grid-cols-2 gap-16 items-center">
            
            <!-- Fake UI Mockup on the left -->
            <div class="relative fade-in flex justify-center md:justify-start">
                <div class="relative rounded-2xl border border-gray-200 dark:border-white/10 shadow-2xl bg-white dark:bg-[#151a24] p-5 w-full transform rotate-1 hover:rotate-0 transition-transform duration-500 z-10">
                    <!-- Top Bar -->
                    <div class="flex items-center justify-between border-b border-gray-100 dark:border-white/5 pb-3 mb-4">
                        <h3 class="font-bold text-gray-800 dark:text-white text-lg">{{ __('Laporan Laba Rugi') }}</h3>
                        <div class="text-xs text-gray-500 bg-gray-100 dark:bg-bgDark2 px-3 py-1 rounded-full">Bulan Ini</div>
                    </div>
                    
                    <!-- Stats summary -->
                    <div class="grid grid-cols-2 gap-4 mb-6">
                        <div class="bg-gray-50 dark:bg-bgDark2 rounded-xl p-4 border border-gray-100 dark:border-transparent">
                            <div class="text-xs text-gray-500 mb-1">Total Pendapatan</div>
                            <div class="text-xl font-black text-emerald-500">Rp 125.400.000</div>
                        </div>
                        <div class="bg-gray-50 dark:bg-bgDark2 rounded-xl p-4 border border-gray-100 dark:border-transparent">
                            <div class="text-xs text-gray-500 mb-1">Total Pengeluaran</div>
                            <div class="text-xl font-black text-red-500">Rp 42.150.000</div>
                        </div>
                    </div>

                    <!-- Chart Mockup -->
                    <div class="mb-6 h-32 flex items-end gap-2 border-b border-gray-100 dark:border-white/5 pb-2">
                        <div class="w-1/6 bg-emerald-400 rounded-t-sm h-[40%]"></div>
                        <div class="w-1/6 bg-emerald-400 rounded-t-sm h-[60%]"></div>
                        <div class="w-1/6 bg-emerald-400 rounded-t-sm h-[30%]"></div>
                        <div class="w-1/6 bg-emerald-400 rounded-t-sm h-[80%]"></div>
                        <div class="w-1/6 bg-emerald-400 rounded-t-sm h-[100%]"></div>
                        <div class="w-1/6 bg-emerald-400 rounded-t-sm h-[90%]"></div>
                    </div>

                    <!-- Net Profit -->
                    <div class="flex justify-between items-center bg-emerald-50 dark:bg-emerald-500/10 p-4 rounded-xl border border-emerald-100 dark:border-emerald-500/20">
                        <span class="font-bold text-gray-700 dark:text-gray-200">Laba Bersih (Net Profit)</span>
                        <span class="font-black text-2xl text-emerald-600 dark:text-emerald-400">Rp 83.250.000</span>
                    </div>
                </div>
                <!-- Decorative elements behind image -->
                <div class="absolute -bottom-8 -left-8 w-32 h-32 bg-emerald-500/20 rounded-full blur-2xl z-0"></div>
            </div>

            <!-- Text on the right -->
            <div class="fade-in">
                <div class="inline-flex items-center gap-2 bg-emerald-500/10 border border-emerald-500/20 px-3 py-1.5 rounded-full mb-6">
                    <span class="text-[10px] font-bold tracking-widest uppercase text-emerald-600 dark:text-emerald-400">{{ __('Financial Clarity') }}</span>
                </div>
                <h2 class="text-3xl md:text-5xl font-black mb-6 text-gray-900 dark:text-white">{{ __('Keputusan Bisnis Berbasis Data Akurat') }}</h2>
                <p class="text-gray-600 dark:text-secondaryText text-lg leading-relaxed mb-8">
                    {{ __('Pahami kesehatan finansial bisnis Anda dengan grafik yang mudah dibaca. Tidak perlu menunggu akhir bulan untuk mengetahui apakah bisnis Anda untung atau rugi. Semua terhitung otomatis setiap ada transaksi baru.') }}
                </p>
                
                <div class="space-y-6">
                    <div class="flex items-start gap-5">
                        <div class="w-12 h-12 rounded-2xl bg-white dark:bg-emerald-500/10 shadow-sm border border-gray-100 dark:border-emerald-500/20 flex items-center justify-center shrink-0">
                            <i class="fas fa-robot text-emerald-500 text-lg"></i>
                        </div>
                        <div>
                            <h4 class="font-bold text-gray-900 dark:text-white text-lg mb-2">{{ __('Penjurnalan Otomatis (Auto-Journal)') }}</h4>
                            <p class="text-sm text-gray-500 dark:text-secondaryText leading-relaxed">{{ __('Sistem secara pintar memetakan transaksi kasir, pembelian inventaris, dan pengeluaran operasional ke dalam akun buku besar (General Ledger) yang tepat.') }}</p>
                        </div>
                    </div>
                    <div class="flex items-start gap-5">
                        <div class="w-12 h-12 rounded-2xl bg-white dark:bg-emerald-500/10 shadow-sm border border-gray-100 dark:border-emerald-500/20 flex items-center justify-center shrink-0">
                            <i class="fas fa-file-pdf text-emerald-500 text-lg"></i>
                        </div>
                        <div>
                            <h4 class="font-bold text-gray-900 dark:text-white text-lg mb-2">{{ __('Ekspor Laporan Pajak') }}</h4>
                            <p class="text-sm text-gray-500 dark:text-secondaryText leading-relaxed">{{ __('Persiapkan data pajak Anda dengan mudah. Laporan yang dihasilkan sudah disesuaikan dengan standar akuntansi keuangan yang berlaku dan siap diunduh dalam format PDF/Excel.') }}</p>
                        </div>
                    </div>
                </div>
            </div>

        </div>
    </div>
</section>

<!-- Features Section (Sub-Menu) -->
<section class="py-20 border-t border-white/5 bg-bgDark1/30 relative overflow-hidden">
    <div class="absolute top-0 left-0 w-96 h-96 bg-emerald-500/5 blur-[120px] rounded-full"></div>
    <div class="content-container relative z-10 text-center">
        <h2 class="text-4xl md:text-5xl font-black mb-4">{{ __('Fitur Akuntansi Enterprise') }}</h2>
        <p class="text-secondaryText mb-12 max-w-3xl mx-auto">{{ __('Semua instrumen finansial yang dibutuhkan oleh akuntan profesional, disederhanakan dalam satu aplikasi yang user-friendly bagi pemilik UMKM.') }}</p>
        
        <div class="grid md:grid-cols-3 gap-6 text-left">
            <!-- Buku Besar & Jurnal -->
            <div class="card-premium p-6 group hover:shadow-[0_0_30px_rgba(16,185,129,0.2)] transition-all duration-500 border-emerald-500/20">
                <div class="w-12 h-12 bg-emerald-500/10 rounded-xl flex items-center justify-center mb-4">
                    <i class="fas fa-book text-emerald-500 text-xl"></i>
                </div>
                <h3 class="text-xl font-bold mb-3">{{ __('Buku Besar & Jurnal') }}</h3>
                <p class="text-sm text-secondaryText leading-relaxed">
                    {{ __('Pencatatan double-entry yang akurat. Pantau riwayat kredit dan debit di setiap akun (Chart of Accounts) yang bisa dikustomisasi sesuai struktur bisnis Anda.') }}
                </p>
            </div>

            <!-- Hutang & Piutang -->
            <div class="card-premium p-6 group hover:shadow-[0_0_30px_rgba(16,185,129,0.2)] transition-all duration-500 border-emerald-500/20">
                <div class="w-12 h-12 bg-emerald-500/10 rounded-xl flex items-center justify-center mb-4">
                    <i class="fas fa-hand-holding-usd text-emerald-500 text-xl"></i>
                </div>
                <h3 class="text-xl font-bold mb-3">{{ __('Manajemen Hutang & Piutang') }}</h3>
                <p class="text-sm text-secondaryText leading-relaxed">
                    {{ __('Lacak pelanggan yang belum membayar tagihan dan pantau jadwal pembayaran ke supplier Anda agar arus kas (Cash Flow) tetap sehat dan terprediksi.') }}
                </p>
            </div>

            <!-- Invoicing -->
            <div class="card-premium p-6 group hover:shadow-[0_0_30px_rgba(16,185,129,0.2)] transition-all duration-500 border-emerald-500/20">
                <div class="w-12 h-12 bg-emerald-500/10 rounded-xl flex items-center justify-center mb-4">
                    <i class="fas fa-file-invoice text-emerald-500 text-xl"></i>
                </div>
                <h3 class="text-xl font-bold mb-3">{{ __('Faktur (Invoicing) Profesional') }}</h3>
                <p class="text-sm text-secondaryText leading-relaxed">
                    {{ __('Buat invoice penjualan dan kirim langsung ke WhatsApp atau Email klien Anda dengan template profesional yang memuat logo dan detail bank bisnis Anda.') }}
                </p>
            </div>

            <!-- Kas & Bank -->
            <div class="card-premium p-6 group hover:shadow-[0_0_30px_rgba(16,185,129,0.2)] transition-all duration-500 border-emerald-500/20">
                <div class="w-12 h-12 bg-emerald-500/10 rounded-xl flex items-center justify-center mb-4">
                    <i class="fas fa-university text-emerald-500 text-xl"></i>
                </div>
                <h3 class="text-xl font-bold mb-3">{{ __('Manajemen Kas & Bank') }}</h3>
                <p class="text-sm text-secondaryText leading-relaxed">
                    {{ __('Kelola banyak rekening bank dan Petty Cash (Kas Kecil) dalam satu platform. Lakukan rekonsiliasi mutasi bank secara sistematis dengan mudah.') }}
                </p>
            </div>

            <!-- Manajemen Aset -->
            <div class="card-premium p-6 group hover:shadow-[0_0_30px_rgba(16,185,129,0.2)] transition-all duration-500 border-emerald-500/20">
                <div class="w-12 h-12 bg-emerald-500/10 rounded-xl flex items-center justify-center mb-4">
                    <i class="fas fa-building text-emerald-500 text-xl"></i>
                </div>
                <h3 class="text-xl font-bold mb-3">{{ __('Penyusutan Aset Tetap') }}</h3>
                <p class="text-sm text-secondaryText leading-relaxed">
                    {{ __('Daftarkan aset perusahaan (kendaraan, mesin, komputer) dan biarkan sistem menghitung nilai depresiasi (penyusutan) secara otomatis di setiap periode pembukuan.') }}
                </p>
            </div>

            <!-- Laporan Lengkap -->
            <div class="card-premium p-6 group hover:shadow-[0_0_30px_rgba(16,185,129,0.2)] transition-all duration-500 border-emerald-500/20">
                <div class="w-12 h-12 bg-emerald-500/10 rounded-xl flex items-center justify-center mb-4">
                    <i class="fas fa-chart-line text-emerald-500 text-xl"></i>
                </div>
                <h3 class="text-xl font-bold mb-3">{{ __('Laporan Keuangan Komprehensif') }}</h3>
                <p class="text-sm text-secondaryText leading-relaxed">
                    {{ __('Akses berbagai jenis laporan: Neraca (Balance Sheet), Laba Rugi (Profit/Loss), Arus Kas (Cash Flow), dan Laporan Perubahan Modal dalam satu klik.') }}
                </p>
            </div>
        </div>
    </div>
</section>

<!-- Final CTA -->
<section class="py-12 border-t border-white/5">
    <div class="content-container text-center fade-in">
        <h2 class="text-4xl md:text-6xl font-black mb-6">{{ __('Bebaskan Diri dari Stres Pembukuan') }}</h2>
        <p class="text-secondaryText text-xl mb-8 max-w-2xl mx-auto">{{ __('Saatnya Anda fokus pada pertumbuhan bisnis, biarkan AiWhat Akuntansi yang mengurus angka-angkanya.') }}</p>
        <a href="https://wa.me/628112663637" class="contained-button h-20 px-20 text-2xl font-bold btn-glow" style="background: linear-gradient(135deg, #10b981 0%, #047857 100%); border-color: rgba(16, 185, 129, 0.3); box-shadow: 0 10px 25px -5px rgba(16, 185, 129, 0.5); color: white;">
            {{ __('Jadwalkan Konsultasi') }}
        </a>
    </div>
</section>
@endsection
