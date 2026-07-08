@extends('layouts.solution')

@section('title', __('AiWhat Marketplace Sync - Sinkronisasi Toko Online Otomatis'))
@section('meta_description', __('Automasi sinkronisasi stok, pesanan, dan chat dari Tokopedia, Shopee, Lazada, OLX ke dalam satu dashboard. Kelola semua marketplace Anda dengan mudah menggunakan AiWhat Marketplace Sync.'))
@section('meta_keywords', 'Marketplace Sync, Omnichannel, Integrasi Tokopedia, Shopee, Sinkronisasi Stok, Kelola Banyak Toko, AiWhat Marketplace')

@section('content')
<!-- Hero Section -->
<section class="relative pt-24 pb-10 overflow-hidden section-glow-amber">
    <div class="content-container relative z-10">
        <div class="grid md:grid-cols-2 gap-16 items-center">
            <div class="fade-in">
                <div class="inline-flex items-center gap-2 bg-green-500/10 border border-green-500/20 px-4 py-2 rounded-full mb-6">
                    <span class="text-[10px] font-bold tracking-widest uppercase text-green-500">{{ __('Omnichannel Integration') }}</span>
                </div>
                <h1 class="text-5xl md:text-7xl font-black mb-8 leading-tight">
                    {{ __('Semua Toko Online') }} <br/>
                    <span class="text-green-500">{{ __('Dalam Satu Layar') }}</span>
                </h1>
                <p class="text-secondaryText text-xl leading-relaxed mb-10">
                    {{ __('Kelola pesanan, chat pelanggan, dan sinkronisasi stok dari Tokopedia, Shopee, OLX, hingga Kaskus secara terpusat. Menghemat waktu admin dan mencegah risiko overselling.') }}
                </p>
                <div class="flex flex-wrap gap-4">
                    <a href="https://wa.me/628112663637" class="contained-button h-16 px-12 text-lg font-bold btn-glow" style="background: linear-gradient(135deg, #22c55e 0%, #16a34a 100%); border-color: rgba(34, 197, 94, 0.3); box-shadow: 0 10px 25px -5px rgba(34, 197, 94, 0.5); color: white;">
                        {{ __('Konsultasi Gratis') }}
                    </a>
                </div>
            </div>
            <div class="relative fade-in">
                <div class="relative rounded-3xl overflow-hidden border border-white/10 shadow-2xl group flex justify-center items-center h-full min-h-[400px]">
                    <img src="{{ asset('images/previews/marketplace-sync-bento.webp') }}" alt="Marketplace Sync" class="w-full h-full object-cover grayscale-[0.2] group-hover:grayscale-0 transition-all duration-700">
                    <div class="absolute inset-0 bg-gradient-to-t from-bgDark2 via-transparent to-transparent"></div>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Features Section -->
<section class="py-20 border-t border-white/5 bg-bgDark1/30 relative overflow-hidden">
    <div class="content-container relative z-10 text-center">
        <h2 class="text-4xl md:text-5xl font-black mb-4">{{ __('Fitur Unggulan Marketplace Sync') }}</h2>
        <p class="text-secondaryText mb-12 max-w-3xl mx-auto">{{ __('Integrasi pintar untuk mengotomatiskan bisnis e-commerce Anda dari berbagai platform.') }}</p>
        
        <div class="grid md:grid-cols-3 gap-6 text-left">
            <div class="card-premium p-6 group hover:shadow-[0_0_30px_rgba(34,197,94,0.2)] transition-all duration-500 border-green-500/20">
                <div class="w-12 h-12 bg-green-500/10 rounded-xl flex items-center justify-center mb-4">
                    <i class="fas fa-sync-alt text-green-500 text-xl"></i>
                </div>
                <h3 class="text-xl font-bold mb-3">{{ __('Auto-Sync Stok') }}</h3>
                <p class="text-sm text-secondaryText leading-relaxed">
                    {{ __('Stok akan terpotong secara otomatis di semua marketplace ketika ada pesanan masuk dari salah satu platform.') }}
                </p>
            </div>

            <div class="card-premium p-6 group hover:shadow-[0_0_30px_rgba(34,197,94,0.2)] transition-all duration-500 border-green-500/20">
                <div class="w-12 h-12 bg-green-500/10 rounded-xl flex items-center justify-center mb-4">
                    <i class="fas fa-comments text-green-500 text-xl"></i>
                </div>
                <h3 class="text-xl font-bold mb-3">{{ __('Pusat Balas Chat') }}</h3>
                <p class="text-sm text-secondaryText leading-relaxed">
                    {{ __('Balas semua chat pembeli dari berbagai marketplace dalam satu dashboard tunggal, tak perlu pindah-pindah aplikasi.') }}
                </p>
            </div>

            <div class="card-premium p-6 group hover:shadow-[0_0_30px_rgba(34,197,94,0.2)] transition-all duration-500 border-green-500/20">
                <div class="w-12 h-12 bg-green-500/10 rounded-xl flex items-center justify-center mb-4">
                    <i class="fas fa-boxes text-green-500 text-xl"></i>
                </div>
                <h3 class="text-xl font-bold mb-3">{{ __('Manajemen Pesanan') }}</h3>
                <p class="text-sm text-secondaryText leading-relaxed">
                    {{ __('Proses pesanan massal, cetak resi pengiriman, dan lacak status paket dari seluruh channel penjualan dengan mudah.') }}
                </p>
            </div>
        </div>
    </div>
</section>

<!-- Final CTA -->
<section class="py-12 border-t border-white/5">
    <div class="content-container text-center fade-in">
        <h2 class="text-4xl md:text-6xl font-black mb-6">{{ __('Dominasi Semua Marketplace') }}</h2>
        <p class="text-secondaryText text-xl mb-8 max-w-2xl mx-auto">{{ __('Jangan biarkan pesaing mengambil alih pelanggan Anda. Otomatiskan semuanya sekarang.') }}</p>
        <a href="https://wa.me/628112663637" class="contained-button h-20 px-20 text-2xl font-bold btn-glow" style="background: linear-gradient(135deg, #22c55e 0%, #16a34a 100%); border-color: rgba(34, 197, 94, 0.3); box-shadow: 0 10px 25px -5px rgba(34, 197, 94, 0.5); color: white;">
            {{ __('Mulai Integrasi') }}
        </a>
    </div>
</section>
@endsection
