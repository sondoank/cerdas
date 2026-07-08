@extends('layouts.solution')

@section('title', __('Local SEO Booster - Dominasi Google Maps Secara Otomatis'))
@section('meta_description', __('Tingkatkan peringkat bisnis lokal Anda di Google Maps. Otomasi balasan ulasan, postingan GMB, dan audit NAP untuk mendominasi pasar lokal di area Anda.'))
@section('meta_keywords', 'Local SEO Booster, Google Maps SEO, Optimasi GMB, Jasa Review Google Maps, Local Business SEO Indonesia')

@section('content')
<!-- Hero Section -->
<section class="relative pt-24 pb-10 overflow-hidden section-glow-amber">
    <div class="content-container relative z-10">
        <div class="grid md:grid-cols-2 gap-16 items-center">
            <div class="fade-in">
                <div class="inline-flex items-center gap-2 bg-amber-500/10 border border-amber-500/20 px-4 py-2 rounded-full mb-6">
                    <span class="text-[10px] font-bold tracking-widest uppercase text-amber-500">{{ __('Local Dominance') }}</span>
                </div>
                <h1 class="text-5xl md:text-7xl font-black mb-8 leading-tight">
                    {{ __('Kuasai Google Maps') }} <br/>
                    <span class="text-amber-500">{{ __('Secara Otomatis') }}</span>
                </h1>
                <p class="text-secondaryText text-xl leading-relaxed mb-10">
                    {{ __('Jangan biarkan pesaing Anda mengambil pelanggan di sekitar Anda. Pastikan bisnis Anda selalu tampil di urutan teratas saat orang mencari produk Anda di Google Maps.') }}
                </p>
                <div class="flex flex-wrap gap-4">
                    <a href="https://portal.aiwhat.in/register" class="contained-button h-16 px-12 text-lg font-bold btn-glow bg-amber-600 border-amber-500">
                        {{ __('Daftar & Dominasi Maps') }}
                    </a>
                </div>
                <div class="flex flex-wrap items-center gap-6 mt-8 opacity-60">
                    <span class="text-[11px] font-bold uppercase tracking-widest text-amber-500 flex items-center gap-2">
                        <i class="fas fa-map-location-dot"></i> {{ __('GMB Auto-Pilot') }}
                    </span>
                    <span class="text-[11px] font-bold uppercase tracking-widest text-amber-500 flex items-center gap-2">
                        <i class="fas fa-star"></i> {{ __('Smart Review Reply') }}
                    </span>
                    <span class="text-[11px] font-bold uppercase tracking-widest text-amber-500 flex items-center gap-2">
                        <i class="fas fa-shield-halved"></i> {{ __('NAP Protection') }}
                    </span>
                </div>
            </div>
            <div class="relative fade-in">
                <div class="relative rounded-3xl overflow-hidden border border-white/10 shadow-2xl group">
                    <img src="{{ asset('images/previews/local-seo-hero.webp') }}" alt="Local SEO Booster" class="w-full grayscale-[0.2] group-hover:grayscale-0 transition-all duration-700">
                    <div class="absolute inset-0 bg-gradient-to-t from-bgDark2 via-transparent to-transparent"></div>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Why Local SEO Section -->
<section class="py-12 border-t border-white/5">
    <div class="content-container">
        <div class="grid md:grid-cols-3 gap-12 items-center">
            <div class="md:col-span-2">
                <h2 class="text-3xl md:text-5xl font-black mb-6">{{ __('Kenapa Bisnis Anda Wajib Muncul di Top 3 Maps?') }}</h2>
                <p class="text-secondaryText text-lg leading-relaxed mb-8">
                    {{ __('Tahukah Anda bahwa 70% orang yang mencari bisnis lokal hanya akan memilih 3 hasil teratas di Google Maps? Jika bisnis Anda tidak ada di sana, Anda sedang memberikan pelanggan Anda ke kompetitor secara cuma-cuma.') }}
                </p>
                <div class="grid grid-cols-2 gap-6">
                    <div class="bg-bgDark2/50 p-6 rounded-2xl border border-white/5">
                        <p class="text-3xl font-black text-amber-500 mb-2">76%</p>
                        <p class="text-xs text-secondaryText uppercase font-bold tracking-widest">{{ __('Kunjungan Toko Fisik') }}</p>
                    </div>
                    <div class="bg-bgDark2/50 p-6 rounded-2xl border border-white/5">
                        <p class="text-3xl font-black text-amber-500 mb-2">3x Lipat</p>
                        <p class="text-xs text-secondaryText uppercase font-bold tracking-widest">{{ __('Konversi Penjualan') }}</p>
                    </div>
                </div>
            </div>
            <div class="card-premium p-8 bg-amber-500/5 border-amber-500/20">
                <h3 class="text-xl font-bold mb-4 text-amber-500">{{ __('Masalah Umum') }}</h3>
                <ul class="space-y-4">
                    <li class="flex items-start gap-3 text-sm text-secondaryText">
                        <i class="fas fa-times-circle text-red-500 mt-1"></i>
                        <span>{{ __('GMB jarang update postingan') }}</span>
                    </li>
                    <li class="flex items-start gap-3 text-sm text-secondaryText">
                        <i class="fas fa-times-circle text-red-500 mt-1"></i>
                        <span>{{ __('Ulasan negatif tidak dibalas') }}</span>
                    </li>
                    <li class="flex items-start gap-3 text-sm text-secondaryText">
                        <i class="fas fa-times-circle text-red-500 mt-1"></i>
                        <span>{{ __('Data alamat & HP tidak konsisten') }}</span>
                    </li>
                </ul>
            </div>
        </div>
    </div>
</section>

<!-- Features Bento -->
<section class="py-12 border-t border-white/5 bg-bgDark1/30">
    <div class="content-container">
        <div class="text-center mb-10">
            <h2 class="text-3xl font-black mb-4">{{ __('Fitur Cerdas Local SEO AI') }}</h2>
            <p class="text-secondaryText">{{ __('Otomasi semua pekerjaan membosankan untuk menaikkan peringkat Maps Anda.') }}</p>
        </div>
        <div class="grid md:grid-cols-4 gap-6">
            <div class="card-premium p-8 col-span-2">
                <i class="fas fa-comment-dots text-amber-500 text-3xl mb-6"></i>
                <h3 class="text-xl font-bold mb-4">{{ __('Smart Review Auto-Reply') }}</h3>
                <p class="text-sm text-secondaryText leading-relaxed">
                    {{ __('AI kami membalas setiap ulasan (positif maupun negatif) secara instan menggunakan gaya bahasa yang sopan dan cerdas. Ini meningkatkan sinyal otoritas di mata algoritma Google.') }}
                </p>
            </div>
            <div class="card-premium p-8">
                <i class="fas fa-bullhorn text-amber-500 text-3xl mb-6"></i>
                <h3 class="text-xl font-bold mb-4">{{ __('GMB Auto-Post') }}</h3>
                <p class="text-sm text-secondaryText">
                    {{ __('AI secara rutin membuat dan memposting pembaruan konten ke profil GMB Anda agar bisnis tetap terlihat aktif.') }}
                </p>
            </div>
            <div class="card-premium p-8">
                <i class="fas fa-shield-check text-amber-500 text-3xl mb-6"></i>
                <h3 class="text-xl font-bold mb-4">{{ __('NAP Auditor') }}</h3>
                <p class="text-sm text-secondaryText">
                    {{ __('Memastikan Nama, Alamat, dan No. Telepon Anda konsisten di seluruh internet.') }}
                </p>
            </div>
            <div class="card-premium p-8">
                <i class="fas fa-crosshairs text-amber-500 text-3xl mb-6"></i>
                <h3 class="text-xl font-bold mb-4">{{ __('Competitor Spy') }}</h3>
                <p class="text-sm text-secondaryText">
                    {{ __('Pantau peringkat kompetitor terdekat Anda dan ambil strategi terbaik untuk menyalip mereka.') }}
                </p>
            </div>
            <div class="card-premium p-8 col-span-3">
                <i class="fas fa-globe-asia text-amber-500 text-3xl mb-6"></i>
                <h3 class="text-xl font-bold mb-4">{{ __('Bulk Local Citations') }}</h3>
                <p class="text-sm text-secondaryText">
                    {{ __('Otomatis daftarkan bisnis Anda ke ratusan direktori bisnis lokal untuk membangun backlink lokal yang kuat dan meningkatkan kredibilitas di area Anda.') }}
                </p>
            </div>
        </div>
    </div>
</section>

<!-- FAQ Section -->
<section class="py-12 border-t border-white/5">
    <div class="content-container">
        <div class="text-center mb-10">
            <h2 class="text-3xl md:text-5xl font-black mb-6">{{ __('Tanya Jawab Local SEO') }}</h2>
        </div>

        <div class="max-w-3xl mx-auto space-y-4">
            <div class="card-premium overflow-hidden border-white/5">
                <button onclick="toggleFaq(this)" class="w-full p-6 text-left flex justify-between items-center group">
                    <span class="font-bold text-amber-500">{{ __('Q: Berapa lama sampai bisnis saya masuk Top 3?') }}</span>
                    <i class="fas fa-chevron-down text-secondaryText group-hover:text-amber-500 transition-transform"></i>
                </button>
                <div class="faq-answer hidden p-6 pt-0 border-t border-white/5">
                    <p class="text-sm text-secondaryText leading-relaxed">
                        {{ __('SEO adalah proses. Biasanya perubahan mulai terlihat dalam 2-4 minggu setelah optimasi awal dan AI kami mulai bekerja membalas ulasan serta memposting konten secara rutin.') }}
                    </p>
                </div>
            </div>

            <div class="card-premium overflow-hidden border-white/5">
                <button onclick="toggleFaq(this)" class="w-full p-6 text-left flex justify-between items-center group">
                    <span class="font-bold text-amber-500">{{ __('Q: Apakah aman AI membalas ulasan Google?') }}</span>
                    <i class="fas fa-chevron-down text-secondaryText group-hover:text-amber-500 transition-transform"></i>
                </button>
                <div class="faq-answer hidden p-6 pt-0 border-t border-white/5">
                    <p class="text-sm text-secondaryText leading-relaxed">
                        {{ __('Sangat aman. AI kami dilatih untuk mematuhi kebijakan Google dan memberikan jawaban yang relevan sesuai dengan data bisnis yang Anda berikan di portal.') }}
                    </p>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Final CTA -->
<section class="py-12 border-t border-white/5">
    <div class="content-container text-center fade-in">
        <h2 class="text-4xl md:text-6xl font-black mb-6">{{ __('Jadilah Nomor Satu di Area Anda') }}</h2>
        <p class="text-secondaryText text-xl mb-8 max-w-2xl mx-auto">{{ __('Jangan biarkan pelanggan mencari Anda tapi justru menemukan kompetitor. Aktifkan Local SEO Booster sekarang.') }}</p>
        <a href="https://portal.aiwhat.in/register" class="contained-button h-20 px-20 text-2xl font-bold btn-glow bg-amber-600 border-amber-500">
            {{ __('Mulai Dominasi Sekarang') }}
        </a>
    </div>
</section>

<script>
    function toggleFaq(button) {
        const answer = button.nextElementSibling;
        const icon = button.querySelector('i');
        if(answer.classList.contains('hidden')) {
            document.querySelectorAll('.faq-answer').forEach(item => item.classList.add('hidden'));
            answer.classList.remove('hidden');
            icon.classList.add('rotate-180');
        } else {
            answer.classList.add('hidden');
            icon.classList.remove('rotate-180');
        }
    }
</script>
@endsection
