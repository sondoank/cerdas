@extends('layouts.master')

@section('content')
<!-- Hero Section: The Powerhouse Start -->
    <section class="relative pt-28 pb-16 overflow-hidden bg-white dark:bg-bgDark2 transition-colors duration-500">
        <!-- Dynamic Mesh Background -->
        <div class="hero-mesh"></div>

        <!-- Subtle Dot Pattern Overlay -->
        <div class="absolute inset-0 opacity-[0.03] dark:opacity-[0.05]"
            style="background-image: radial-gradient(#6366f1 1px, transparent 1px); background-size: 30px 30px;"></div>

        <div class="content-container relative z-10">
            <div class="fade-in text-center">
                <div
                    class="inline-flex items-center bg-primaryColor/10 border border-primaryColor/20 px-6 py-2 rounded-full mb-10">
                    <span
                        class="text-[11px] font-extrabold tracking-[0.2em] uppercase text-primaryColor">{{ __('SATU PLATFORM — 15+ MODUL AI — SELURUH BISNIS ANDA') }}</span>
                </div>
                <h1 class="text-5xl md:text-7xl lg:text-8xl font-black tracking-tighter mb-5 leading-[1.05] text-gradient-premium">
                    {!! __('OTOMASI TOTAL<br class="hidden md:block"> SATU PLATFORM') !!}
                </h1>
                <p
                    class="text-bgDark1/70 dark:text-secondaryText text-base md:text-xl lg:text-2xl max-w-3xl mx-auto mb-2 leading-relaxed font-semibold">
                    {!! __('Dari <b>CRM & WhatsApp</b> yang closing otomatis, <b>SEO & Sosmed</b> yang menjaring pelanggan gratis, hingga <b>Inventory, Kasir, Akuntansi, dan HRD</b> yang berjalan sendiri - semua di satu dashboard bertenaga AI') !!}
                </p>
                <div class="flex flex-col md:flex-row justify-center gap-4 md:gap-6 mt-8">
                    <a href="#solutions" class="contained-button h-14 md:h-16 px-8 md:px-12 text-sm md:text-lg w-full md:w-auto">
                        {{ __('Aktifkan Bisnis Anda') }}
                    </a>
                    <a href="https://wa.me/628112663637?text=Halo%20AiWhat%2C%20saya%20tertarik%20dengan%20aiwhat%20dan%20mau%20konsultasi" class="outlined-button h-14 md:h-16 px-8 md:px-12 text-sm md:text-lg w-full md:w-auto">
                        {{ __('Hubungi Konsultan AI') }}
                    </a>
                </div>
            </div>
        </div>
    </section>

    <!-- Comparison: The "Aha!" Moment -->
    <section id="comparison" class="pt-8 pb-16 md:pb-20 relative section-glow-amber">
        <div class="content-container">
            <div class="text-center mb-10 fade-in">
                <h2 class="text-3xl md:text-4xl lg:text-5xl font-black mb-4 md:mb-6">{{ __('Kenapa Mereka Pindah ke AiWhat?') }}</h2>
                <p class="text-secondaryText text-sm md:text-lg">
                    {{ __('Bandingkan operasional bisnis yang terpecah-pecah dengan ekosistem terpadu AiWhat.') }}
                </p>
            </div>

            <div class="grid md:grid-cols-2 gap-6 lg:gap-8 relative max-w-6xl mx-auto">
                <!-- VS Badge (Hidden on mobile) -->
                <div class="hidden md:flex absolute top-1/2 left-1/2 -translate-x-1/2 -translate-y-1/2 w-16 h-16 bg-white dark:bg-bgDark2 border-4 border-gray-50 dark:border-bgDark1 rounded-full items-center justify-center z-10 shadow-xl transition-all hover:scale-110">
                    <span class="text-base font-black text-gray-400 dark:text-white/40">VS</span>
                </div>

                <!-- Traditional Way -->
                <div class="card-premium p-6 md:p-10 border-red-500/10 bg-red-500/[0.02] fade-in">
                    <h3 class="text-lg md:text-xl lg:text-2xl font-bold text-red-400 mb-6 md:mb-8 flex items-center gap-3">
                        <i class="fas fa-face-frown"></i> {{ __('Cara Tradisional') }}
                    </h3>
                    <ul class="space-y-6">
                        <li class="flex gap-4 items-start text-secondaryText">
                            <i class="fas fa-times-circle text-red-500 mt-1"></i>
                            <div>
                                <p class="text-white font-bold mb-1">{{ __('10 Aplikasi Terpisah') }}</p>
                                <p class="text-sm text-justify">
                                    {{ __('Pakai WhatsApp sendiri, sosmed sendiri, Excel stok sendiri, keuangan sendiri. Data berantakan dan tidak nyambung') }}
                                </p>
                            </div>
                        </li>
                        <li class="flex gap-4 items-start text-secondaryText">
                            <i class="fas fa-times-circle text-red-500 mt-1"></i>
                            <div>
                                <p class="text-white font-bold mb-1">{{ __('Manual & Menguras Waktu') }}</p>
                                <p class="text-sm text-justify">
                                    {{ __('Admin balas chat satu-satu, input stok manual, rekap absensi akhir bulan. Bisnis sangat tergantung pada "orang"') }}
                                </p>
                            </div>
                        </li>
                        <li class="flex gap-4 items-start text-secondaryText">
                            <i class="fas fa-times-circle text-red-500 mt-1"></i>
                            <div>
                                <p class="text-white font-bold mb-1">{{ __('Biaya Langganan Menumpuk') }}</p>
                                <p class="text-sm text-justify">
                                    {{ __('Bayar CRM, tool sosmed, software kasir, dan sistem absensi secara terpisah. Total biaya bisa jutaan per bulan') }}
                                </p>
                            </div>
                        </li>
                        <li class="flex gap-4 items-start text-secondaryText">
                            <i class="fas fa-times-circle text-red-500 mt-1"></i>
                            <div>
                                <p class="text-white font-bold mb-1">{{ __('Data Tidak Terhubung') }}</p>
                                <p class="text-sm text-justify">
                                    {{ __('Stok di satu tempat, penjualan di tempat lain, keuangan di Excel. Keputusan bisnis seringkali hanya berdasarkan "feeling"') }}
                                </p>
                            </div>
                        </li>
                    </ul>
                </div>

                <!-- AiWhat Ecosystem -->
                <div class="card-premium p-6 md:p-10 border-primaryColor/30 bg-primaryColor/5 fade-in delay-200">
                    <h3 class="text-lg md:text-xl lg:text-2xl font-bold text-primaryColor mb-6 md:mb-8 flex items-center gap-3">
                        <i class="fas fa-face-smile-beam"></i> {{ __('Ekosistem AiWhat') }}
                    </h3>
                    <ul class="space-y-6">
                        <li class="flex gap-4 items-start text-secondaryText">
                            <i class="fas fa-check-circle text-primaryColor mt-1"></i>
                            <div>
                                <p class="text-white font-bold mb-1">{{ __('1 Platform, 15+ Modul') }}</p>
                                <p class="text-sm text-justify">
                                    {{ __('CRM, WA, Sosmed, SEO, Inventory, POS, Akuntansi, hingga HRD - semua terintegrasi penuh dalam satu Sistem') }}
                                </p>
                            </div>
                        </li>
                        <li class="flex gap-4 items-start text-secondaryText">
                            <i class="fas fa-check-circle text-primaryColor mt-1"></i>
                            <div>
                                <p class="text-white font-bold mb-1">{{ __('AI Bekerja 24/7') }}</p>
                                <p class="text-sm text-justify">
                                    {{ __('Dari membalas chat, membuat konten, memonitor stok, hingga mengurus review pelanggan - AiWhat mengeksekusi secara otomatis') }}
                                </p>
                            </div>
                        </li>
                        <li class="flex gap-4 items-start text-secondaryText">
                            <i class="fas fa-check-circle text-primaryColor mt-1"></i>
                            <div>
                                <p class="text-white font-bold mb-1">{{ __('Hemat Biaya & Waktu') }}</p>
                                <p class="text-sm text-justify">
                                    {{ __('Gantikan 10 biaya langganan aplikasi dengan 1 platform yang lebih terjangkau dan efisien') }}
                                </p>
                            </div>
                        </li>
                        <li class="flex gap-4 items-start text-secondaryText">
                            <i class="fas fa-check-circle text-primaryColor mt-1"></i>
                            <div>
                                <p class="text-white font-bold mb-1">{{ __('Data Real-time Terhubung') }}</p>
                                <p class="text-sm text-justify">
                                    {{ __('Penjualan masuk, stok berkurang, laporan keuangan ter-update - semua terjadi seketika tanpa input manual') }}
                                </p>
                            </div>
                        </li>
                    </ul>
                </div>
            </div>
        </div>
    </section>

    <!-- Dimensions: The 5-Pillar Bento (Revamped with Real Photos) -->
    <section id="solutions" class="py-16 md:py-24 bg-bgDark1/50 relative">
        <div class="absolute inset-0 opacity-[0.02]"
            style="background-image: linear-gradient(var(--primaryColor) 1px, transparent 1px), linear-gradient(90deg, var(--primaryColor) 1px, transparent 1px); background-size: 100px 100px;">
        </div>
        <div class="content-container relative z-10">
            <div class="text-center mb-12 md:mb-16 fade-in">
                <h2 class="text-3xl md:text-5xl lg:text-6xl font-black mb-4 md:mb-6 text-gradient-premium">{{ __('15+ Modul Satu Platform Tanpa Batas') }}</h2>
                <p class="text-gray-600 dark:text-gray-400 text-sm md:text-lg">
                    {{ __('Dari marketing hingga operasional, dari penjualan hingga manajemen SDM - semua ditenagai AI') }}
                </p>
            </div>

            <!-- Business Flow Storyboard -->
            <div class="mb-16 md:mb-20 fade-in">
                <div class="max-w-6xl mx-auto card-premium p-6 md:p-8 lg:p-12 border-primaryColor/30 relative overflow-hidden">
                    <div class="absolute top-0 right-0 w-64 h-64 bg-primaryColor/10 blur-[80px] rounded-full"></div>
                    <div class="absolute bottom-0 left-0 w-64 h-64 bg-blue-500/10 blur-[80px] rounded-full"></div>
                    
                    <h3 class="text-2xl md:text-4xl lg:text-5xl font-black mb-8 md:mb-12 text-center relative z-10 text-gradient-premium">{{ __('Satu Hari Bersama Ekosistem AiWhat') }}</h3>
                    
                    <div class="relative z-10 py-4">
                        <!-- Vertical Line -->
                        <div class="absolute left-[27px] md:left-[124px] top-0 bottom-0 w-0.5 bg-gradient-to-b from-transparent via-gray-300 dark:via-white/10 to-transparent"></div>

                        <div class="space-y-12">
                            <!-- Item 1 -->
                            <div class="flex flex-col md:flex-row gap-4 md:gap-12 items-start group relative">
                                <!-- Icon Node -->
                                <div class="absolute left-[28px] md:left-[125px] top-0 md:top-2 -translate-x-1/2 w-12 h-12 md:w-14 md:h-14 rounded-full bg-white dark:bg-bgDark2 border-2 border-primaryColor flex items-center justify-center text-primaryColor z-10 group-hover:scale-110 group-hover:bg-primaryColor group-hover:text-bgDark1 transition-all duration-300 shadow-[0_0_20px_rgba(163,230,53,0.3)]">
                                    <i class="fas fa-sun text-lg md:text-xl"></i>
                                </div>
                                
                                <div class="pl-[70px] md:pl-0 md:w-[100px] flex-shrink-0 text-primaryColor font-black text-xl md:text-2xl pt-2.5 md:pt-3 text-left md:text-right tracking-wide">
                                    {{ __('Pagi') }}
                                </div>
                                
                                <div class="ml-[70px] md:ml-0 bg-gray-50 dark:bg-white/5 p-5 md:p-6 rounded-2xl border border-gray-200 dark:border-white/10 flex-grow shadow-[0_4px_20px_rgba(0,0,0,0.2)] group-hover:bg-gray-100 dark:group-hover:bg-white/[0.07] group-hover:border-primaryColor/30 transition-all duration-300">
                                    <p class="text-gray-700 dark:text-white/90 text-sm md:text-base leading-relaxed">Karyawan hadir dan melakukan presensi via <span class="text-cyan-400 font-semibold px-1 bg-cyan-400/10 rounded">Absensi</span> Data langsung tercatat otomatis di sistem <span class="text-violet-400 font-semibold px-1 bg-violet-400/10 rounded">HRD</span> tanpa rekap manual</p>
                                </div>
                            </div>

                            <!-- Item 2 -->
                            <div class="flex flex-col md:flex-row gap-4 md:gap-12 items-start group relative">
                                <!-- Icon Node -->
                                <div class="absolute left-[28px] md:left-[125px] top-0 md:top-2 -translate-x-1/2 w-12 h-12 md:w-14 md:h-14 rounded-full bg-white dark:bg-bgDark2 border-2 border-blue-400 flex items-center justify-center text-blue-400 z-10 group-hover:scale-110 group-hover:bg-blue-400 group-hover:text-bgDark1 transition-all duration-300 shadow-[0_0_20px_rgba(96,165,250,0.3)]">
                                    <i class="fas fa-clock text-lg md:text-xl"></i>
                                </div>
                                
                                <div class="pl-[70px] md:pl-0 md:w-[100px] flex-shrink-0 text-blue-400 font-black text-xl md:text-2xl pt-2.5 md:pt-3 text-left md:text-right tracking-wide">
                                    {{ __('Siang') }}
                                </div>
                                
                                <div class="ml-[70px] md:ml-0 bg-gray-50 dark:bg-white/5 p-5 md:p-6 rounded-2xl border border-gray-200 dark:border-white/10 flex-grow shadow-[0_4px_20px_rgba(0,0,0,0.2)] group-hover:bg-gray-100 dark:group-hover:bg-white/[0.07] group-hover:border-blue-400/30 transition-all duration-300">
                                    <p class="text-gray-700 dark:text-white/90 text-sm md:text-base leading-relaxed">Pelanggan baru ditemukan oleh AI <span class="text-emerald-400 font-semibold px-1 bg-emerald-400/10 rounded">Data Prospek</span> dan masuk ke <span class="text-primaryColor font-semibold px-1 bg-primaryColor/10 rounded">CRM</span> Sementara itu, <span class="text-blue-400 font-semibold px-1 bg-blue-400/10 rounded">Social Automator</span> memposting konten promosi dan AI <span class="text-amber-400 font-semibold px-1 bg-amber-400/10 rounded">Local SEO</span> membalas ulasan Google pelanggan</p>
                                </div>
                            </div>

                            <!-- Item 3 -->
                            <div class="flex flex-col md:flex-row gap-4 md:gap-12 items-start group relative">
                                <!-- Icon Node -->
                                <div class="absolute left-[28px] md:left-[125px] top-0 md:top-2 -translate-x-1/2 w-12 h-12 md:w-14 md:h-14 rounded-full bg-white dark:bg-bgDark2 border-2 border-amber-500 flex items-center justify-center text-amber-500 z-10 group-hover:scale-110 group-hover:bg-amber-500 group-hover:text-bgDark1 transition-all duration-300 shadow-[0_0_20px_rgba(245,158,11,0.3)]">
                                    <i class="fas fa-cloud-sun text-lg md:text-xl"></i>
                                </div>
                                
                                <div class="pl-[70px] md:pl-0 md:w-[100px] flex-shrink-0 text-amber-500 font-black text-xl md:text-2xl pt-2.5 md:pt-3 text-left md:text-right tracking-wide">
                                    {{ __('Sore') }}
                                </div>
                                
                                <div class="ml-[70px] md:ml-0 bg-gray-50 dark:bg-white/5 p-5 md:p-6 rounded-2xl border border-gray-200 dark:border-white/10 flex-grow shadow-[0_4px_20px_rgba(0,0,0,0.2)] group-hover:bg-gray-100 dark:group-hover:bg-white/[0.07] group-hover:border-amber-500/30 transition-all duration-300">
                                    <p class="text-gray-700 dark:text-white/90 text-sm md:text-base leading-relaxed">Pesanan dari <span class="text-orange-400 font-semibold px-1 bg-orange-400/10 rounded">Toko Online</span> dan chat masuk membludak <span class="text-amber-500 font-semibold px-1 bg-amber-500/10 rounded">CS Automator</span> membalas dan melakukan closing secara otomatis Pesanan divalidasi dengan <span class="text-green-400 font-semibold px-1 bg-green-400/10 rounded">OTP Service</span> dan invoice terkirim via <span class="text-pink-400 font-semibold px-1 bg-pink-400/10 rounded">WhatsApp</span></p>
                                </div>
                            </div>

                            <!-- Item 4 -->
                            <div class="flex flex-col md:flex-row gap-4 md:gap-12 items-start group relative">
                                <!-- Icon Node -->
                                <div class="absolute left-[28px] md:left-[125px] top-0 md:top-2 -translate-x-1/2 w-12 h-12 md:w-14 md:h-14 rounded-full bg-white dark:bg-bgDark2 border-2 border-indigo-400 flex items-center justify-center text-indigo-400 z-10 group-hover:scale-110 group-hover:bg-indigo-400 group-hover:text-bgDark1 transition-all duration-300 shadow-[0_0_20px_rgba(129,140,248,0.3)]">
                                    <i class="fas fa-moon text-lg md:text-xl"></i>
                                </div>
                                
                                <div class="pl-[70px] md:pl-0 md:w-[100px] flex-shrink-0 text-indigo-400 font-black text-xl md:text-2xl pt-2.5 md:pt-3 text-left md:text-right tracking-wide">
                                    {{ __('Malam') }}
                                </div>
                                
                                <div class="ml-[70px] md:ml-0 bg-gray-50 dark:bg-white/5 p-5 md:p-6 rounded-2xl border border-gray-200 dark:border-white/10 flex-grow shadow-[0_4px_20px_rgba(0,0,0,0.2)] group-hover:bg-gray-100 dark:group-hover:bg-white/[0.07] group-hover:border-indigo-400/30 transition-all duration-300">
                                    <p class="text-gray-700 dark:text-white/90 text-sm md:text-base leading-relaxed">Barang terjual, stok di <span class="text-blue-500 font-semibold px-1 bg-blue-500/10 rounded">Inventory</span> berkurang otomatis Data tersinkronisasi dengan <span class="text-purple-400 font-semibold px-1 bg-purple-400/10 rounded">POS Kasir</span> Saat Anda istirahat, laporan <span class="text-emerald-500 font-semibold px-1 bg-emerald-500/10 rounded">Akuntansi</span> sudah ter-update dengan sendirinya</p>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-6 gap-6">
                <!-- Group: Akuisisi Pelanggan -->
                <div class="md:col-span-6 mt-4 mb-2 border-b border-white/10 pb-2 fade-in">
                    <h3 class="text-lg md:text-xl font-bold text-white flex items-center gap-3">
                        <i class="fas fa-bullhorn text-pink-500"></i> {{ __('Akuisisi & Kehadiran Online') }}
                    </h3>
                </div>

                <!-- 1. Landing Page Builder -->
                <div class="card-premium md:col-span-2 overflow-hidden group fade-in">
                    <div class="flex flex-col h-full">
                        <div class="p-5 md:p-5 md:p-6 lg:p-8 flex flex-col justify-start flex-grow">
                            <h3 class="text-lg md:text-xl lg:text-2xl font-black mb-3 md:mb-5 leading-tight flex items-start gap-4">
                                <div class="w-10 h-10 md:w-12 md:h-12 shrink-0 flex items-center justify-center rounded-2xl border border-gray-200 dark:border-white/10 bg-pink-500/10 text-pink-500">
                                    <i class="fas fa-wand-magic-sparkles text-lg md:text-xl"></i>
                                </div>
                                <span class="pt-1.5">{{ __('AiWhat Builder LandingPage') }}</span>
                            </h3>
                            <p class="text-secondaryText text-sm leading-relaxed mb-6 text-justify">
                                {!! __('Build your digital presence with <b>Pro Builder</b>. Equipped with premium templates for Sales Pages, Link Bios, to Product Catalogs integrated directly to WhatsApp.') !!}
                            </p>
                            <a href="{{ url('/landing-page-pro') }}"
                                class="text-xs font-bold text-pink-500 uppercase tracking-widest flex items-center gap-2 hover:gap-4 transition-all mt-auto pt-4">
                                {{ __('Explore Builder') }} <i class="fas fa-arrow-right"></i>
                            </a>
                        </div>
                        <div class="w-full relative h-[160px] md:h-[200px] mt-auto border-t border-white/10 bg-black/10 overflow-hidden">
                            <img loading="lazy" src="{{ asset('images/previews/builder-pro-hero.webp') }}" alt="Real Builder"
                                class="absolute inset-0 w-full h-full object-cover object-top grayscale-[0.3] group-hover:grayscale-0 group-hover:scale-105 transition-all duration-700">
                        </div>
                    </div>
                </div>

                <!-- 2. Social Automator -->
                <div class="card-premium md:col-span-2 overflow-hidden group fade-in delay-100">
                    <div class="flex flex-col h-full">
                        <div class="p-5 md:p-6 lg:p-8 flex flex-col justify-start flex-grow">
                            <h3 class="text-lg md:text-xl lg:text-2xl font-black mb-5 leading-tight flex items-start gap-4">
                                <div class="w-10 h-10 md:w-12 md:h-12 shrink-0 flex items-center justify-center rounded-2xl border border-gray-200 dark:border-white/10 bg-blue-500/10 text-blue-500">
                                    <i class="fas fa-robot text-lg md:text-xl"></i>
                                </div>
                                <span class="pt-1.5">{{ __('AiWhat Social Automator') }}</span>
                            </h3>
                            <p class="text-secondaryText text-sm leading-relaxed mb-6 text-justify">
                                {{ __('24/7 content automation. Equipped with AI Image Generator to create automated sales visuals and Bulk Generate for 1-month content stock.') }}
                            </p>
                            <a href="{{ url('/social-media-automation') }}"
                                class="text-xs font-bold text-blue-400 uppercase tracking-widest flex items-center gap-2 hover:gap-4 transition-all mt-auto pt-4">
                                {{ __('AI Autopilot') }} <i class="fas fa-arrow-right"></i>
                            </a>
                        </div>
                        <div class="w-full relative h-[160px] md:h-[200px] mt-auto border-t border-white/10 bg-black/10 overflow-hidden">
                            <img loading="lazy" src="{{ asset('images/previews/social-automator-hero.webp') }}" alt="Social Automator"
                                class="absolute inset-0 w-full h-full object-cover object-top grayscale-[0.3] group-hover:grayscale-0 group-hover:scale-105 transition-all duration-700">
                        </div>
                    </div>
                </div>

                <!-- 3. Local SEO -->
                <div class="card-premium md:col-span-2 overflow-hidden group fade-in delay-200">
                    <div class="flex flex-col h-full">
                        <div class="p-5 md:p-6 lg:p-8 flex flex-col justify-start flex-grow">
                            <h3 class="text-lg md:text-xl lg:text-2xl font-black mb-5 leading-tight flex items-start gap-4">
                                <div class="w-10 h-10 md:w-12 md:h-12 shrink-0 flex items-center justify-center rounded-2xl border border-gray-200 dark:border-white/10 bg-amber-500/10 text-amber-500">
                                    <i class="fas fa-map-location-dot text-lg md:text-xl"></i>
                                </div>
                                <span class="pt-1.5">{{ __('AiWhat Local SEO') }}</span>
                            </h3>
                            <p class="text-secondaryText text-sm leading-relaxed mb-6 text-justify">
                                {{ __('Master Google Maps on autopilot. Our AI will reply to customer reviews and ensure your business is always at the top.') }}
                            </p>
                            <a href="{{ url('/local-seo-booster') }}"
                                class="text-amber-400 font-bold flex items-center gap-2 hover:gap-4 transition-all">
                                {{ __('Dominate Maps') }} <i class="fas fa-arrow-right"></i>
                            </a>
                        </div>
                        <div class="w-full relative h-[160px] md:h-[200px] mt-auto border-t border-white/10 bg-black/10 overflow-hidden">
                            <img loading="lazy" src="{{ asset('images/previews/local-seo-hero.webp') }}" alt="Local SEO"
                                class="absolute inset-0 w-full h-full object-cover opacity-60 group-hover:opacity-100 transition-all duration-700">
                        </div>
                    </div>
                </div>

                <!-- 4. CRM & WhatsApp -->
                <div class="md:col-span-6 mt-12 mb-2 border-b border-white/10 pb-2 fade-in">
                    <h3 class="text-lg md:text-xl font-bold text-white flex items-center gap-3">
                        <i class="fas fa-comments text-primaryColor"></i> {{ __('Penjualan & Layanan Pelanggan') }}
                    </h3>
                </div>
                <div class="card-premium md:col-span-2 overflow-hidden group fade-in delay-300 border-primaryColor/30">
                    <div class="flex flex-col h-full">
                        <div class="w-full relative h-[160px] md:h-[200px] mt-auto border-t border-white/10 bg-black/10 overflow-hidden">
                            <img loading="lazy" src="{{ asset('images/previews/mobile-agent-real.webp') }}" alt="Mobile Agent"
                                class="absolute inset-0 w-full h-full object-cover grayscale-[0.5] group-hover:grayscale-0 transition-all duration-700">
                        </div>
                        <div class="p-5 md:p-6 lg:p-8 flex flex-col justify-start flex-grow">
                            <h3 class="text-lg md:text-xl lg:text-2xl font-black mb-5 leading-tight flex items-start gap-4">
                                <div class="w-10 h-10 md:w-12 md:h-12 shrink-0 flex items-center justify-center rounded-2xl border border-gray-200 dark:border-white/10 bg-primaryColor/20 text-primaryColor">
                                    <i class="fab fa-whatsapp text-lg md:text-xl"></i>
                                </div>
                                <span class="pt-1.5">{{ __('AiWhat CRM') }}</span>
                            </h3>
                            <p class="text-secondaryText text-sm leading-relaxed mb-6 text-justify">
                                {{ __('Integrated customer management with direct messaging from your phone. Safer, personal, and trusted.') }}
                            </p>
                            <a href="{{ url('/aiwhat-crm') }}"
                                class="text-xs font-bold text-primaryColor uppercase tracking-widest flex items-center gap-2 hover:gap-4 transition-all mt-auto pt-4">
                                {{ __('Explore CRM') }} <i class="fas fa-arrow-right"></i>
                            </a>
                        </div>
                    </div>
                </div>

                <!-- 5. CS Automator -->
                <div class="card-premium md:col-span-2 overflow-hidden group fade-in delay-400 border-amber-500/30">
                    <div class="flex flex-col h-full">
                        <div class="p-5 md:p-6 lg:p-8 flex flex-col justify-start flex-grow">
                            <h3 class="text-lg md:text-xl lg:text-2xl font-black mb-5 leading-tight flex items-start gap-4">
                                <div class="w-10 h-10 md:w-12 md:h-12 shrink-0 flex items-center justify-center rounded-2xl border border-gray-200 dark:border-white/10 bg-amber-500/20 text-amber-500">
                                    <i class="fas fa-brain text-lg md:text-xl"></i>
                                </div>
                                <span class="pt-1.5">{{ __('AiWhat CS Automator') }}</span>
                            </h3>
                            <p class="text-secondaryText text-sm leading-relaxed mb-6 text-justify">
                                {{ __('AI brain that understands your stock data in realtime and closes sales like a professional CS 24/7.') }}
                            </p>
                            <a href="{{ url('/ai-cs-automator') }}"
                                class="text-amber-400 font-bold flex items-center gap-2 hover:gap-4 transition-all">
                                {{ __('Deep Dive AI') }} <i class="fas fa-arrow-right"></i>
                            </a>
                        </div>
                        <div class="w-full relative h-[160px] md:h-[200px] mt-auto border-t border-white/10 bg-black/10 overflow-hidden">
                            <img loading="lazy" src="{{ asset('images/previews/ai-cs-automator-hero.webp') }}" alt="AI Brain"
                                class="absolute inset-0 w-full h-full object-cover grayscale-[0.5] group-hover:grayscale-0 transition-all duration-700">
                        </div>
                    </div>
                </div>

                <!-- 6. API Gateway -->
                <div class="card-premium md:col-span-2 overflow-hidden group fade-in delay-500 border-purple-500/30">
                    <div class="flex flex-col h-full">
                        <div class="p-5 md:p-6 lg:p-8 flex flex-col justify-start flex-grow">
                            <h3 class="text-lg md:text-xl lg:text-2xl font-black mb-5 leading-tight flex items-start gap-4">
                                <div class="w-10 h-10 md:w-12 md:h-12 shrink-0 flex items-center justify-center rounded-2xl border border-gray-200 dark:border-white/10 bg-purple-500/20 text-purple-500">
                                    <i class="fas fa-code text-lg md:text-xl"></i>
                                </div>
                                <span class="pt-1.5">{{ __('AiWhat API WA Gateway') }}</span>
                            </h3>
                            <p class="text-secondaryText text-sm leading-relaxed mb-6 text-justify">
                                {{ __('Large-scale transactional notification and OTP delivery infrastructure that is secure, fast, and trusted.') }}
                            </p>
                            <a href="{{ url('/otp-service') }}"
                                class="text-xs font-bold text-purple-500 uppercase tracking-widest flex items-center gap-2 hover:gap-4 transition-all mt-auto pt-4">
                                {{ __('Explore API') }} <i class="fas fa-arrow-right"></i>
                            </a>
                        </div>
                        <div class="w-full relative h-[160px] md:h-[200px] mt-auto border-t border-white/10 bg-black/10 overflow-hidden">
                            <img loading="lazy" src="{{ asset('images/previews/api-gateway-hero.webp') }}" alt="API Gateway"
                                class="absolute inset-0 w-full h-full object-cover grayscale-[0.5] group-hover:grayscale-0 transition-all duration-700">
                        </div>
                    </div>
                </div>

                <!-- 7. Marketplace Sync -->
                <div class="card-premium md:col-span-2 overflow-hidden group fade-in delay-600 border-green-500/30">
                    <div class="flex flex-col h-full">
                        <div class="p-5 md:p-6 lg:p-8 flex flex-col justify-start flex-grow">
                            <h3 class="text-lg md:text-xl lg:text-2xl font-black mb-5 leading-tight flex items-start gap-4">
                                <div class="w-10 h-10 md:w-12 md:h-12 shrink-0 flex items-center justify-center rounded-2xl border border-gray-200 dark:border-white/10 bg-green-500/20 text-green-500">
                                    <i class="fas fa-store text-lg md:text-xl"></i>
                                </div>
                                <span class="pt-1.5">{{ __('AiWhat Marketplace Sync') }}</span>
                            </h3>
                            <p class="text-secondaryText text-sm leading-relaxed mb-6 text-justify">
                                {{ __('Automated sync of stock and orders from Tokopedia, OLX, to Kaskus directly to your WhatsApp.') }}
                            </p>
                            <a href="{{ url('/aiwhat-marketplace-sync') }}"
                                class="text-xs font-bold text-green-500 uppercase tracking-widest flex items-center gap-2 hover:gap-4 transition-all mt-auto pt-4">
                                {{ __('Explore Sync') }} <i class="fas fa-arrow-right"></i>
                            </a>
                        </div>
                        <div class="w-full relative h-[160px] md:h-[200px] mt-auto border-t border-white/10 bg-black/10 overflow-hidden">
                            <img loading="lazy" src="{{ asset('images/previews/marketplace-sync-bento.webp') }}" alt="Marketplace Sync"
                                class="absolute inset-0 w-full h-full object-cover grayscale-[0.5] group-hover:grayscale-0 transition-all duration-700">
                        </div>
                    </div>
                </div>

                <!-- Toko Pintar -->
                <div class="card-premium md:col-span-2 overflow-hidden group fade-in delay-700 border-orange-500/30">
                    <div class="flex flex-col h-full">
                        <div class="p-5 md:p-6 lg:p-8 flex flex-col justify-start flex-grow">
                            <h3 class="text-lg md:text-xl lg:text-2xl font-black mb-5 leading-tight flex items-start gap-4">
                                <div class="w-10 h-10 md:w-12 md:h-12 shrink-0 flex items-center justify-center rounded-2xl border border-gray-200 dark:border-white/10 bg-orange-500/20 text-orange-500">
                                    <i class="fas fa-shopping-bag text-lg md:text-xl"></i>
                                </div>
                                <span class="pt-1.5">{{ __('AiWhat Toko Pintar') }}</span>
                            </h3>
                            <p class="text-secondaryText text-sm leading-relaxed mb-6 text-justify">
                                {{ __('Buat toko online Anda sendiri yang terhubung langsung dengan WhatsApp, pembayaran otomatis, dan perhitungan ongkir real-time.') }}
                            </p>
                            <a href="{{ url('/aiwhat-toko-pintar') }}"
                                class="text-xs font-bold text-orange-500 uppercase tracking-widest flex items-center gap-2 hover:gap-4 transition-all mt-auto pt-4">
                                {{ __('Explore Toko Pintar') }} <i class="fas fa-arrow-right"></i>
                            </a>
                        </div>
                        <div class="w-full relative h-[160px] md:h-[200px] mt-auto border-t border-white/10 bg-black/10 overflow-hidden">
                            <img loading="lazy" src="{{ asset('images/previews/toko-pintar-hero.webp') }}" alt="Toko Pintar"
                                class="absolute inset-0 w-full h-full object-cover grayscale-[0.5] group-hover:grayscale-0 transition-all duration-700">
                        </div>
                    </div>
                </div>

                <!-- 8. Browser Extension -->
                <div class="md:col-span-6 mt-12 mb-2 border-b border-white/10 pb-2 fade-in">
                    <h3 class="text-lg md:text-xl font-bold text-white flex items-center gap-3">
                        <i class="fas fa-globe text-blue-400"></i> {{ __('Ekspansi & Pengumpulan Data') }}
                    </h3>
                </div>
                <div class="card-premium md:col-span-2 overflow-hidden group fade-in delay-700 border-blue-400/30">
                    <div class="flex flex-col h-full">
                        <div class="p-5 md:p-6 lg:p-8 flex flex-col justify-start flex-grow">
                            <h3 class="text-lg md:text-xl lg:text-2xl font-black mb-5 leading-tight flex items-start gap-4">
                                <div class="w-10 h-10 md:w-12 md:h-12 shrink-0 flex items-center justify-center rounded-2xl border border-gray-200 dark:border-white/10 bg-blue-400/20 text-blue-400">
                                    <i class="fas fa-puzzle-piece text-lg md:text-xl"></i>
                                </div>
                                <span class="pt-1.5">{{ __('AiWhat Extension') }}</span>
                            </h3>
                            <p class="text-secondaryText text-sm leading-relaxed mb-6 text-justify">
                                {{ __('Automate posting, data scraping, and database management directly from your browser with one click.') }}
                            </p>
                            <a href="{{ url('/aiwhat-extension') }}"
                                class="text-xs font-bold text-blue-400 uppercase tracking-widest flex items-center gap-2 hover:gap-4 transition-all mt-auto pt-4">
                                {{ __('Explore Extension') }} <i class="fas fa-arrow-right"></i>
                            </a>
                        </div>
                        <div class="w-full relative h-[160px] md:h-[200px] mt-auto border-t border-white/10 bg-black/10 overflow-hidden">
                            <img loading="lazy" src="{{ asset('images/previews/browser-extension-bento.webp') }}" alt="Extension"
                                class="absolute inset-0 w-full h-full object-cover grayscale-[0.5] group-hover:grayscale-0 transition-all duration-700">
                        </div>
                    </div>
                </div>

                <!-- 9. Data Prospect -->
                <div class="card-premium md:col-span-2 overflow-hidden group fade-in delay-100 border-emerald-500/30">
                    <div class="flex flex-col h-full">
                        <div class="p-5 md:p-6 lg:p-8 flex flex-col justify-start flex-grow">
                            <h3 class="text-lg md:text-xl lg:text-2xl font-black mb-5 leading-tight flex items-start gap-4">
                                <div class="w-10 h-10 md:w-12 md:h-12 shrink-0 flex items-center justify-center rounded-2xl border border-gray-200 dark:border-white/10 bg-emerald-500/20 text-emerald-500">
                                    <i class="fas fa-compass text-lg md:text-xl"></i>
                                </div>
                                <span class="pt-1.5">{{ __('AiWhat Data Prospect') }}</span>
                            </h3>
                            <p class="text-secondaryText text-sm leading-relaxed mb-6 text-justify">
                                {{ __('Cari prospek secara otomatis, kumpulkan lead B2B & B2C berkualitas dengan cerdas dari seluruh internet.') }}
                            </p>
                            <a href="{{ url('/aiwhat-data-prospek') }}"
                                class="text-xs font-bold text-emerald-500 uppercase tracking-widest flex items-center gap-2 hover:gap-4 transition-all mt-auto pt-4">
                                {{ __('Explore Prospect') }} <i class="fas fa-arrow-right"></i>
                            </a>
                        </div>
                        <div class="w-full relative h-[160px] md:h-[200px] mt-auto border-t border-white/10 bg-black/10 overflow-hidden">
                            <img loading="lazy" src="{{ asset('images/previews/data-prospek-hero.webp') }}" alt="Data Prospect"
                                class="absolute inset-0 w-full h-full object-cover grayscale-[0.5] group-hover:grayscale-0 transition-all duration-700">
                        </div>
                    </div>
                </div>

                <!-- 10. Inventory -->
                <div class="md:col-span-6 mt-12 mb-2 border-b border-white/10 pb-2 fade-in">
                    <h3 class="text-lg md:text-xl font-bold text-white flex items-center gap-3">
                        <i class="fas fa-boxes text-blue-500"></i> {{ __('Operasional & Keuangan') }}
                    </h3>
                </div>
                <div class="card-premium md:col-span-2 overflow-hidden group fade-in delay-200 border-blue-500/30">
                    <div class="flex flex-col h-full">
                        <div class="p-5 md:p-6 lg:p-8 flex flex-col justify-start flex-grow">
                            <h3 class="text-lg md:text-xl lg:text-2xl font-black mb-5 leading-tight flex items-start gap-4">
                                <div class="w-10 h-10 md:w-12 md:h-12 shrink-0 flex items-center justify-center rounded-2xl border border-gray-200 dark:border-white/10 bg-blue-500/20 text-blue-500">
                                    <i class="fas fa-box text-lg md:text-xl"></i>
                                </div>
                                <span class="pt-1.5">{{ __('AiWhat Inventory') }}</span>
                            </h3>
                            <p class="text-secondaryText text-sm leading-relaxed mb-6 text-justify">
                                {{ __('Manajemen stok pintar dan multi-gudang. Integrasi langsung dengan berbagai channel penjualan Anda.') }}
                            </p>
                            <a href="{{ url('/aiwhat-inventory') }}"
                                class="text-xs font-bold text-blue-500 uppercase tracking-widest flex items-center gap-2 hover:gap-4 transition-all mt-auto pt-4">
                                {{ __('Explore Inventory') }} <i class="fas fa-arrow-right"></i>
                            </a>
                        </div>
                        <div class="w-full relative h-[160px] md:h-[200px] mt-auto border-t border-white/10 bg-black/10 overflow-hidden">
                            <img loading="lazy" src="{{ asset('images/previews/inventory-hero.webp') }}" alt="Inventory"
                                class="absolute inset-0 w-full h-full object-cover grayscale-[0.5] group-hover:grayscale-0 transition-all duration-700">
                        </div>
                    </div>
                </div>

                <!-- 11. POS Cashier -->
                <div class="card-premium md:col-span-2 overflow-hidden group fade-in delay-300 border-purple-500/30">
                    <div class="flex flex-col h-full">
                        <div class="p-5 md:p-6 lg:p-8 flex flex-col justify-start flex-grow">
                            <h3 class="text-lg md:text-xl lg:text-2xl font-black mb-5 leading-tight flex items-start gap-4">
                                <div class="w-10 h-10 md:w-12 md:h-12 shrink-0 flex items-center justify-center rounded-2xl border border-gray-200 dark:border-white/10 bg-purple-500/20 text-purple-500">
                                    <i class="fas fa-cash-register text-lg md:text-xl"></i>
                                </div>
                                <span class="pt-1.5">{{ __('AiWhat POS Cashier') }}</span>
                            </h3>
                            <p class="text-secondaryText text-sm leading-relaxed mb-6 text-justify">
                                {{ __('Sistem kasir cloud cerdas. Mempercepat transaksi offline Anda sambil tetap terhubung dengan data online.') }}
                            </p>
                            <a href="{{ url('/aiwhat-pos') }}"
                                class="text-xs font-bold text-purple-500 uppercase tracking-widest flex items-center gap-2 hover:gap-4 transition-all mt-auto pt-4">
                                {{ __('Explore POS') }} <i class="fas fa-arrow-right"></i>
                            </a>
                        </div>
                        <div class="w-full relative h-[160px] md:h-[200px] mt-auto border-t border-white/10 bg-black/10 overflow-hidden">
                            <img loading="lazy" src="{{ asset('images/previews/pos-hero.webp') }}" alt="POS Cashier"
                                class="absolute inset-0 w-full h-full object-cover grayscale-[0.5] group-hover:grayscale-0 transition-all duration-700">
                        </div>
                    </div>
                </div>

                <!-- 12. Accounting -->
                <div class="card-premium md:col-span-2 overflow-hidden group fade-in delay-400 border-emerald-600/30">
                    <div class="flex flex-col h-full">
                        <div class="p-5 md:p-6 lg:p-8 flex flex-col justify-start flex-grow">
                            <h3 class="text-lg md:text-xl lg:text-2xl font-black mb-5 leading-tight flex items-start gap-4">
                                <div class="w-10 h-10 md:w-12 md:h-12 shrink-0 flex items-center justify-center rounded-2xl border border-gray-200 dark:border-white/10 bg-emerald-600/20 text-emerald-600">
                                    <i class="fas fa-file-invoice-dollar text-lg md:text-xl"></i>
                                </div>
                                <span class="pt-1.5">{{ __('AiWhat Accounting') }}</span>
                            </h3>
                            <p class="text-secondaryText text-sm leading-relaxed mb-6 text-justify">
                                {{ __('Laporan keuangan, neraca, dan arus kas berjalan otomatis. Pantau kesehatan bisnis Anda kapan saja.') }}
                            </p>
                            <a href="{{ url('/aiwhat-akuntansi') }}"
                                class="text-xs font-bold text-emerald-600 uppercase tracking-widest flex items-center gap-2 hover:gap-4 transition-all mt-auto pt-4">
                                {{ __('Explore Accounting') }} <i class="fas fa-arrow-right"></i>
                            </a>
                        </div>
                        <div class="w-full relative h-[160px] md:h-[200px] mt-auto border-t border-white/10 bg-black/10 overflow-hidden">
                            <img loading="lazy" src="{{ asset('images/previews/accounting-hero.webp') }}" alt="Accounting"
                                class="absolute inset-0 w-full h-full object-cover grayscale-[0.5] group-hover:grayscale-0 transition-all duration-700">
                        </div>
                    </div>
                </div>

                <!-- 13. Attendance -->
                <div class="md:col-span-6 mt-12 mb-2 border-b border-white/10 pb-2 fade-in">
                    <h3 class="text-lg md:text-xl font-bold text-white flex items-center gap-3">
                        <i class="fas fa-users text-cyan-500"></i> {{ __('Manajemen SDM') }}
                    </h3>
                </div>
                <div class="card-premium md:col-span-2 overflow-hidden group fade-in delay-500 border-cyan-500/30">
                    <div class="flex flex-col h-full">
                        <div class="p-5 md:p-6 lg:p-8 flex flex-col justify-start flex-grow">
                            <h3 class="text-lg md:text-xl lg:text-2xl font-black mb-5 leading-tight flex items-start gap-4">
                                <div class="w-10 h-10 md:w-12 md:h-12 shrink-0 flex items-center justify-center rounded-2xl border border-gray-200 dark:border-white/10 bg-cyan-500/20 text-cyan-500">
                                    <i class="fas fa-fingerprint text-lg md:text-xl"></i>
                                </div>
                                <span class="pt-1.5">{{ __('AiWhat Attendance') }}</span>
                            </h3>
                            <p class="text-secondaryText text-sm leading-relaxed mb-6 text-justify">
                                {{ __('Sistem absensi modern dengan pengenalan lokasi dan integrasi perangkat untuk mengelola jam kerja tim.') }}
                            </p>
                            <a href="{{ url('/aiwhat-absensi') }}"
                                class="text-xs font-bold text-cyan-500 uppercase tracking-widest flex items-center gap-2 hover:gap-4 transition-all mt-auto pt-4">
                                {{ __('Explore Attendance') }} <i class="fas fa-arrow-right"></i>
                            </a>
                        </div>
                        <div class="w-full relative h-[160px] md:h-[200px] mt-auto border-t border-white/10 bg-black/10 overflow-hidden">
                            <img loading="lazy" src="{{ asset('images/previews/attendance-hero.webp') }}" alt="Attendance"
                                class="absolute inset-0 w-full h-full object-cover grayscale-[0.5] group-hover:grayscale-0 transition-all duration-700">
                        </div>
                    </div>
                </div>

                <!-- 14. HRD -->
                <div class="card-premium md:col-span-2 overflow-hidden group fade-in delay-600 border-violet-500/30">
                    <div class="flex flex-col h-full">
                        <div class="p-5 md:p-6 lg:p-8 flex flex-col justify-start flex-grow">
                            <h3 class="text-lg md:text-xl lg:text-2xl font-black mb-5 leading-tight flex items-start gap-4">
                                <div class="w-10 h-10 md:w-12 md:h-12 shrink-0 flex items-center justify-center rounded-2xl border border-gray-200 dark:border-white/10 bg-violet-500/20 text-violet-500">
                                    <i class="fas fa-user-tie text-lg md:text-xl"></i>
                                </div>
                                <span class="pt-1.5">{{ __('AiWhat HRD') }}</span>
                            </h3>
                            <p class="text-secondaryText text-sm leading-relaxed mb-6 text-justify">
                                {{ __('Kelola database karyawan, payroll, cuti, dan performa tim Anda dalam satu dashboard terintegrasi.') }}
                            </p>
                            <a href="{{ url('/aiwhat-hrd') }}"
                                class="text-xs font-bold text-violet-500 uppercase tracking-widest flex items-center gap-2 hover:gap-4 transition-all mt-auto pt-4">
                                {{ __('Explore HRD') }} <i class="fas fa-arrow-right"></i>
                            </a>
                        </div>
                        <div class="w-full relative h-[160px] md:h-[200px] mt-auto border-t border-white/10 bg-black/10 overflow-hidden">
                            <img loading="lazy" src="{{ asset('images/previews/hrd-hero.webp') }}" alt="HRD"
                                class="absolute inset-0 w-full h-full object-cover grayscale-[0.5] group-hover:grayscale-0 transition-all duration-700">
                        </div>
                    </div>
                </div>

            </div>
        </div>
    </section>



    <!-- Transformation Steps: The Roadmap to Success -->
    <section id="how-it-works" class="py-24 relative overflow-hidden section-glow-amber">
        <div class="content-container relative z-10 text-center">
            <div class="fade-in mb-16">
                <h2 class="text-4xl md:text-6xl font-black mb-6">
                    {!! __('3 Langkah Menuju <span class="text-primaryColor">Bisnis Auto-Pilot</span>') !!}
                </h2>
                <p class="text-secondaryText text-xl max-w-2xl mx-auto">
                    {{ __('Transformasi bisnis Anda dari manual menjadi otomatis penuh dalam waktu singkat.') }}
                </p>
            </div>

            <div class="grid md:grid-cols-3 gap-12 relative">
                <!-- Connector Line (Desktop Only) -->
                <div class="hidden md:block absolute top-1/2 left-0 w-full h-0.5 bg-gradient-to-r from-transparent via-gray-300 dark:via-white/10 to-transparent -translate-y-1/2 z-0"></div>

                <!-- Step 1 -->
                <div class="relative z-10 fade-in">
                    <div class="w-20 h-20 bg-primaryColor/10 rounded-3xl border border-primaryColor/20 flex items-center justify-center mx-auto mb-8 shadow-[0_0_30px_rgba(251,191,36,0.1)] group hover:scale-110 transition-transform duration-500">
                        <span class="text-3xl font-black text-primaryColor">1</span>
                    </div>
                    <h3 class="text-2xl font-bold mb-4 text-white">{{ __('PILIH & AKTIFKAN') }}</h3>
                    <p class="text-secondaryText text-sm leading-relaxed px-4">
                        {{ __('Pilih modul yang Anda butuhkan. Mulai dari CRM, Automasi Sosmed, atau langsung aktifkan seluruh ekosistem. Anda yang menentukan.') }}
                    </p>
                </div>

                <!-- Step 2 -->
                <div class="relative z-10 fade-in delay-200">
                    <div class="w-20 h-20 bg-blue-500/10 rounded-3xl border border-blue-500/20 flex items-center justify-center mx-auto mb-8 shadow-[0_0_30px_rgba(59,130,246,0.1)] group hover:scale-110 transition-transform duration-500">
                        <span class="text-3xl font-black text-blue-500">2</span>
                    </div>
                    <h3 class="text-2xl font-bold mb-4 text-white">{{ __('AI MULAI BEKERJA') }}</h3>
                    <p class="text-secondaryText text-sm leading-relaxed px-4">
                        {{ __('Dari membalas chat pelanggan, mengelola stok, hingga merekap absensi dan keuangan — AI Agent Anda aktif mengeksekusi dalam hitungan menit.') }}
                    </p>
                </div>

                <!-- Step 3 -->
                <div class="relative z-10 fade-in delay-400">
                    <div class="w-20 h-20 bg-green-500/10 rounded-3xl border border-green-500/20 flex items-center justify-center mx-auto mb-8 shadow-[0_0_30px_rgba(34,197,94,0.1)] group hover:scale-110 transition-transform duration-500">
                        <span class="text-3xl font-black text-green-500">3</span>
                    </div>
                    <h3 class="text-2xl font-bold mb-4 text-white">{{ __('TUMBUH TANPA BATAS') }}</h3>
                    <p class="text-secondaryText text-sm leading-relaxed px-4">
                        {{ __('Tambah modul kapan saja seiring berkembangnya bisnis Anda. Dari UMKM skala kecil hingga Enterprise, platformnya tetap sama.') }}
                    </p>
                </div>
            </div>

            <div class="mt-20 fade-in">
                <a href="https://wa.me/628112663637" target="_blank" class="contained-button h-18 px-12 text-lg btn-glow">
                    {{ __('Mulai Transformasi Sekarang') }} <i class="fas fa-bolt ml-3"></i>
                </a>
            </div>
        </div>
    </section>

    @endsection
