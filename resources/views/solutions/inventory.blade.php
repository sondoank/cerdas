@extends('layouts.solution')

@section('title', __('AiWhat Inventory - Sistem Manajemen Stok & Pergudangan Terpadu'))
@section('meta_description', __('Kelola stok barang, transaksi masuk-keluar, supplier, dan keuangan dalam satu dashboard cerdas. AiWhat Inventory memudahkan manajemen pergudangan Anda secara realtime.'))
@section('meta_keywords', 'Sistem Inventory, Manajemen Stok, Gudang, Transaksi Stok, Supplier, Software Inventory, Aplikasi Stok Barang, AiWhat Inventory')

@section('content')
<!-- Hero Section -->
<section class="relative pt-24 pb-10 overflow-hidden section-glow-amber">
    <div class="content-container relative z-10">
        <div class="grid md:grid-cols-2 gap-16 items-center">
            <div class="fade-in">
                <div class="inline-flex items-center gap-2 bg-blue-500/10 border border-blue-500/20 px-4 py-2 rounded-full mb-6">
                    <span class="text-[10px] font-bold tracking-widest uppercase text-blue-500">{{ __('Smart Warehouse Management') }}</span>
                </div>
                <h1 class="text-5xl md:text-7xl font-black mb-8 leading-tight">
                    {{ __('Manajemen Stok') }} <br/>
                    <span class="text-blue-500">{{ __('Tanpa Meleset') }}</span>
                </h1>
                <p class="text-secondaryText text-xl leading-relaxed mb-10">
                    {{ __('Tinggalkan pencatatan manual yang rawan selisih. Pantau pergerakan barang secara real-time, dapatkan peringatan stok menipis, dan integrasikan dengan sistem keuangan Anda dalam satu ekosistem terpadu.') }}
                </p>
                <div class="flex flex-wrap gap-4">
                    <a href="https://wa.me/628112663637" class="contained-button h-16 px-12 text-lg font-bold btn-glow" style="background: linear-gradient(135deg, #3b82f6 0%, #1d4ed8 100%); border-color: rgba(59, 130, 246, 0.3); box-shadow: 0 10px 25px -5px rgba(59, 130, 246, 0.5); color: white;">
                        {{ __('Jadwalkan Demo') }}
                    </a>
                </div>
                <div class="flex flex-wrap items-center gap-6 mt-8 opacity-60">
                    <span class="text-[11px] font-bold uppercase tracking-widest text-blue-500 flex items-center gap-2">
                        <i class="fas fa-box"></i> {{ __('Real-Time Tracking') }}
                    </span>
                    <span class="text-[11px] font-bold uppercase tracking-widest text-blue-500 flex items-center gap-2">
                        <i class="fas fa-exchange-alt"></i> {{ __('Stock Mutation') }}
                    </span>
                    <span class="text-[11px] font-bold uppercase tracking-widest text-blue-500 flex items-center gap-2">
                        <i class="fas fa-chart-line"></i> {{ __('Financial Sync') }}
                    </span>
                </div>
            </div>
            <div class="relative fade-in">
                <div class="relative rounded-3xl overflow-hidden border border-white/10 shadow-2xl group flex justify-center items-center h-full min-h-[400px]">
                    <img src="{{ asset('images/previews/inventory-hero.webp') }}" alt="AiWhat Inventory - Sistem Manajemen Stok & Pergudangan" class="w-full h-full object-cover grayscale-[0.2] group-hover:grayscale-0 transition-all duration-700">
                    <div class="absolute inset-0 bg-gradient-to-t from-bgDark2 via-transparent to-transparent"></div>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- UI Preview Section -->
<section class="py-20 border-t border-gray-200 dark:border-white/5 bg-gray-50 dark:bg-bgDark1/30 relative overflow-hidden">
    <!-- Decorative background lights -->
    <div class="absolute top-1/2 left-0 w-64 h-64 bg-blue-500/5 blur-[100px] rounded-full transform -translate-y-1/2"></div>
    
    <div class="content-container relative z-10">
        <div class="grid md:grid-cols-2 gap-16 items-center">
            <!-- Text on the left -->
            <div class="fade-in order-2 md:order-1">
                <div class="inline-flex items-center gap-2 bg-blue-500/10 border border-blue-500/20 px-3 py-1.5 rounded-full mb-6">
                    <span class="text-[10px] font-bold tracking-widest uppercase text-blue-600 dark:text-blue-400">{{ __('Intuitive Dashboard') }}</span>
                </div>
                <h2 class="text-3xl md:text-5xl font-black mb-6 text-gray-900 dark:text-white">{{ __('Visibilitas Total atas Aset Anda') }}</h2>
                <p class="text-gray-600 dark:text-secondaryText text-lg leading-relaxed mb-8">
                    {{ __('Dashboard interaktif yang menampilkan status seluruh stok Anda dalam sekejap. Pantau metrik penting, tren mutasi barang keluar-masuk secara real-time, dan deteksi dini barang yang mulai menipis sebelum kehabisan.') }}
                </p>
                
                <div class="space-y-6">
                    <div class="flex items-start gap-5">
                        <div class="w-12 h-12 rounded-2xl bg-white dark:bg-blue-500/10 shadow-sm border border-gray-100 dark:border-blue-500/20 flex items-center justify-center shrink-0">
                            <i class="fas fa-exclamation-triangle text-blue-500 text-lg"></i>
                        </div>
                        <div>
                            <h4 class="font-bold text-gray-900 dark:text-white text-lg mb-2">{{ __('Peringatan Stok Menipis') }}</h4>
                            <p class="text-sm text-gray-500 dark:text-secondaryText leading-relaxed">{{ __('Sistem rekomendasi bawaan akan memberi sinyal otomatis ketika persediaan barang tertentu sudah di bawah batas aman, sehingga Anda dapat melakukan restock tepat waktu.') }}</p>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Fake Dashboard Mockup on the right -->
            <div class="relative fade-in flex justify-center md:justify-end order-1 md:order-2">
                <div class="relative rounded-2xl border border-gray-200 dark:border-white/10 shadow-2xl bg-white dark:bg-[#151a24] p-4 w-full transform rotate-1 hover:rotate-0 transition-transform duration-500 z-10">
                    <!-- Top Bar -->
                    <div class="flex items-center justify-between border-b border-gray-100 dark:border-white/5 pb-3 mb-4">
                        <h3 class="font-bold text-gray-800 dark:text-white text-lg">{{ __('Manajemen Inventory & Stok Barang') }}</h3>
                        <div class="flex gap-2">
                            <span class="w-3 h-3 rounded-full bg-red-400"></span>
                            <span class="w-3 h-3 rounded-full bg-amber-400"></span>
                            <span class="w-3 h-3 rounded-full bg-green-400"></span>
                        </div>
                    </div>
                    <!-- Menu Bar -->
                    <div class="flex gap-4 bg-gray-100 dark:bg-bgDark2 rounded-xl p-2 mb-4 overflow-x-auto text-sm text-gray-600 dark:text-gray-400 font-semibold">
                        <div class="bg-blue-500 text-white px-4 py-2 rounded-lg whitespace-nowrap"><i class="fas fa-th-large mr-2"></i>Beranda</div>
                        <div class="px-4 py-2 whitespace-nowrap"><i class="fas fa-box mr-2"></i>Product</div>
                        <div class="px-4 py-2 whitespace-nowrap"><i class="fas fa-exchange-alt mr-2"></i>Transaksi</div>
                        <div class="px-4 py-2 whitespace-nowrap"><i class="fas fa-dollar-sign mr-2"></i>Keuangan</div>
                        <div class="px-4 py-2 whitespace-nowrap"><i class="fas fa-truck mr-2"></i>Supplier</div>
                    </div>
                    <!-- Stats Cards -->
                    <div class="grid grid-cols-3 gap-3">
                        <div class="bg-gradient-to-br from-blue-400 to-emerald-400 rounded-xl p-4 text-white">
                            <div class="text-xs uppercase font-bold opacity-80 mb-2">Total Produk</div>
                            <div class="text-3xl font-black">2,450</div>
                        </div>
                        <div class="bg-gradient-to-br from-orange-400 to-red-500 rounded-xl p-4 text-white">
                            <div class="text-xs uppercase font-bold opacity-80 mb-2">Stok Menipis</div>
                            <div class="text-3xl font-black">12</div>
                        </div>
                        <div class="bg-gradient-to-br from-cyan-400 to-blue-500 rounded-xl p-4 text-white">
                            <div class="text-xs uppercase font-bold opacity-80 mb-2">Total Transaksi</div>
                            <div class="text-3xl font-black">845</div>
                        </div>
                    </div>
                </div>
                <!-- Decorative elements behind image -->
                <div class="absolute -bottom-8 -right-8 w-32 h-32 bg-blue-500/20 rounded-full blur-2xl z-0"></div>
                <div class="absolute -top-8 -left-8 w-40 h-40 bg-emerald-400/20 rounded-full blur-3xl z-0"></div>
            </div>
        </div>
    </div>
</section>

<!-- Features Section (Sub-Menu) -->
<section class="py-20 border-t border-white/5 bg-bgDark1/30 relative overflow-hidden">
    <div class="absolute top-0 right-0 w-96 h-96 bg-blue-500/5 blur-[120px] rounded-full"></div>
    <div class="content-container relative z-10 text-center">
        <h2 class="text-4xl md:text-5xl font-black mb-4">{{ __('Fitur Lengkap Manajemen Pergudangan') }}</h2>
        <p class="text-secondaryText mb-12 max-w-3xl mx-auto">{{ __('Segala yang Anda butuhkan untuk mengatur alur barang masuk, keluar, dan perpindahan antar gudang dengan pencatatan yang terintegrasi.') }}</p>
        
        <div class="grid md:grid-cols-3 gap-6 text-left">
            <!-- Beranda/Dashboard -->
            <div class="card-premium p-6 group hover:shadow-[0_0_30px_rgba(59,130,246,0.2)] transition-all duration-500 border-blue-500/20">
                <div class="w-12 h-12 bg-blue-500/10 rounded-xl flex items-center justify-center mb-4">
                    <i class="fas fa-th-large text-blue-500 text-xl"></i>
                </div>
                <h3 class="text-xl font-bold mb-3">{{ __('Dashboard Analitik') }}</h3>
                <p class="text-sm text-secondaryText leading-relaxed">
                    {{ __('Pusat informasi yang menyajikan ringkasan aset, metrik barang terlaris, grafik tren mutasi stok mingguan/bulanan, dan status kesehatan inventaris secara keseluruhan.') }}
                </p>
            </div>

            <!-- Product -->
            <div class="card-premium p-6 group hover:shadow-[0_0_30px_rgba(59,130,246,0.2)] transition-all duration-500 border-blue-500/20">
                <div class="w-12 h-12 bg-blue-500/10 rounded-xl flex items-center justify-center mb-4">
                    <i class="fas fa-box-open text-blue-500 text-xl"></i>
                </div>
                <h3 class="text-xl font-bold mb-3">{{ __('Manajemen Produk') }}</h3>
                <p class="text-sm text-secondaryText leading-relaxed">
                    {{ __('Kelola data master barang dengan rapi. Mendukung pengkategorian, varian produk, SKU barcode, hingga penetapan harga dasar dan harga jual.') }}
                </p>
            </div>

            <!-- Transaksi -->
            <div class="card-premium p-6 group hover:shadow-[0_0_30px_rgba(59,130,246,0.2)] transition-all duration-500 border-blue-500/20">
                <div class="w-12 h-12 bg-blue-500/10 rounded-xl flex items-center justify-center mb-4">
                    <i class="fas fa-exchange-alt text-blue-500 text-xl"></i>
                </div>
                <h3 class="text-xl font-bold mb-3">{{ __('Transaksi Stok') }}</h3>
                <p class="text-sm text-secondaryText leading-relaxed">
                    {{ __('Catat setiap pergerakan stok dengan akurat. Mulai dari barang masuk dari supplier, barang keluar untuk penjualan, transfer antar cabang/gudang, hingga penyesuaian stok opname.') }}
                </p>
            </div>

            <!-- Keuangan -->
            <div class="card-premium p-6 group hover:shadow-[0_0_30px_rgba(59,130,246,0.2)] transition-all duration-500 border-blue-500/20">
                <div class="w-12 h-12 bg-blue-500/10 rounded-xl flex items-center justify-center mb-4">
                    <i class="fas fa-file-invoice-dollar text-blue-500 text-xl"></i>
                </div>
                <h3 class="text-xl font-bold mb-3">{{ __('Sinkronisasi Keuangan') }}</h3>
                <p class="text-sm text-secondaryText leading-relaxed">
                    {{ __('Setiap mutasi barang masuk yang dibeli langsung terhubung dengan catatan pengeluaran kas, begitu pula barang keluar terhubung dengan pendapatan, mencegah kebocoran anggaran.') }}
                </p>
            </div>

            <!-- Supplier -->
            <div class="card-premium p-6 group hover:shadow-[0_0_30px_rgba(59,130,246,0.2)] transition-all duration-500 border-blue-500/20">
                <div class="w-12 h-12 bg-blue-500/10 rounded-xl flex items-center justify-center mb-4">
                    <i class="fas fa-truck-loading text-blue-500 text-xl"></i>
                </div>
                <h3 class="text-xl font-bold mb-3">{{ __('Manajemen Supplier') }}</h3>
                <p class="text-sm text-secondaryText leading-relaxed">
                    {{ __('Simpan database vendor dan partner pemasok Anda. Lacak riwayat pembelian dari setiap supplier untuk menganalisis performa, kualitas, dan histori harga beli.') }}
                </p>
            </div>

            <!-- Multi-Warehouse -->
            <div class="card-premium p-6 group hover:shadow-[0_0_30px_rgba(59,130,246,0.2)] transition-all duration-500 border-blue-500/20">
                <div class="w-12 h-12 bg-blue-500/10 rounded-xl flex items-center justify-center mb-4">
                    <i class="fas fa-warehouse text-blue-500 text-xl"></i>
                </div>
                <h3 class="text-xl font-bold mb-3">{{ __('Multi-Gudang') }}</h3>
                <p class="text-sm text-secondaryText leading-relaxed">
                    {{ __('Skalakan bisnis Anda tanpa batas. Kelola inventaris di banyak lokasi, toko cabang, atau gudang berbeda dalam satu aplikasi tersentralisasi.') }}
                </p>
            </div>
        </div>
    </div>
</section>

<!-- Final CTA -->
<section class="py-12 border-t border-white/5">
    <div class="content-container text-center fade-in">
        <h2 class="text-4xl md:text-6xl font-black mb-6">{{ __('Selamat Tinggal Selisih Stok') }}</h2>
        <p class="text-secondaryText text-xl mb-8 max-w-2xl mx-auto">{{ __('Tingkatkan efisiensi gudang dan lindungi aset Anda dari kebocoran dengan AiWhat Inventory.') }}</p>
        <a href="https://wa.me/628112663637" class="contained-button h-20 px-20 text-2xl font-bold btn-glow" style="background: linear-gradient(135deg, #3b82f6 0%, #1d4ed8 100%); border-color: rgba(59, 130, 246, 0.3); box-shadow: 0 10px 25px -5px rgba(59, 130, 246, 0.5); color: white;">
            {{ __('Mulai Transformasi') }}
        </a>
    </div>
</section>
@endsection
