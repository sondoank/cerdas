@extends('layouts.solution')

@section('title', __('AiWhat Social Automator - Platform Automasi Konten & Visual AI'))
@section('meta_description', __('Platform SaaS all-in-one untuk manajemen media sosial. Dilengkapi AI Content Generator, Image Creator, dan Auto-Scheduler untuk skalabilitas konten tanpa batas.'))
@section('meta_keywords', 'AiWhat Social Automator, SaaS Content AI, AI Image Generator, Social Media Scheduler, Otomasi Konten Visual')

@section('content')
<!-- Hero Section -->
<section class="relative pt-24 pb-10 overflow-hidden section-glow-blue">
    <div class="content-container relative z-10">
        <div class="grid md:grid-cols-2 gap-16 items-center">
            <div class="fade-in">
                <div class="inline-flex items-center gap-2 bg-blue-500/10 border border-blue-500/20 px-4 py-2 rounded-full mb-6">
                    <span class="text-[10px] font-bold tracking-widest uppercase text-blue-400">{{ __('Advanced SaaS Platform') }}</span>
                </div>
                <h1 class="text-5xl md:text-7xl font-black mb-8 leading-tight">
                    {{ __('AiWhat Social') }} <br/>
                    <span class="text-blue-400">{{ __('Automator') }}</span>
                </h1>
                <p class="text-secondaryText text-xl leading-relaxed mb-10">
                    {{ __('Platform SaaS all-in-one untuk manajemen media sosial. Dilengkapi dengan AI Content Generator, Image Creator, dan Auto-Scheduler untuk skalabilitas konten tanpa batas.') }}
                </p>
                <div class="flex flex-wrap gap-4">
                    <a href="https://portal.aiwhat.in/register" class="contained-button h-16 px-12 text-lg font-bold btn-glow bg-blue-600 border-blue-500">
                        {{ __('Mulai Pakai Tools') }}
                    </a>
                </div>
            </div>
            <div class="relative fade-in">
                <div class="relative rounded-3xl overflow-hidden border border-white/10 shadow-2xl group">
                    <img src="{{ asset('images/previews/social-automator-hero.webp') }}" alt="AiWhat Social Automator" class="w-full grayscale-[0.2] group-hover:grayscale-0 transition-all duration-700">
                    <div class="absolute inset-0 bg-gradient-to-t from-bgDark2 via-transparent to-transparent"></div>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Product Features Deep Dive -->
<section class="py-16 bg-bgDark1/50">
    <div class="content-container">
        <div class="text-center mb-12 fade-in">
            <h2 class="text-4xl font-black mb-4">{{ __('Fitur Teknis Unggulan') }}</h2>
            <p class="text-secondaryText">{{ __('Segala yang Anda butuhkan untuk otomasi konten profesional.') }}</p>
        </div>
        
        <div class="grid md:grid-cols-3 gap-8">
            <!-- Feature 1 -->
            <div class="card-premium p-10 fade-in">
                <div class="w-14 h-14 bg-blue-500/10 rounded-2xl flex items-center justify-center mb-6 border border-blue-500/20">
                    <i class="fas fa-brain text-2xl text-blue-400"></i>
                </div>
                <h3 class="text-xl font-bold mb-4">{{ __('AI Data Brain') }}</h3>
                <p class="text-sm text-secondaryText leading-relaxed">
                    {{ __('AI yang mempelajari niche bisnis Anda untuk menghasilkan konten yang relevan, edukatif, dan menghibur secara otomatis.') }}
                </p>
            </div>
            
            <!-- Feature 2 -->
            <div class="card-premium p-10 fade-in delay-100">
                <div class="w-14 h-14 bg-blue-500/10 rounded-2xl flex items-center justify-center mb-6 border border-blue-500/20">
                    <i class="fas fa-image text-2xl text-blue-400"></i>
                </div>
                <h3 class="text-xl font-bold mb-4">{{ __('AI Image Generator') }}</h3>
                <p class="text-sm text-secondaryText leading-relaxed">
                    {{ __('Buat visual postingan unik tanpa perlu desainer. Cukup masukkan prompt, AI akan menciptakan gambar siap pakai.') }}
                </p>
            </div>
            
            <!-- Feature 3 -->
            <div class="card-premium p-10 fade-in delay-200">
                <div class="w-14 h-14 bg-blue-500/10 rounded-2xl flex items-center justify-center mb-6 border border-blue-500/20">
                    <i class="fas fa-calendar-alt text-2xl text-blue-400"></i>
                </div>
                <h3 class="text-xl font-bold mb-4">{{ __('Bulk Content Generator') }}</h3>
                <p class="text-sm text-secondaryText leading-relaxed">
                    {{ __('Produksi konten untuk 30 hari ke depan hanya dalam hitungan menit. Hemat waktu operasional hingga 90%.') }}
                </p>
            </div>
        </div>
    </div>
</section>

<!-- Integration Section -->
<section class="py-16 border-t border-white/5">
    <div class="content-container">
        <div class="grid md:grid-cols-2 gap-16 items-center">
            <div class="fade-in">
                <h2 class="text-4xl font-black mb-6">{{ __('Integrasi Multi-Platform') }}</h2>
                <p class="text-secondaryText text-lg mb-8">
                    {{ __('Kelola semua akun media sosial Anda dari satu pusat komando. Tidak perlu login-logout di banyak device.') }}
                </p>
                <div class="grid grid-cols-2 gap-4">
                    <div class="flex items-center gap-3 p-4 bg-white/5 rounded-2xl border border-white/10">
                        <i class="fab fa-instagram text-pink-500"></i>
                        <span class="text-sm font-bold">Instagram</span>
                    </div>
                    <div class="flex items-center gap-3 p-4 bg-white/5 rounded-2xl border border-white/10">
                        <i class="fab fa-tiktok text-white"></i>
                        <span class="text-sm font-bold">TikTok</span>
                    </div>
                    <div class="flex items-center gap-3 p-4 bg-white/5 rounded-2xl border border-white/10">
                        <i class="fab fa-facebook text-blue-500"></i>
                        <span class="text-sm font-bold">Facebook</span>
                    </div>
                    <div class="flex items-center gap-3 p-4 bg-white/5 rounded-2xl border border-white/10">
                        <i class="fab fa-linkedin text-blue-400"></i>
                        <span class="text-sm font-bold">LinkedIn</span>
                    </div>
                </div>
            </div>
            <div class="fade-in order-first md:order-last">
                <div class="p-8 bg-blue-600/10 rounded-[40px] border border-blue-500/20">
                    <div class="space-y-6">
                        <div class="flex gap-4 items-center p-4 bg-bgDark2 rounded-2xl border border-white/10">
                            <div class="w-10 h-10 bg-blue-500/20 rounded-full flex items-center justify-center">
                                <i class="fas fa-check text-blue-400 text-xs"></i>
                            </div>
                            <div class="text-sm font-medium">Auto-Post dari Dashboard Portal</div>
                        </div>
                        <div class="flex gap-4 items-center p-4 bg-bgDark2 rounded-2xl border border-white/10">
                            <div class="w-10 h-10 bg-blue-500/20 rounded-full flex items-center justify-center">
                                <i class="fas fa-check text-blue-400 text-xs"></i>
                            </div>
                            <div class="text-sm font-medium">Tanpa Perlu Sewa VPS Lagi</div>
                        </div>
                        <div class="flex gap-4 items-center p-4 bg-bgDark2 rounded-2xl border border-white/10">
                            <div class="w-10 h-10 bg-blue-500/20 rounded-full flex items-center justify-center">
                                <i class="fas fa-check text-blue-400 text-xs"></i>
                            </div>
                            <div class="text-sm font-medium">Bisa Pakai Device Sendiri (Hybrid)</div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Final CTA -->
<section class="py-20 border-t border-white/5 text-center">
    <div class="content-container fade-in">
        <h2 class="text-4xl md:text-5xl font-black mb-8">{{ __('Siap Mengotomasi Brand Anda?') }}</h2>
        <p class="text-secondaryText text-xl mb-12 max-w-2xl mx-auto">{{ __('Dapatkan akses ke tools automasi tercanggih sekarang. Skalakan konten Anda tanpa batas.') }}</p>
        <div class="flex flex-col md:flex-row justify-center gap-6">
            <a href="https://portal.aiwhat.in/register" class="contained-button h-18 px-16 text-xl font-bold btn-glow bg-blue-600">
                {{ __('Daftar Sekarang') }}
            </a>
            <a href="{{ url('/social-media-automation') }}" class="outlined-button h-18 px-16 text-xl">
                {{ __('Pelajari Solusinya') }}
            </a>
        </div>
    </div>
</section>
@endsection
