@extends('layouts.solution')

@section('title', __('AiWhat Local Ranking Engine - Dashboard Optimasi GMB Otomatis'))
@section('meta_description', __('Pusat kendali otomatis untuk visibilitas lokal Anda. Kelola ulasan, postingan, dan audit kompetitor Google Business Profile dalam satu dashboard cerdas.'))
@section('meta_keywords', 'AiWhat Local Ranking Engine, Software SEO Lokal, GMB Dashboard, Auto Review Reply AI, Local SEO Tool')

@section('content')
<!-- Hero Section -->
<section class="relative pt-24 pb-10 overflow-hidden section-glow-amber">
    <div class="content-container relative z-10">
        <div class="grid md:grid-cols-2 gap-16 items-center">
            <div class="fade-in">
                <div class="inline-flex items-center gap-2 bg-amber-500/10 border border-amber-500/20 px-4 py-2 rounded-full mb-6">
                    <span class="text-[10px] font-bold tracking-widest uppercase text-amber-500">{{ __('Automated Maps Optimization') }}</span>
                </div>
                <h1 class="text-5xl md:text-7xl font-black mb-8 leading-tight">
                    {{ __('AiWhat Local') }} <br/>
                    <span class="text-amber-500">{{ __('Ranking Engine') }}</span>
                </h1>
                <p class="text-secondaryText text-xl leading-relaxed mb-10">
                    {{ __('Pusat kendali otomatis untuk visibilitas lokal Anda. Kelola ulasan, postingan, dan audit kompetitor Google Business Profile dalam satu dashboard cerdas berbasis AI.') }}
                </p>
                <div class="flex flex-wrap gap-4">
                    <a href="https://portal.aiwhat.in/register" class="contained-button h-16 px-12 text-lg font-bold btn-glow bg-amber-600 border-amber-500">
                        {{ __('Buka Dashboard Maps') }}
                    </a>
                </div>
            </div>
            <div class="relative fade-in">
                <div class="relative rounded-3xl overflow-hidden border border-white/10 shadow-2xl group">
                    <img src="{{ asset('images/previews/local-ranking-engine-hero.webp') }}" alt="Local Ranking Engine" class="w-full grayscale-[0.2] group-hover:grayscale-0 transition-all duration-700">
                    <div class="absolute inset-0 bg-gradient-to-t from-bgDark2 via-transparent to-transparent"></div>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Engine Capabilities -->
<section class="py-16 bg-bgDark1/50">
    <div class="content-container">
        <div class="text-center mb-12 fade-in">
            <h2 class="text-4xl font-black mb-4">{{ __('Fitur Engineering Local SEO') }}</h2>
            <p class="text-secondaryText">{{ __('Teknologi dibalik dominasi lokal bisnis Anda.') }}</p>
        </div>
        
        <div class="grid md:grid-cols-3 gap-8">
            <div class="card-premium p-10 fade-in">
                <div class="icon-sphere bg-amber-500/10 text-amber-500">
                    <i class="fas fa-robot"></i>
                </div>
                <h3 class="text-xl font-bold mb-4">{{ __('AI Sentiment Response') }}</h3>
                <p class="text-sm text-secondaryText leading-relaxed">
                    {{ __('Engine kami menganalisis sentimen ulasan pelanggan dan memberikan balasan yang personal serta mengandung keyword SEO secara otomatis.') }}
                </p>
            </div>
            <div class="card-premium p-10 fade-in delay-100">
                <div class="icon-sphere bg-amber-500/10 text-amber-500">
                    <i class="fas fa-chart-line"></i>
                </div>
                <h3 class="text-xl font-bold mb-4">{{ __('Ranking Tracker') }}</h3>
                <p class="text-sm text-secondaryText leading-relaxed">
                    {{ __('Pantau posisi bisnis Anda di Google Maps untuk berbagai keyword strategis secara harian dengan data yang akurat.') }}
                </p>
            </div>
            <div class="card-premium p-10 fade-in delay-200">
                <div class="icon-sphere bg-amber-500/10 text-amber-500">
                    <i class="fas fa-file-shield"></i>
                </div>
                <h3 class="text-xl font-bold mb-4">{{ __('NAP Integrity Audit') }}</h3>
                <p class="text-sm text-secondaryText leading-relaxed">
                    {{ __('Sistem audit otomatis yang memastikan konsistensi Nama, Alamat, dan No. Telepon Anda di berbagai platform direktori bisnis.') }}
                </p>
            </div>
        </div>
    </div>
</section>

<!-- Dashboard Preview Section -->
<section class="py-20 border-t border-white/5">
    <div class="content-container">
        <div class="grid md:grid-cols-2 gap-16 items-center">
            <div class="fade-in order-last md:order-first">
                <div class="p-8 bg-amber-600/10 rounded-[40px] border border-amber-500/20">
                    <div class="space-y-6">
                        <div class="flex gap-4 items-center p-4 bg-bgDark2 rounded-2xl border border-white/10">
                            <div class="w-10 h-10 bg-amber-500/20 rounded-full flex items-center justify-center">
                                <i class="fas fa-check text-amber-500 text-xs"></i>
                            </div>
                            <div class="text-sm font-medium">Auto-Sync Google Business Profile</div>
                        </div>
                        <div class="flex gap-4 items-center p-4 bg-bgDark2 rounded-2xl border border-white/10">
                            <div class="w-10 h-10 bg-amber-500/20 rounded-full flex items-center justify-center">
                                <i class="fas fa-check text-amber-500 text-xs"></i>
                            </div>
                            <div class="text-sm font-medium">Bulk Post Scheduling for GMB</div>
                        </div>
                        <div class="flex gap-4 items-center p-4 bg-bgDark2 rounded-2xl border border-white/10">
                            <div class="w-10 h-10 bg-amber-500/20 rounded-full flex items-center justify-center">
                                <i class="fas fa-check text-amber-500 text-xs"></i>
                            </div>
                            <div class="text-sm font-medium">AI Insights for Competitive Edge</div>
                        </div>
                    </div>
                </div>
            </div>
            <div class="fade-in">
                <h2 class="text-4xl font-black mb-6">{{ __('Dominasi Tanpa Ribet') }}</h2>
                <p class="text-secondaryText text-lg mb-8">
                    {{ __('Lupakan cara manual memperbarui profil bisnis Anda. Biarkan Engine kami yang bekerja, sementara Anda fokus melayani pelanggan yang berdatangan.') }}
                </p>
                <div class="inline-flex p-4 bg-white/5 rounded-3xl border border-white/10">
                    <div class="px-8 py-2">
                        <p class="text-xs font-bold text-secondaryText uppercase mb-1">{{ __('Efisiensi Waktu') }}</p>
                        <p class="text-2xl font-black text-amber-500">Up to 85%</p>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Final CTA -->
<section class="py-12 border-t border-white/5 text-center">
    <div class="content-container fade-in">
        <h2 class="text-4xl md:text-5xl font-black mb-8">{{ __('Mulai Ranking Nomor 1 Hari Ini') }}</h2>
        <p class="text-secondaryText text-xl mb-12 max-w-2xl mx-auto">{{ __('Jangan berikan pelanggan lokal Anda ke kompetitor. Aktifkan Ranking Engine Anda sekarang.') }}</p>
        <div class="flex flex-col md:flex-row justify-center gap-6">
            <a href="https://portal.aiwhat.in/register" class="contained-button h-18 px-16 text-xl font-bold btn-glow bg-amber-600">
                {{ __('Daftar Sekarang') }}
            </a>
            <a href="{{ url('/local-seo-booster') }}" class="outlined-button h-18 px-16 text-xl">
                {{ __('Pelajari Solusinya') }}
            </a>
        </div>
    </div>
</section>
@endsection
