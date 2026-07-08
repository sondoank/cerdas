@extends('layouts.solution')

@section('title', __('AiWhat Data Prospek - Mesin Scraper Google Maps & Canvaser Cerdas'))
@section('meta_description', __('Scrape ribuan data bisnis dari Google Maps dengan presisi. Kelola prospek di Data Sementara, Data Bank, hingga petakan rute kunjungan kanvaser.'))
@section('meta_keywords', 'Scrape Google Maps, Data Jelajah, Scraper Data, Pencari Leads, Rute Canvaser, CRM Leads, Sales Prospecting, Data Bank')

@section('content')
<!-- Hero Section -->
<section class="relative pt-24 pb-10 overflow-hidden section-glow-amber">
    <div class="content-container relative z-10">
        <div class="grid md:grid-cols-2 gap-16 items-center">
            <div class="fade-in">
                <div class="inline-flex items-center gap-2 bg-emerald-500/10 border border-emerald-500/20 px-4 py-2 rounded-full mb-6">
                    <span class="text-[10px] font-bold tracking-widest uppercase text-emerald-500">{{ __('Google Maps Scraper Pro') }}</span>
                </div>
                <h1 class="text-5xl md:text-7xl font-black mb-8 leading-tight">
                    {{ __('Scrape Data dari') }} <br/>
                    <span class="text-emerald-500">{{ __('Google Maps') }}</span>
                </h1>
                <p class="text-secondaryText text-xl leading-relaxed mb-10">
                    {{ __('Temukan ribuan prospek bisnis valid secara langsung dari Google Maps. Scrape data kontak, filter nomor WhatsApp aktif, dan kelola database dari Data Sementara hingga Bank Data untuk tim sales Anda.') }}
                </p>
                <div class="flex flex-wrap gap-4">
                    <a href="https://wa.me/628112663637" class="contained-button h-16 px-12 text-lg font-bold btn-glow" style="background: linear-gradient(135deg, #10b981 0%, #047857 100%); border-color: rgba(16, 185, 129, 0.3); box-shadow: 0 10px 25px -5px rgba(16, 185, 129, 0.5); color: white;">
                        {{ __('Eksplorasi Sekarang') }}
                    </a>
                </div>
                <div class="flex flex-wrap items-center gap-6 mt-8 opacity-60">
                    <span class="text-[11px] font-bold uppercase tracking-widest text-emerald-500 flex items-center gap-2">
                        <i class="fab fa-google"></i> {{ __('Maps Extraction') }}
                    </span>
                    <span class="text-[11px] font-bold uppercase tracking-widest text-emerald-500 flex items-center gap-2">
                        <i class="fas fa-filter"></i> {{ __('Data Filtering') }}
                    </span>
                    <span class="text-[11px] font-bold uppercase tracking-widest text-emerald-500 flex items-center gap-2">
                        <i class="fas fa-database"></i> {{ __('Data Bank') }}
                    </span>
                </div>
            </div>
            <div class="relative fade-in">
                <div class="relative rounded-3xl overflow-hidden border border-white/10 shadow-2xl group flex justify-center items-center h-full min-h-[400px]">
                    <img src="{{ asset('images/previews/data-prospek-hero.webp') }}" alt="AiWhat Data Prospek - Google Maps Scraper" class="w-full h-full object-cover grayscale-[0.2] group-hover:grayscale-0 transition-all duration-700">
                    <div class="absolute inset-0 bg-gradient-to-t from-bgDark2 via-transparent to-transparent"></div>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- UI Preview Section -->
<section class="py-20 border-t border-gray-200 dark:border-white/5 bg-gray-50 dark:bg-bgDark1/30 relative overflow-hidden">
    <!-- Decorative background lights -->
    <div class="absolute top-1/2 left-0 w-64 h-64 bg-emerald-500/5 blur-[100px] rounded-full transform -translate-y-1/2"></div>
    
    <div class="content-container relative z-10">
        <div class="grid md:grid-cols-2 gap-16 items-center">
            <!-- Image on the left -->
            <div class="relative fade-in flex justify-center md:justify-end">
                <div class="relative rounded-2xl border border-gray-200 dark:border-white/10 shadow-2xl bg-white dark:bg-[#151a24] p-3 max-w-[320px] transform -rotate-2 hover:rotate-0 transition-transform duration-500 z-10">
                    <img src="{{ asset('assets/img/data-jelajah.jpeg') }}" alt="Tampilan Menu Data Jelajah" class="w-full h-auto object-cover rounded-xl shadow-inner border border-gray-100 dark:border-white/5">
                </div>
                <!-- Decorative elements behind image -->
                <div class="absolute -bottom-8 -left-8 w-32 h-32 bg-emerald-500/20 rounded-full blur-2xl z-0"></div>
                <div class="absolute -top-8 -right-8 w-40 h-40 bg-emerald-400/20 rounded-full blur-3xl z-0"></div>
            </div>
            
            <!-- Text on the right -->
            <div class="fade-in">
                <div class="inline-flex items-center gap-2 bg-emerald-500/10 border border-emerald-500/20 px-3 py-1.5 rounded-full mb-6">
                    <span class="text-[10px] font-bold tracking-widest uppercase text-emerald-600 dark:text-emerald-400">{{ __('Centralized UI') }}</span>
                </div>
                <h2 class="text-3xl md:text-5xl font-black mb-6 text-gray-900 dark:text-white">{{ __('Kendali Penuh di Ujung Jari') }}</h2>
                <p class="text-gray-600 dark:text-secondaryText text-lg leading-relaxed mb-8">
                    {{ __('Pusat komando ekosistem pencarian leads Anda. Lewat tampilan menu ini, Anda mengoperasikan seluruh alur prospecting secara terpusat. Mulai dari menjalankan scraper, memvalidasi data ke Bank Data, hingga memantau performa harian tanpa perlu membuka banyak sistem.') }}
                </p>
                
                <div class="space-y-6">
                    <div class="flex items-start gap-5">
                        <div class="w-12 h-12 rounded-2xl bg-white dark:bg-emerald-500/10 shadow-sm border border-gray-100 dark:border-emerald-500/20 flex items-center justify-center shrink-0">
                            <i class="fas fa-desktop text-emerald-500 text-lg"></i>
                        </div>
                        <div>
                            <h4 class="font-bold text-gray-900 dark:text-white text-lg mb-2">{{ __('Tampilan Modern & Intuitif') }}</h4>
                            <p class="text-sm text-gray-500 dark:text-secondaryText leading-relaxed">{{ __('Akses langsung ke 8 fitur utama Data Jelajah dengan satu klik. Antarmuka didesain rapi agar tim admin dan sales Anda tidak pusing saat mengelola ribuan database harian.') }}</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Features Section (Sub-Menu) -->
<section class="py-20 border-t border-white/5 bg-bgDark1/30 relative overflow-hidden">
    <div class="absolute top-0 right-0 w-96 h-96 bg-emerald-500/5 blur-[120px] rounded-full"></div>
    <div class="content-container relative z-10 text-center">
        <h2 class="text-4xl md:text-5xl font-black mb-4">{{ __('Ekosistem Data Jelajah Terpadu') }}</h2>
        <p class="text-secondaryText mb-12 max-w-3xl mx-auto">{{ __('Sistem manajemen prospek menyeluruh. Dari pencarian data (scraping) di Google Maps, hingga eksekusi canvaser di lapangan.') }}</p>
        
        <div class="grid md:grid-cols-4 sm:grid-cols-2 gap-6 text-left">
            <!-- Cari Data -->
            <div class="card-premium p-6 group hover:shadow-[0_0_30px_rgba(16,185,129,0.2)] transition-all duration-500 border-emerald-500/20">
                <div class="w-10 h-10 bg-emerald-500/10 rounded-xl flex items-center justify-center mb-4">
                    <i class="fas fa-search-location text-emerald-500 text-lg"></i>
                </div>
                <h3 class="text-lg font-bold mb-3">{{ __('Cari Data (Scrape Maps)') }}</h3>
                <p class="text-xs text-secondaryText leading-relaxed">
                    {{ __('Scrape data prospek secara massal langsung dari Google Maps berdasarkan kata kunci industri dan lokasi spesifik.') }}
                </p>
            </div>

            <!-- Data Sementara -->
            <div class="card-premium p-6 group hover:shadow-[0_0_30px_rgba(16,185,129,0.2)] transition-all duration-500 border-emerald-500/20">
                <div class="w-10 h-10 bg-emerald-500/10 rounded-xl flex items-center justify-center mb-4">
                    <i class="fas fa-hourglass-half text-emerald-500 text-lg"></i>
                </div>
                <h3 class="text-lg font-bold mb-3">{{ __('Data Sementara') }}</h3>
                <p class="text-xs text-secondaryText leading-relaxed">
                    {{ __('Filter dan validasi data mentah hasil scraping sebelum dimasukkan ke dalam database utama bisnis Anda.') }}
                </p>
            </div>

            <!-- Data Master -->
            <div class="card-premium p-6 group hover:shadow-[0_0_30px_rgba(16,185,129,0.2)] transition-all duration-500 border-emerald-500/20">
                <div class="w-10 h-10 bg-emerald-500/10 rounded-xl flex items-center justify-center mb-4">
                    <i class="fas fa-database text-emerald-500 text-lg"></i>
                </div>
                <h3 class="text-lg font-bold mb-3">{{ __('Data Master') }}</h3>
                <p class="text-xs text-secondaryText leading-relaxed">
                    {{ __('Kumpulan seluruh data prospek yang telah divalidasi. Hanya dapat diakses dengan level keamanan tertinggi.') }}
                </p>
            </div>

            <!-- Data Bank -->
            <div class="card-premium p-6 group hover:shadow-[0_0_30px_rgba(16,185,129,0.2)] transition-all duration-500 border-emerald-500/20">
                <div class="w-10 h-10 bg-emerald-500/10 rounded-xl flex items-center justify-center mb-4">
                    <i class="fas fa-piggy-bank text-emerald-500 text-lg"></i>
                </div>
                <h3 class="text-lg font-bold mb-3">{{ __('Data Bank') }}</h3>
                <p class="text-xs text-secondaryText leading-relaxed">
                    {{ __('Distribusi data spesifik untuk digunakan oleh tim sales. Terintegrasi untuk pengiriman WhatsApp blast.') }}
                </p>
            </div>

            <!-- Peta Kanvas -->
            <div class="card-premium p-6 group hover:shadow-[0_0_30px_rgba(16,185,129,0.2)] transition-all duration-500 border-emerald-500/20">
                <div class="w-10 h-10 bg-emerald-500/10 rounded-xl flex items-center justify-center mb-4">
                    <i class="fas fa-map-marked-alt text-emerald-500 text-lg"></i>
                </div>
                <h3 class="text-lg font-bold mb-3">{{ __('Peta Kanvas') }}</h3>
                <p class="text-xs text-secondaryText leading-relaxed">
                    {{ __('Visualisasi lokasi pelanggan dalam bentuk peta untuk memudahkan tim canvaser membuat rute kunjungan.') }}
                </p>
            </div>

            <!-- Prospek -->
            <div class="card-premium p-6 group hover:shadow-[0_0_30px_rgba(16,185,129,0.2)] transition-all duration-500 border-emerald-500/20">
                <div class="w-10 h-10 bg-emerald-500/10 rounded-xl flex items-center justify-center mb-4">
                    <i class="fas fa-user-check text-emerald-500 text-lg"></i>
                </div>
                <h3 class="text-lg font-bold mb-3">{{ __('Prospek') }}</h3>
                <p class="text-xs text-secondaryText leading-relaxed">
                    {{ __('Manajemen pipeline prospek yang sudah terhubung, membantu tim sales memantau status calon klien (Hot/Cold).') }}
                </p>
            </div>

            <!-- Pengaturan Scraper -->
            <div class="card-premium p-6 group hover:shadow-[0_0_30px_rgba(16,185,129,0.2)] transition-all duration-500 border-emerald-500/20">
                <div class="w-10 h-10 bg-emerald-500/10 rounded-xl flex items-center justify-center mb-4">
                    <i class="fas fa-cogs text-emerald-500 text-lg"></i>
                </div>
                <h3 class="text-lg font-bold mb-3">{{ __('Pengaturan Scraper') }}</h3>
                <p class="text-xs text-secondaryText leading-relaxed">
                    {{ __('Atur parameter teknis pencarian data di Google Maps, limitasi kuota harian, hingga integrasi proxy pencarian.') }}
                </p>
            </div>

            <!-- Logs & Statistics -->
            <div class="card-premium p-6 group hover:shadow-[0_0_30px_rgba(16,185,129,0.2)] transition-all duration-500 border-emerald-500/20">
                <div class="w-10 h-10 bg-emerald-500/10 rounded-xl flex items-center justify-center mb-4">
                    <i class="fas fa-chart-line text-emerald-500 text-lg"></i>
                </div>
                <h3 class="text-lg font-bold mb-3">{{ __('Logs & Statistics') }}</h3>
                <p class="text-xs text-secondaryText leading-relaxed">
                    {{ __('Laporan lengkap mengenai performa scraping, jumlah data yang berhasil diambil, hingga riwayat aktivitas sistem.') }}
                </p>
            </div>
        </div>
    </div>
</section>

<!-- Final CTA -->
<section class="py-12 border-t border-white/5">
    <div class="content-container text-center fade-in">
        <h2 class="text-4xl md:text-6xl font-black mb-6">{{ __('Dominasi Lokasi Bisnis Anda') }}</h2>
        <p class="text-secondaryText text-xl mb-8 max-w-2xl mx-auto">{{ __('Jangan tunggu bola. Scrape dari Google Maps sekarang dan biarkan tim sales Anda bekerja dengan database tanpa batas.') }}</p>
        <a href="https://wa.me/628112663637" class="contained-button h-20 px-20 text-2xl font-bold btn-glow" style="background: linear-gradient(135deg, #10b981 0%, #047857 100%); border-color: rgba(16, 185, 129, 0.3); box-shadow: 0 10px 25px -5px rgba(16, 185, 129, 0.5); color: white;">
            {{ __('Konsultasi Sekarang') }}
        </a>
    </div>
</section>
@endsection
