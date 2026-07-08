@extends('layouts.solution')

@section('title', __('Paket Harga'))

@section('content')
<section class="relative pt-24 pb-24 overflow-hidden section-glow-indigo">
    <div class="content-container relative z-10 text-center">
        <div class="fade-in">
            <h1 class="text-5xl md:text-7xl font-black mb-8">{{ __('Investasi Untuk') }} <span class="text-primaryColor">{{ __('Pertumbuhan') }}</span></h1>
            <p class="text-secondaryText text-xl max-w-2xl mx-auto mb-16">
                {{ __('Pilih paket yang paling sesuai dengan skala bisnis Anda. Mulai dari UMKM hingga perusahaan besar, AiWhat punya solusi yang tepat.') }}
            </p>
        </div>

        <div class="grid md:grid-cols-3 gap-8 text-left max-w-6xl mx-auto">
            <!-- Basic -->
            <div class="card-premium p-10 flex flex-col fade-in">
                <h3 class="text-xl font-bold mb-2">Starter</h3>
                <div class="flex items-baseline gap-1 mb-8">
                    <span class="text-4xl font-black">Rp 299k</span>
                    <span class="text-secondaryText text-sm">/ {{ __('bulan') }}</span>
                </div>
                <ul class="space-y-4 mb-10 flex-grow">
                    <li class="flex items-center gap-3 text-sm"><i class="fas fa-check text-primaryColor"></i> 1 Mobile Agent</li>
                    <li class="flex items-center gap-3 text-sm"><i class="fas fa-check text-primaryColor"></i> AI Basic Brain</li>
                    <li class="flex items-center gap-3 text-sm"><i class="fas fa-check text-primaryColor"></i> Landing Page Builder</li>
                    <li class="flex items-center gap-3 text-sm text-secondaryText/50"><i class="fas fa-times"></i> API Gateway</li>
                </ul>
                <a href="{{ route('register') }}" class="outlined-button w-full py-4 text-center font-bold">{{ __('Pilih Paket') }}</a>
            </div>

            <!-- Business (Featured) -->
            <div class="card-premium p-10 flex flex-col fade-in delay-100 border-primaryColor shadow-[0_0_50px_rgba(99,102,241,0.2)] transform scale-105 relative">
                <div class="absolute -top-4 left-1/2 -translate-x-1/2 bg-primaryColor text-white text-[10px] font-black uppercase px-4 py-1 rounded-full tracking-widest">{{ __('Paling Populer') }}</div>
                <h3 class="text-xl font-bold mb-2">Business</h3>
                <div class="flex items-baseline gap-1 mb-8">
                    <span class="text-4xl font-black">Rp 749k</span>
                    <span class="text-secondaryText text-sm">/ {{ __('bulan') }}</span>
                </div>
                <ul class="space-y-4 mb-10 flex-grow">
                    <li class="flex items-center gap-3 text-sm font-bold"><i class="fas fa-check text-primaryColor"></i> 3 Mobile Agents</li>
                    <li class="flex items-center gap-3 text-sm"><i class="fas fa-check text-primaryColor"></i> AI Advanced Brain</li>
                    <li class="flex items-center gap-3 text-sm"><i class="fas fa-check text-primaryColor"></i> Social Media Automation</li>
                    <li class="flex items-center gap-3 text-sm"><i class="fas fa-check text-primaryColor"></i> Local SEO Booster</li>
                </ul>
                <a href="{{ route('register') }}" class="contained-button w-full py-4 text-center font-bold btn-glow">{{ __('Mulai Sekarang') }}</a>
            </div>

            <!-- Agency -->
            <div class="card-premium p-10 flex flex-col fade-in delay-200">
                <h3 class="text-xl font-bold mb-2">Enterprise</h3>
                <div class="flex items-baseline gap-1 mb-8">
                    <span class="text-xl font-black">Custom Pricing</span>
                </div>
                <ul class="space-y-4 mb-10 flex-grow">
                    <li class="flex items-center gap-3 text-sm"><i class="fas fa-check text-primaryColor"></i> Unlimited Agents</li>
                    <li class="flex items-center gap-3 text-sm"><i class="fas fa-check text-primaryColor"></i> Dedicated Infrastructure</li>
                    <li class="flex items-center gap-3 text-sm"><i class="fas fa-check text-primaryColor"></i> White-Label Support</li>
                    <li class="flex items-center gap-3 text-sm"><i class="fas fa-check text-primaryColor"></i> Priority 24/7 Support</li>
                </ul>
                <a href="https://wa.me/628112663637" class="outlined-button w-full py-4 text-center font-bold">{{ __('Hubungi Kami') }}</a>
            </div>
        </div>
    </div>
</section>
@endsection
