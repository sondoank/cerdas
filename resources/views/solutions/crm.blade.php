@extends('layouts.solution')

@section('title', __('AiWhat CRM - Sistem Operasi Sales & Database Pelanggan'))
@section('meta_description', __('Kelola ribuan database pelanggan WhatsApp Anda dengan mudah. Gunakan fitur Smart Labeling untuk mengelompokkan prospek dan meningkatkan konversi penjualan.'))
@section('meta_keywords', 'CRM WhatsApp, Manajemen Database Pelanggan, Labeling Prospek Otomatis, CRM AI Indonesia, Software Sales Pipeline')

@section('content')
<!-- Hero Section -->
<section class="relative pt-24 pb-10 overflow-hidden section-glow-amber">
    <div class="content-container relative z-10">
        <div class="grid md:grid-cols-2 gap-16 items-center">
            <div class="fade-in">
                <div class="inline-flex items-center gap-2 bg-amber-500/10 border border-amber-500/20 px-4 py-2 rounded-full mb-6">
                    <span class="text-[10px] font-bold tracking-widest uppercase text-amber-500">{{ __('Next-Gen Customer CRM') }}</span>
                </div>
                <h1 class="text-5xl md:text-7xl font-black mb-8 leading-tight">
                    {{ __('Database Rapi') }} <br/>
                    <span class="text-amber-500">{{ __('Jualan Jadi Ahli') }}</span>
                </h1>
                <p class="text-secondaryText text-xl leading-relaxed mb-10">
                    {{ __('Pusatkan semua database pelanggan Anda dalam satu sistem yang cerdas. Gunakan Smart Labeling untuk mengelola perjalanan setiap prospek hingga menjadi pelanggan loyal.') }}
                </p>
                <div class="flex flex-wrap gap-4">
                    <a href="https://portal.aiwhat.in/register" class="contained-button h-16 px-12 text-lg font-bold btn-glow bg-amber-600 border-amber-500">
                        {{ __('Coba CRM Sekarang') }}
                    </a>
                </div>
                <div class="flex flex-wrap items-center gap-6 mt-8 opacity-60">
                    <span class="text-[11px] font-bold uppercase tracking-widest text-amber-500 flex items-center gap-2">
                        <i class="fas fa-tags"></i> {{ __('Smart Labeling') }}
                    </span>
                    <span class="text-[11px] font-bold uppercase tracking-widest text-amber-500 flex items-center gap-2">
                        <i class="fas fa-users-viewfinder"></i> {{ __('Lead Management') }}
                    </span>
                    <span class="text-[11px] font-bold uppercase tracking-widest text-amber-500 flex items-center gap-2">
                        <i class="fas fa-database"></i> {{ __('Central Database') }}
                    </span>
                </div>
            </div>
            <div class="relative fade-in">
                <div class="relative rounded-3xl overflow-hidden border border-white/10 shadow-2xl group">
                    <img src="/images/previews/crm-hero.webp?v={{ time() }}" alt="AiWhat CRM" class="w-full grayscale-[0.2] group-hover:grayscale-0 transition-all duration-700">
                    <div class="absolute inset-0 bg-gradient-to-t from-bgDark2 via-transparent to-transparent"></div>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Journey Section -->
<section class="py-20 border-t border-white/5 bg-bgDark1/30 relative overflow-hidden">
    <div class="absolute top-0 right-0 w-96 h-96 bg-amber-500/5 blur-[120px] rounded-full"></div>
    <div class="content-container relative z-10 text-center">
        <h2 class="text-4xl md:text-5xl font-black mb-4">{{ __('Smart Labeling & Lead Journey') }}</h2>
        <p class="text-secondaryText mb-12 max-w-2xl mx-auto">{{ __('Kelompokkan prospek Anda secara otomatis berdasarkan minat dan tahapan komunikasi menggunakan sistem labeling yang cerdas.') }}</p>
        
        <div class="grid md:grid-cols-4 gap-6 text-left">
            <!-- Label: New Leads -->
            <div class="card-premium p-5 group hover:shadow-[0_0_30px_rgba(245,158,11,0.2)] transition-all duration-500">
                <div class="flex justify-between items-center mb-6 border-b border-white/5 pb-3">
                    <div class="flex items-center gap-2">
                        <div class="w-2 h-2 rounded-full bg-amber-500 animate-pulse"></div>
                        <h4 class="font-bold text-white uppercase tracking-widest text-[10px]">New Leads</h4>
                    </div>
                </div>
                <div class="space-y-4">
                    <div class="bg-white/5 p-4 rounded-xl border border-white/5 group-hover:border-amber-500/30 transition-colors">
                        <div class="text-[11px] font-bold text-white/80 mb-1">Budi Santoso</div>
                        <div class="text-[9px] text-white/40 mb-3">Tanya harga paket</div>
                        <div class="flex justify-between items-center">
                            <span class="text-[8px] bg-amber-500/10 text-amber-500 px-2 py-0.5 rounded-full font-bold">LABEL: PROSPEK</span>
                            <i class="fab fa-whatsapp text-green-500 text-[10px]"></i>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Label: Hot Leads -->
            <div class="card-premium p-5 group hover:shadow-[0_0_30px_rgba(239,68,68,0.2)] transition-all duration-500">
                <div class="flex justify-between items-center mb-6 border-b border-white/5 pb-3">
                    <div class="flex items-center gap-2">
                        <div class="w-2 h-2 rounded-full bg-red-500 animate-pulse"></div>
                        <h4 class="font-bold text-white uppercase tracking-widest text-[10px]">Hot Leads</h4>
                    </div>
                </div>
                <div class="space-y-4">
                    <div class="bg-white/10 p-4 rounded-xl border border-red-500/30 group-hover:border-red-500/60 transition-colors">
                        <div class="text-[11px] font-bold text-white mb-1">Siska Putri</div>
                        <div class="text-[9px] text-white/40 mb-3">Minta nomor rekening</div>
                        <div class="flex justify-between items-center">
                            <span class="text-[8px] bg-red-500/10 text-red-500 px-2 py-0.5 rounded-full font-bold">LABEL: SIAP BAYAR</span>
                            <i class="fas fa-fire text-red-500 text-[10px]"></i>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Label: Follow Up -->
            <div class="card-premium p-5 group hover:shadow-[0_0_30px_rgba(168,85,247,0.2)] transition-all duration-500">
                <div class="flex justify-between items-center mb-6 border-b border-white/5 pb-3">
                    <div class="flex items-center gap-2">
                        <div class="w-2 h-2 rounded-full bg-purple-500 animate-pulse"></div>
                        <h4 class="font-bold text-white uppercase tracking-widest text-[10px]">Follow Up</h4>
                    </div>
                </div>
                <div class="space-y-4">
                    <div class="bg-white/5 p-4 rounded-xl border border-white/5 group-hover:border-purple-500/30 transition-colors">
                        <div class="text-[11px] font-bold text-white/80 mb-1">Andi Wijaya</div>
                        <div class="text-[9px] text-white/40 mb-3">Tunggu gajian tgl 25</div>
                        <div class="flex justify-between items-center">
                            <span class="text-[8px] bg-purple-500/10 text-purple-500 px-2 py-0.5 rounded-full font-bold">LABEL: REMINDER</span>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Label: Loyal Customer -->
            <div class="card-premium p-5 group hover:shadow-[0_0_30px_rgba(34,197,94,0.2)] transition-all duration-500">
                <div class="flex justify-between items-center mb-6 border-b border-white/5 pb-3">
                    <div class="flex items-center gap-2">
                        <div class="w-2 h-2 rounded-full bg-green-500 animate-pulse"></div>
                        <h4 class="font-bold text-white uppercase tracking-widest text-[10px]">Loyal Customer</h4>
                    </div>
                </div>
                <div class="space-y-4">
                    <div class="bg-green-500/5 p-4 rounded-xl border border-green-500/30 group-hover:border-green-500/60 transition-colors">
                        <div class="text-[11px] font-bold text-green-500 mb-1">Zacky Achmad</div>
                        <div class="text-[9px] text-white/40 mb-3">Repeat order 3x</div>
                        <div class="flex justify-between items-center">
                            <span class="text-[8px] bg-green-500/10 text-green-500 px-2 py-0.5 rounded-full font-bold">LABEL: VIP CLIENT</span>
                            <i class="fas fa-crown text-amber-500 text-[10px]"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Features Bento -->
<section class="py-12 border-t border-white/5">
    <div class="content-container">
        <div class="text-center mb-10">
            <h2 class="text-3xl font-black mb-4">{{ __('Kekuatan Database AiWhat') }}</h2>
            <p class="text-secondaryText">{{ __('Segala yang Anda butuhkan untuk membangun loyalitas pelanggan melalui Smart Labeling.') }}</p>
        </div>
        <div class="grid md:grid-cols-3 gap-6">
            <div class="card-premium p-8">
                <i class="fas fa-tags text-amber-500 text-3xl mb-6"></i>
                <h3 class="text-xl font-bold mb-4">{{ __('Auto-Labeling System') }}</h3>
                <p class="text-sm text-secondaryText leading-relaxed">
                    {{ __('Kelompokkan ribuan kontak secara otomatis berdasarkan kata kunci obrolan atau status transaksi mereka.') }}
                </p>
            </div>
            <div class="card-premium p-8">
                <i class="fas fa-address-book text-amber-500 text-3xl mb-6"></i>
                <h3 class="text-xl font-bold mb-4">{{ __('Centralized Contacts') }}</h3>
                <p class="text-sm text-secondaryText leading-relaxed">
                    {{ __('Satu buku alamat raksasa untuk semua database dari berbagai platform chat dalam satu dashboard tunggal.') }}
                </p>
            </div>
            <div class="card-premium p-8">
                <i class="fas fa-magnifying-glass-chart text-amber-500 text-3xl mb-6"></i>
                <h3 class="text-xl font-bold mb-4">{{ __('Smart Segmenting') }}</h3>
                <p class="text-sm text-secondaryText leading-relaxed">
                    {{ __('Filter dan cari pelanggan Anda dalam hitungan detik. Siapa yang siap beli? Siapa yang butuh di-follow up? Semua ada jawabannya.') }}
                </p>
            </div>
        </div>
    </div>
</section>

<!-- Final CTA -->
<section class="py-12 border-t border-white/5">
    <div class="content-container text-center fade-in">
        <h2 class="text-4xl md:text-6xl font-black mb-6">{{ __('Bangun Aset Database Anda Sekarang') }}</h2>
        <p class="text-secondaryText text-xl mb-8 max-w-2xl mx-auto">{{ __('Bisnis yang besar dibangun di atas database pelanggan yang terorganisir. Manfaatkan Smart Labeling AiWhat hari ini.') }}</p>
        <a href="https://portal.aiwhat.in/register" class="contained-button h-20 px-20 text-2xl font-bold btn-glow bg-amber-600 border-amber-500">
            {{ __('Mulai Kelola Database') }}
        </a>
    </div>
</section>
@endsection
