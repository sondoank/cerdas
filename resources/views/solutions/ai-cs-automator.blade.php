@extends('layouts.solution')

@section('title', __('AiWhat CS Automator - Staff Customer Service AI 24/7'))
@section('meta_description', __('Gantikan biaya CS manual dengan asisten AI cerdas. Mampu menjawab stok realtime, melakukan closing penjualan, dan aktif melayani pelanggan 24 jam nonstop.'))
@section('meta_keywords', 'AiWhat CS Automator, Chatbot AI Pintar, Otomasi Customer Service, AI Sales Assistant, WhatsApp Chatbot Business')

@section('content')
<!-- Hero Section -->
<section class="relative pt-24 pb-24 overflow-hidden section-glow-amber">
    <div class="content-container relative z-10">
        <div class="grid md:grid-cols-2 gap-16 items-center">
            <div class="fade-in">
                <div class="inline-flex items-center gap-2 bg-amber-500/10 border border-amber-500/20 px-4 py-2 rounded-full mb-6">
                    <span class="text-[10px] font-bold tracking-widest uppercase text-amber-500">{{ __('The Ultimate AI Brain') }}</span>
                </div>
                <h1 class="text-5xl md:text-7xl font-black mb-8 leading-tight">
                    {{ __('Staff CS Pintar') }} <br/>
                    <span class="text-amber-500">{{ __('Bekerja 24/7') }}</span>
                </h1>
                <p class="text-secondaryText text-xl leading-relaxed mb-10">
                    {{ __('Bukan sekadar Chatbot biasa. Ini adalah asisten cerdas yang memahami data produk Anda, bisa membaca stok realtime, dan melakukan closing seperti CS profesional 24 jam nonstop.') }}
                </p>
                <div class="flex flex-wrap gap-4">
                    <a href="https://portal.aiwhat.in/register" class="contained-button h-16 px-12 text-lg font-bold btn-glow bg-amber-600 border-amber-500">
                        {{ __('Aktifkan Otak AI') }}
                    </a>
                </div>
            </div>
            <div class="relative fade-in">
                <div class="relative rounded-[40px] overflow-hidden border border-white/10 shadow-2xl z-10 group">
                    <img src="{{ asset('images/previews/ai-cs-automator-hero.webp') }}" alt="AiWhat CS Automator" class="w-full grayscale-[0.2] group-hover:grayscale-0 transition-all duration-700">
                    <div class="absolute inset-0 bg-gradient-to-t from-bgDark2 via-transparent to-transparent"></div>
                </div>
                <!-- Floating Card -->
                <div class="absolute -bottom-6 -left-6 bg-bgDark3 border border-white/10 p-6 rounded-3xl shadow-2xl z-20 max-w-[200px] fade-in delay-500">
                    <div class="flex items-center gap-3 mb-2">
                        <div class="w-2 h-2 rounded-full bg-green-500 animate-pulse"></div>
                        <span class="text-[10px] font-bold text-white uppercase">{{ __('System Active') }}</span>
                    </div>
                    <p class="text-[11px] text-secondaryText leading-relaxed">{{ __('AI sedang melayani 42 pelanggan secara bersamaan...') }}</p>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Comparison Section -->
<section class="py-24 border-t border-white/5 bg-bgDark1/30">
    <div class="content-container">
        <div class="text-center mb-16 fade-in">
            <h2 class="text-4xl font-black mb-4">{{ __('Manusia vs AiWhat CS') }}</h2>
            <p class="text-secondaryText">{{ __('Kenapa bisnis modern beralih ke otomasi AI?') }}</p>
        </div>
        
        <div class="grid md:grid-cols-2 gap-8">
            <!-- Manual CS -->
            <div class="card-premium p-10 border-red-500/10">
                <h3 class="text-xl font-bold mb-8 text-red-400 flex items-center gap-3">
                    <i class="fas fa-user-clock"></i> {{ __('CS Manual (Lama)') }}
                </h3>
                <ul class="space-y-6">
                    <li class="flex gap-4 items-start">
                        <i class="fas fa-times-circle text-red-500 mt-1"></i>
                        <div>
                            <p class="text-white font-bold text-sm">{{ __('Terbatas Jam Kerja') }}</p>
                            <p class="text-xs text-secondaryText">{{ __('Chat malam hari baru dibalas besok pagi (Potensi loss sales).') }}</p>
                        </div>
                    </li>
                    <li class="flex gap-4 items-start">
                        <i class="fas fa-times-circle text-red-500 mt-1"></i>
                        <div>
                            <p class="text-white font-bold text-sm">{{ __('Bisa Lelah & Typo') }}</p>
                            <p class="text-xs text-secondaryText">{{ __('Kualitas jawaban menurun saat chat menumpuk.') }}</p>
                        </div>
                    </li>
                    <li class="flex gap-4 items-start">
                        <i class="fas fa-times-circle text-red-500 mt-1"></i>
                        <div>
                            <p class="text-white font-bold text-sm">{{ __('Biaya Gaji Tinggi') }}</p>
                            <p class="text-xs text-secondaryText">{{ __('Butuh banyak orang untuk melayani ribuan chat.') }}</p>
                        </div>
                    </li>
                </ul>
            </div>

            <!-- AI CS -->
            <div class="card-premium p-10 border-amber-500/30 bg-amber-500/5">
                <h3 class="text-xl font-bold mb-8 text-amber-500 flex items-center gap-3">
                    <i class="fas fa-robot"></i> {{ __('AiWhat CS (Smart)') }}
                </h3>
                <ul class="space-y-6">
                    <li class="flex gap-4 items-start">
                        <i class="fas fa-check-circle text-amber-500 mt-1"></i>
                        <div>
                            <p class="text-white font-bold text-sm">{{ __('Aktif 24 Jam Nonstop') }}</p>
                            <p class="text-xs text-secondaryText">{{ __('Balas instan dalam hitungan detik, kapanpun pelanggan bertanya.') }}</p>
                        </div>
                    </li>
                    <li class="flex gap-4 items-start">
                        <i class="fas fa-check-circle text-amber-500 mt-1"></i>
                        <div>
                            <p class="text-white font-bold text-sm">{{ __('Database Intelligence') }}</p>
                            <p class="text-xs text-secondaryText">{{ __('Jawaban akurat berdasarkan data produk & stok yang Anda berikan.') }}</p>
                        </div>
                    </li>
                    <li class="flex gap-4 items-start">
                        <i class="fas fa-check-circle text-amber-500 mt-1"></i>
                        <div>
                            <p class="text-white font-bold text-sm">{{ __('Skalabilitas Tanpa Batas') }}</p>
                            <p class="text-xs text-secondaryText">{{ __('Layani 10 atau 10.000 chat sekaligus dengan biaya yang sama.') }}</p>
                        </div>
                    </li>
                </ul>
            </div>
        </div>
    </div>
</section>

<!-- Features Deep Dive -->
<section class="py-24 border-t border-white/5">
    <div class="content-container">
        <div class="grid md:grid-cols-3 gap-8">
            <div class="card-premium p-10 fade-in border-amber-500/20">
                <i class="fas fa-database text-amber-500 text-3xl mb-6"></i>
                <h3 class="text-xl font-bold mb-4">{{ __('Real-time Stock Read') }}</h3>
                <p class="text-sm text-secondaryText leading-relaxed">
                    {{ __('AI dapat menjawab ketersediaan stok barang Anda secara langsung tanpa bantuan manual. Sangat akurat dan instan.') }}
                </p>
            </div>
            <div class="card-premium p-10 fade-in delay-100 border-amber-500/20">
                <i class="fas fa-comments-dollar text-amber-500 text-3xl mb-6"></i>
                <h3 class="text-xl font-bold mb-4">{{ __('Closing Specialist') }}</h3>
                <p class="text-sm text-secondaryText leading-relaxed">
                    {{ __('Diprogram khusus dengan teknik sales copywriting untuk membujuk calon pembeli hingga terjadi transaksi.') }}
                </p>
            </div>
            <div class="card-premium p-10 fade-in delay-200 border-amber-500/20">
                <i class="fas fa-language text-amber-500 text-3xl mb-6"></i>
                <h3 class="text-xl font-bold mb-4">{{ __('Multi-Language AI') }}</h3>
                <p class="text-sm text-secondaryText leading-relaxed">
                    {{ __('Mampu menjawab dalam berbagai bahasa dan dialek, memastikan pelanggan dari manapun merasa terlayani dengan baik.') }}
                </p>
            </div>
        </div>
    </div>
</section>

<!-- Final CTA -->
<section class="py-24 border-t border-white/5 text-center bg-gradient-to-b from-transparent to-amber-500/5">
    <div class="content-container fade-in">
        <h2 class="text-4xl md:text-6xl font-black mb-8">{{ __('Berikan Bisnis Anda "Otak" Sekarang') }}</h2>
        <p class="text-secondaryText text-xl mb-12 max-w-2xl mx-auto">{{ __('Hemat biaya operasional dan tingkatkan kepuasan pelanggan dengan teknologi CS AI tercanggih.') }}</p>
        <div class="flex flex-col md:flex-row justify-center gap-6">
            <a href="https://portal.aiwhat.in/register" class="contained-button h-18 px-16 text-xl font-bold btn-glow bg-amber-600">
                {{ __('Daftar & Mulai Trial') }}
            </a>
            <a href="https://wa.me/628112663637" class="outlined-button h-18 px-16 text-xl">
                {{ __('Konsultasi Gratis') }}
            </a>
        </div>
    </div>
</section>
@endsection
