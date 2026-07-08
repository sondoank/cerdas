@extends('layouts.solution')

@section('title', __('WhatsApp Automation - Teknologi Anti-Blokir & Broadcast'))
@section('meta_description', __('Optimalkan pemasaran WhatsApp Anda dengan teknologi Hybrid Mobile Agent. Kirim broadcast massal dengan aman, chatbot AI pintar, dan sistem anti-blokir tercanggih.'))
@section('meta_keywords', 'WhatsApp Automation, WA Blast Anti Blokir, Chatbot WhatsApp AI, Software Broadcast WA, WhatsApp Business API')

@section('content')
<!-- Hero Section -->
<section class="relative pt-24 pb-12 overflow-hidden section-glow-amber">
    <div class="content-container relative z-10">
        <div class="grid md:grid-cols-2 gap-16 items-center">
            <div class="fade-in">
                <div class="inline-flex items-center gap-2 bg-amber-500/10 border border-amber-500/20 px-4 py-2 rounded-full mb-6">
                    <span class="text-[10px] font-bold tracking-widest uppercase text-amber-500">{{ __('Hybrid Technology') }}</span>
                </div>
                <h1 class="text-5xl md:text-7xl font-black mb-8 leading-tight">
                    {{ __('WhatsApp Automation') }} <br/>
                    <span class="text-amber-500">{{ __('Tanpa Takut Blokir') }}</span>
                </h1>
                <p class="text-secondaryText text-xl leading-relaxed mb-10">
                    {{ __('Gabungkan kekuatan AI dengan nomor HP asli Anda. Kirim ribuan pesan, balas chat pelanggan secara instan, dan kelola database dalam satu sistem yang aman.') }}
                </p>
                <div class="flex flex-wrap gap-4">
                    <a href="https://wa.me/628112663637?text=Halo+Admin+AiWhat,+saya+tertarik+dengan+solusi+Otomasi+WhatsApp+Tanpa+Takut+Blokir.+Bisa+tolong+jelaskan+lebih+lanjut+mengenai+penerapannya+untuk+bisnis+saya?" class="contained-button h-16 px-12 text-lg font-bold btn-glow bg-amber-600 border-amber-500">
                        {{ __('Konsultasi WA Blast') }}
                    </a>
                </div>
            </div>
            <div class="relative fade-in">
                <div class="relative rounded-3xl overflow-hidden border border-white/10 shadow-2xl">
                    <img src="{{ asset('images/previews/mobile-agent-real.webp') }}" alt="WhatsApp Automation" class="w-full grayscale-[0.2] hover:grayscale-0 transition-all duration-700">
                </div>
                <div class="absolute -bottom-6 -left-6 bg-amber-500 p-6 rounded-2xl shadow-xl hidden md:block">
                    <i class="fab fa-whatsapp text-4xl text-white"></i>
                </div>
            </div>
        </div>
    </div>
</section>

<section class="py-16 bg-bgDark1/50">
    <div class="content-container">
        <div class="text-center mb-12 fade-in">
            <h2 class="text-4xl font-black mb-4">{{ __('Fitur Unggulan WhatsApp Automation') }}</h2>
            <p class="text-secondaryText">{{ __('Segala yang Anda butuhkan untuk mendominasi pasar WhatsApp.') }}</p>
        </div>
        
        <div class="grid md:grid-cols-2 lg:grid-cols-4 gap-8">
            <div class="card-premium p-10 fade-in">
                <i class="fas fa-microchip text-amber-500 text-3xl mb-6"></i>
                <h3 class="text-xl font-bold mb-4">{{ __('Intelligent AI Chatbot') }}</h3>
                <p class="text-sm text-secondaryText leading-relaxed">
                    {{ __('AI kami belajar dari data bisnis Anda dan mampu menjawab pertanyaan kompleks calon pembeli secara manusiawi.') }}
                </p>
            </div>
            <div class="card-premium p-10 fade-in delay-100">
                <i class="fas fa-boxes-stacked text-amber-500 text-3xl mb-6"></i>
                <h3 class="text-xl font-bold mb-4">{{ __('Stock Inventory AI') }}</h3>
                <p class="text-sm text-secondaryText leading-relaxed">
                    {{ __('Integrasikan database stok Anda. AI bisa menjawab ketersediaan barang secara akurat dan realtime.') }}
                </p>
            </div>
            <div class="card-premium p-10 fade-in delay-200">
                <i class="fas fa-paper-plane text-amber-500 text-3xl mb-6"></i>
                <h3 class="text-xl font-bold mb-4">{{ __('Multi-Device Broadcast') }}</h3>
                <p class="text-sm text-secondaryText leading-relaxed">
                    {{ __('Kirim pesan massal dengan fitur personalisasi untuk meningkatkan conversion rate iklan Anda.') }}
                </p>
            </div>
            <div class="card-premium p-10 fade-in delay-300">
                <i class="fas fa-shield-halved text-amber-500 text-3xl mb-6"></i>
                <h3 class="text-xl font-bold mb-4">{{ __('Anti-Block System') }}</h3>
                <p class="text-sm text-secondaryText leading-relaxed">
                    {{ __('Teknologi Hybrid Mobile Agent yang meniru perilaku manusia, meminimalisir resiko banned secara signifikan.') }}
                </p>
            </div>
        </div>
    </div>
</section>

<section class="py-12">
    <div class="content-container text-center fade-in">
        <h2 class="text-4xl font-black mb-8">{{ __('Siap Melejitkan Penjualan Anda?') }}</h2>
        <a href="https://portal.aiwhat.in/register" class="contained-button h-16 px-16 text-lg font-bold btn-glow bg-amber-600 border-amber-500">{{ __('Mulai Sekarang') }}</a>
    </div>
</section>
@endsection
