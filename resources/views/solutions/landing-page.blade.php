@extends('layouts.solution')

@section('title', __('AiWhat Builder LandingPage - Buat Website Jualan Tanpa Coding'))
@section('meta_description', __('Buat sales page profesional dan link bio dalam hitungan menit. Didesain khusus untuk meningkatkan konversi iklan dengan fitur Drag & Drop tanpa coding.'))
@section('meta_keywords', 'AiWhat Builder LandingPage, Buat Website Tanpa Coding, Landing Page Builder Indonesia, Link Bio Professional, Sales Page Creator')

@section('content')
<!-- Hero Section -->
<section class="relative pt-24 pb-24 overflow-hidden section-glow-pink">
    <div class="content-container relative z-10">
        <div class="grid md:grid-cols-2 gap-16 items-center">
            <div class="fade-in">
                <div class="inline-flex items-center gap-2 bg-pink-500/10 border border-pink-500/20 px-4 py-2 rounded-full mb-6">
                    <span class="text-[10px] font-bold tracking-widest uppercase text-pink-500">{{ __('Drag & Drop Conversion Builder') }}</span>
                </div>
                <h1 class="text-5xl md:text-7xl font-black mb-8 leading-tight">
                    {{ __('Website Jualan') }} <br/>
                    <span class="text-pink-500">{{ __('Tanpa Coding') }}</span>
                </h1>
                <p class="text-secondaryText text-xl leading-relaxed mb-10">
                    {{ __('Buat sales page profesional, link bio, hingga katalog kuliner dalam hitungan menit. Didesain khusus untuk meningkatkan konversi iklan dan penjualan Anda.') }}
                </p>
                <div class="flex flex-wrap gap-4">
                    <a href="https://portal.aiwhat.in/register" class="contained-button h-16 px-12 text-lg font-bold btn-glow bg-pink-600 border-pink-500">
                        {{ __('Mulai Buat Landing Page') }}
                    </a>
                </div>
            </div>
            <div class="relative fade-in">
                <div class="relative rounded-[40px] overflow-hidden border border-white/10 shadow-2xl z-10 group">
                    <img src="{{ asset('images/previews/builder-pro-hero.webp') }}" alt="LandingPage Builder" class="w-full grayscale-[0.2] group-hover:grayscale-0 transition-all duration-700">
                    <div class="absolute inset-0 bg-gradient-to-t from-bgDark2 via-transparent to-transparent"></div>
                </div>
                <!-- Floating Elements -->
                <div class="absolute -top-6 -left-6 bg-pink-600 p-6 rounded-3xl shadow-2xl z-20 hidden lg:block animate-bounce-slow">
                    <i class="fas fa-magic text-white text-3xl"></i>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Features Bento -->
<section class="py-24 bg-bgDark1/50">
    <div class="content-container">
        <div class="text-center mb-16 fade-in">
            <h2 class="text-4xl font-black mb-4">{{ __('Fitur Unggulan AiWhat Builder') }}</h2>
            <p class="text-secondaryText">{{ __('Segala yang Anda butuhkan untuk membangun identitas digital yang kuat.') }}</p>
        </div>
        
        <div class="grid md:grid-cols-3 gap-8">
            <div class="card-premium p-10 fade-in border-pink-500/20">
                <i class="fas fa-mouse-pointer text-pink-500 text-3xl mb-6"></i>
                <h3 class="text-xl font-bold mb-4">{{ __('Drag & Drop Editor') }}</h3>
                <p class="text-sm text-secondaryText leading-relaxed">
                    {{ __('Susun elemen website Anda semudah menyusun puzzle. Tidak butuh keahlian IT atau desain grafis sama sekali.') }}
                </p>
            </div>
            <div class="card-premium p-10 fade-in delay-100 border-pink-500/20">
                <i class="fas fa-mobile-screen text-pink-500 text-3xl mb-6"></i>
                <h3 class="text-xl font-bold mb-4">{{ __('Mobile Responsive') }}</h3>
                <p class="text-sm text-secondaryText leading-relaxed">
                    {{ __('Tampilan otomatis menyesuaikan di smartphone, tablet, dan PC. Pastikan pengunjung Anda nyaman di perangkat apapun.') }}
                </p>
            </div>
            <div class="card-premium p-10 fade-in delay-200 border-pink-500/20">
                <i class="fab fa-whatsapp text-green-500 text-3xl mb-6"></i>
                <h3 class="text-xl font-bold mb-4">{{ __('Integrasi WA Langsung') }}</h3>
                <p class="text-sm text-secondaryText leading-relaxed">
                    {{ __('Dilengkapi tombol chat otomatis yang terhubung langsung ke WhatsApp Anda untuk penutupan penjualan lebih cepat.') }}
                </p>
            </div>
        </div>
    </div>
</section>

<!-- Stats / Conversion Section -->
<section class="py-24 border-t border-white/5">
    <div class="content-container">
        <div class="grid md:grid-cols-2 gap-16 items-center">
            <div class="fade-in">
                <h2 class="text-4xl font-black mb-6">{{ __('Maksimalkan Konversi Iklan') }}</h2>
                <p class="text-secondaryText text-lg mb-8">
                    {{ __('Landing page yang lambat dan berantakan membuang budget iklan Anda. AiWhat Builder dioptimasi untuk kecepatan loading super cepat dan struktur yang mendorong klik.') }}
                </p>
                <div class="flex gap-8">
                    <div>
                        <p class="text-3xl font-black text-pink-500">0.8s</p>
                        <p class="text-[10px] text-white/40 uppercase font-bold tracking-widest">Avg. Load Time</p>
                    </div>
                    <div class="w-px h-12 bg-white/10"></div>
                    <div>
                        <p class="text-3xl font-black text-pink-500">100+</p>
                        <p class="text-[10px] text-white/40 uppercase font-bold tracking-widest">Premium Templates</p>
                    </div>
                </div>
            </div>
            <div class="fade-in order-first md:order-last">
                <div class="p-8 bg-pink-600/5 rounded-[40px] border border-pink-500/10">
                    <img src="{{ asset('images/previews/builder-real.webp') }}" alt="Speed Optimization" class="rounded-2xl shadow-2xl grayscale-[0.2]">
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Final CTA -->
<section class="py-24 border-t border-white/5 text-center bg-gradient-to-b from-transparent to-pink-500/5">
    <div class="content-container fade-in">
        <h2 class="text-4xl md:text-6xl font-black mb-8">{{ __('Siap Punya Website Jualan?') }}</h2>
        <p class="text-secondaryText text-xl mb-12 max-w-2xl mx-auto">{{ __('Jangan tunda lagi. Buat landing page profesional Anda sekarang dan mulai hasilkan penjualan.') }}</p>
        <div class="flex flex-col md:flex-row justify-center gap-6">
            <a href="https://portal.aiwhat.in/register" class="contained-button h-18 px-16 text-xl font-bold btn-glow bg-pink-600">
                {{ __('Coba Sekarang - Gratis') }}
            </a>
            <a href="https://wa.me/628112663637" class="outlined-button h-18 px-16 text-xl">
                {{ __('Tanya Expert Kami') }}
            </a>
        </div>
    </div>
</section>
@endsection
