@extends('layouts.solution')

@section('title', __('API Gateway & OTP'))

@section('content')
<section class="relative pt-24 pb-24 overflow-hidden section-glow-indigo">
    <div class="content-container relative z-10">
        <div class="grid md:grid-cols-2 gap-16 items-center">
            <div class="fade-in">
                <div class="inline-flex items-center gap-2 bg-purple-500/10 border border-purple-500/20 px-4 py-2 rounded-full mb-6">
                    <span class="text-[10px] font-bold tracking-widest uppercase text-purple-500">{{ __('High Speed Infrastructure') }}</span>
                </div>
                <h1 class="text-5xl md:text-7xl font-black mb-8 leading-tight">
                    {{ __('API Gateway') }} <br/>
                    <span class="text-primaryColor">{{ __('Zero Latency') }}</span>
                </h1>
                <p class="text-secondaryText text-xl leading-relaxed mb-10">
                    {{ __('Integrate your system with AiWhat\'s infrastructure. Send thousands of OTPs, transaction notifications, and system alerts in realtime through one stable API.') }}
                </p>
                <div class="flex flex-wrap gap-4">
                    <a href="https://aiwhat.in/docs" class="contained-button h-14 px-10 text-md btn-glow bg-purple-600 border-purple-500">{{ __('Read API Documentation') }}</a>
                </div>
            </div>
            <div class="relative fade-in">
                <div class="relative rounded-3xl overflow-hidden border border-white/10 shadow-2xl z-10">
                    <img src="{{ asset('images/previews/api-gateway-hero.webp') }}" alt="API Gateway" class="w-full grayscale-[0.2] hover:grayscale-0 transition-all duration-700">
                </div>
                <div class="absolute -top-10 -right-10 bg-purple-500 p-8 rounded-3xl shadow-2xl hidden lg:flex items-center justify-center z-20 transform hover:rotate-12 transition-transform duration-500">
                    <i class="fas fa-code text-5xl text-white"></i>
                </div>
                <div class="absolute -bottom-10 -left-10 bg-bgDark3 border border-white/10 p-6 rounded-3xl shadow-2xl hidden lg:block z-0 opacity-50">
                    <div class="flex gap-2">
                        <div class="w-3 h-3 rounded-full bg-red-500/50"></div>
                        <div class="w-3 h-3 rounded-full bg-amber-500/50"></div>
                        <div class="w-3 h-3 rounded-full bg-green-500/50"></div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<section class="py-24 bg-bgDark1/50">
    <div class="content-container">
        <div class="grid md:grid-cols-3 gap-8">
            <div class="card-premium p-10 fade-in text-center">
                <i class="fas fa-bolt text-purple-500 text-3xl mb-6"></i>
                <h3 class="font-bold mb-4">99.9% Uptime</h3>
                <p class="text-xs text-secondaryText">{{ __('Distributed cloud infrastructure to ensure your messages are delivered every time.') }}</p>
            </div>
            <div class="card-premium p-10 fade-in delay-100 text-center">
                <i class="fas fa-key text-purple-500 text-3xl mb-6"></i>
                <h3 class="font-bold mb-4">Secure OTP</h3>
                <p class="text-xs text-secondaryText">{{ __('Instant verification code delivery via WhatsApp with high-level encryption.') }}</p>
            </div>
            <div class="card-premium p-10 fade-in delay-200">
                <i class="fas fa-bullhorn text-pink-500 text-3xl mb-6"></i>
                <h3 class="text-xl font-bold mb-4">{{ __('Official Meta Broadcast') }}</h3>
                <p class="text-sm text-secondaryText leading-relaxed">
                    {{ __('Use WA Official API for large-scale blast campaigns without risk of blocking. Equipped with a verified badge for 100% customer trust.') }}
                </p>
            </div>
        </div>
    </div>
</section>
@endsection
