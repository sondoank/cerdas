@extends('layouts.solution')

@section('title', __('AiWhat Extension - Otomasi Browser Cerdas'))
@section('meta_description', __('Browser extension canggih dari AiWhat untuk scraping data, blast pesan otomatis, dan manajemen prospek langsung dari browser Chrome Anda.'))
@section('meta_keywords', 'AiWhat Extension, Chrome Extension WA, Scraper Data, Blast WhatsApp, Browser Automation, Ekstensi AiWhat')

@section('content')
<!-- Hero Section -->
<section class="relative pt-24 pb-10 overflow-hidden section-glow-amber">
    <div class="content-container relative z-10">
        <div class="grid md:grid-cols-2 gap-16 items-center">
            <div class="fade-in">
                <div class="inline-flex items-center gap-2 bg-blue-400/10 border border-blue-400/20 px-4 py-2 rounded-full mb-6">
                    <span class="text-[10px] font-bold tracking-widest uppercase text-blue-400">{{ __('Browser Automation') }}</span>
                </div>
                <h1 class="text-5xl md:text-7xl font-black mb-8 leading-tight">
                    {{ __('Kekuatan AI') }} <br/>
                    <span class="text-blue-400">{{ __('di Browser Anda') }}</span>
                </h1>
                <p class="text-secondaryText text-xl leading-relaxed mb-10">
                    {{ __('Ubah browser biasa Anda menjadi mesin pencari prospek otomatis. Ekstrak data kontak dari website mana pun, dan jalankan campaign langsung hanya dengan satu klik.') }}
                </p>
                <div class="flex flex-wrap gap-4">
                    <a href="{{ url('/download-extension') }}" class="contained-button h-16 px-12 text-lg font-bold btn-glow" style="background: linear-gradient(135deg, #60a5fa 0%, #3b82f6 100%); border-color: rgba(96, 165, 250, 0.3); box-shadow: 0 10px 25px -5px rgba(96, 165, 250, 0.5); color: white;">
                        <i class="fas fa-download mr-2"></i> {{ __('Download Extension') }}
                    </a>
                </div>
            </div>
            <div class="relative fade-in">
                <div class="relative rounded-3xl overflow-hidden border border-white/10 shadow-2xl group flex justify-center items-center h-full min-h-[400px]">
                    <img src="{{ asset('images/previews/browser-extension-bento.webp') }}" alt="AiWhat Extension" class="w-full h-full object-cover grayscale-[0.2] group-hover:grayscale-0 transition-all duration-700">
                    <div class="absolute inset-0 bg-gradient-to-t from-bgDark2 via-transparent to-transparent"></div>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Features Section -->
<section class="py-20 border-t border-white/5 bg-bgDark1/30 relative overflow-hidden">
    <div class="content-container relative z-10 text-center">
        <h2 class="text-4xl md:text-5xl font-black mb-4">{{ __('Fitur AiWhat Extension') }}</h2>
        <p class="text-secondaryText mb-12 max-w-3xl mx-auto">{{ __('Produktivitas tanpa batas langsung dari Google Chrome atau Edge browser Anda.') }}</p>
        
        <div class="grid md:grid-cols-3 gap-6 text-left">
            <div class="card-premium p-6 group hover:shadow-[0_0_30px_rgba(96,165,250,0.2)] transition-all duration-500 border-blue-400/20">
                <div class="w-12 h-12 bg-blue-400/10 rounded-xl flex items-center justify-center mb-4">
                    <i class="fas fa-spider text-blue-400 text-xl"></i>
                </div>
                <h3 class="text-xl font-bold mb-3">{{ __('Smart Web Scraping') }}</h3>
                <p class="text-sm text-secondaryText leading-relaxed">
                    {{ __('Buka halaman direktori bisnis mana pun, lalu biarkan ekstensi kami mengekstrak nama, nomor telepon, dan email secara otomatis ke database Anda.') }}
                </p>
            </div>

            <div class="card-premium p-6 group hover:shadow-[0_0_30px_rgba(96,165,250,0.2)] transition-all duration-500 border-blue-400/20">
                <div class="w-12 h-12 bg-blue-400/10 rounded-xl flex items-center justify-center mb-4">
                    <i class="fas fa-bolt text-blue-400 text-xl"></i>
                </div>
                <h3 class="text-xl font-bold mb-3">{{ __('Instant Broadcast') }}</h3>
                <p class="text-sm text-secondaryText leading-relaxed">
                    {{ __('Setelah mengekstrak kontak prospek, Anda bisa langsung mengatur pengiriman pesan promosi tanpa perlu memindahkan file Excel secara manual.') }}
                </p>
            </div>

            <div class="card-premium p-6 group hover:shadow-[0_0_30px_rgba(96,165,250,0.2)] transition-all duration-500 border-blue-400/20">
                <div class="w-12 h-12 bg-blue-400/10 rounded-xl flex items-center justify-center mb-4">
                    <i class="fas fa-shield-alt text-blue-400 text-xl"></i>
                </div>
                <h3 class="text-xl font-bold mb-3">{{ __('Aman & Anti-Banned') }}</h3>
                <p class="text-sm text-secondaryText leading-relaxed">
                    {{ __('Bekerja mensimulasikan klik manusia asli (Human Behavior Simulation) untuk menjaga keamanan akun Anda selama melakukan aktivitas otomatisasi.') }}
                </p>
            </div>
        </div>
    </div>
</section>

<!-- Final CTA -->
<section class="py-12 border-t border-white/5">
    <div class="content-container text-center fade-in">
        <h2 class="text-4xl md:text-6xl font-black mb-6">{{ __('Siap Mempercepat Kerjamu?') }}</h2>
        <p class="text-secondaryText text-xl mb-8 max-w-2xl mx-auto">{{ __('Install AiWhat Extension secara gratis dan nikmati kemudahan mencari prospek di web mana pun.') }}</p>
        <a href="{{ url('/download-extension') }}" class="contained-button h-20 px-20 text-2xl font-bold btn-glow" style="background: linear-gradient(135deg, #60a5fa 0%, #3b82f6 100%); border-color: rgba(96, 165, 250, 0.3); box-shadow: 0 10px 25px -5px rgba(96, 165, 250, 0.5); color: white;">
            {{ __('Install Sekarang') }}
        </a>
    </div>
</section>
@endsection
