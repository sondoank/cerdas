@extends('layouts.solution')

@section('title', __('Social Media AI Automator - Kendali Penuh di Tangan Anda'))
@section('meta_description', __('Kelola seluruh akun media sosial Anda (Instagram, TikTok, FB) secara otomatis. AI kami meriset, mendesain, dan memposting konten setiap hari untuk bisnis Anda.'))
@section('meta_keywords', 'Social Media Automation, AI Content Creator, Auto Posting Instagram, TikTok Marketing Automation, Jasa Kelola Sosmed AI')

@section('content')
<!-- Hero Section -->
<section class="relative pt-24 pb-10 overflow-hidden section-glow-amber">
    <div class="content-container relative z-10">
        <div class="grid md:grid-cols-2 gap-16 items-center">
            <div class="fade-in">
                <div class="inline-flex items-center gap-2 bg-amber-500/10 border border-amber-500/20 px-4 py-2 rounded-full mb-6">
                    <span class="text-[10px] font-bold tracking-widest uppercase text-amber-500">{{ __('AI-Powered SaaS Tool') }}</span>
                </div>
                <h1 class="text-5xl md:text-7xl font-black mb-8 leading-tight">
                    {{ __('Gantikan Agency') }} <br/>
                    <span class="text-amber-500">{{ __('Dengan Satu Tool AI') }}</span>
                </h1>
                <p class="text-secondaryText text-xl leading-relaxed mb-10">
                    {{ __('Semua fungsi Agency (Riset, Desain, Caption, Posting) kini dalam genggaman Anda. Operasikan semua media sosial Anda secara otomatis dari satu dashboard cerdas.') }}
                </p>
                <div class="flex flex-wrap gap-4">
                    <a href="https://portal.aiwhat.in/register" class="contained-button h-16 px-12 text-lg font-bold btn-glow bg-amber-600 border-amber-500">
                        {{ __('Coba Tools Sekarang') }}
                    </a>
                </div>
                <div class="flex flex-wrap items-center gap-6 mt-6 opacity-60">
                    <span class="text-[11px] font-bold uppercase tracking-widest text-amber-500 flex items-center gap-2">
                        <i class="fas fa-check-circle"></i> {{ __('Kendali Penuh') }}
                    </span>
                    <span class="text-[11px] font-bold uppercase tracking-widest text-amber-500 flex items-center gap-2">
                        <i class="fas fa-check-circle"></i> {{ __('Harga SaaS Terjangkau') }}
                    </span>
                    <span class="text-[11px] font-bold uppercase tracking-widest text-amber-500 flex items-center gap-2">
                        <i class="fas fa-check-circle"></i> {{ __('Tanpa Kontrak Rumit') }}
                    </span>
                </div>
            </div>
            <div class="relative fade-in">
                <div class="relative rounded-3xl overflow-hidden border border-white/10 shadow-2xl group">
                    <img src="{{ asset('images/previews/social-real.webp') }}" alt="Social Media Automation" class="w-full grayscale-[0.2] group-hover:grayscale-0 transition-all duration-700">
                    <div class="absolute inset-0 bg-gradient-to-t from-bgDark2 via-transparent to-transparent"></div>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- 3 Step Automation -->
<section class="py-10 border-t border-white/5">
    <div class="content-container text-center">
        <h2 class="text-3xl md:text-5xl font-black mb-8">{{ __('Operasikan Sosmed Anda Dalam Menit') }}</h2>
        <div class="grid md:grid-cols-3 gap-12">
            <div class="fade-in">
                <div class="w-20 h-20 bg-amber-500/10 rounded-3xl flex items-center justify-center mx-auto mb-6 border border-amber-500/20">
                    <i class="fas fa-link text-3xl text-amber-500"></i>
                </div>
                <h3 class="text-xl font-bold mb-4">{{ __('Koneksi Instan') }}</h3>
                <p class="text-secondaryText text-sm">{{ __('Hubungkan akun IG, TikTok, FB, atau LinkedIn Anda sendiri melalui dashboard portal AiWhat.') }}</p>
            </div>
            <div class="fade-in delay-100">
                <div class="w-20 h-20 bg-amber-500/10 rounded-3xl flex items-center justify-center mx-auto mb-6 border border-amber-500/20">
                    <i class="fas fa-brain text-3xl text-amber-500"></i>
                </div>
                <h3 class="text-xl font-bold mb-4">{{ __('Set Strategi AI') }}</h3>
                <p class="text-secondaryText text-sm">{{ __('Masukkan brief atau keyword bisnis Anda. Biarkan AI meriset konten yang tepat untuk audiens Anda.') }}</p>
            </div>
            <div class="fade-in delay-200">
                <div class="w-20 h-20 bg-amber-500/10 rounded-3xl flex items-center justify-center mx-auto mb-6 border border-amber-500/20">
                    <i class="fas fa-rocket text-3xl text-amber-500"></i>
                </div>
                <h3 class="text-xl font-bold mb-4">{{ __('Auto-Schedule') }}</h3>
                <p class="text-secondaryText text-sm">{{ __('Tools akan memproduksi dan memposting konten secara otomatis sesuai jadwal yang Anda tentukan.') }}</p>
            </div>
        </div>
    </div>
</section>

<!-- Comparison Tool vs Agency -->
<section class="py-12 border-t border-white/5 relative overflow-hidden">
    <div class="content-container relative z-10">
        <div class="text-center mb-8">
            <h2 class="text-3xl md:text-5xl font-black mb-6">{{ __('Beralih dari Manual ke AI') }}</h2>
            <p class="text-secondaryText text-xl max-w-2xl mx-auto">{{ __('Kenapa harus membayar jasa manual jika Anda bisa melakukannya lebih baik dengan bantuan Tools AI?') }}</p>
        </div>

        <div class="grid md:grid-cols-2 gap-0 rounded-3xl overflow-hidden border border-white/5 shadow-2xl">
            <!-- Jasa Agency -->
            <div class="bg-bgDark2/30 p-12 border-r border-white/5">
                <div class="flex items-center gap-4 mb-10">
                    <div class="w-12 h-12 bg-red-500/10 rounded-full flex items-center justify-center">
                        <i class="fas fa-user-clock text-red-500"></i>
                    </div>
                    <div>
                        <h4 class="text-2xl font-bold">{{ __('Sewa Jasa Agency') }}</h4>
                        <p class="text-sm text-red-500/60 uppercase font-bold tracking-widest">{{ __('Mahal & Ketergantungan') }}</p>
                    </div>
                </div>

                <ul class="space-y-6">
                    <li class="flex items-start gap-4">
                        <i class="fas fa-times-circle text-red-500 mt-1"></i>
                        <span class="text-secondaryText">{{ __('Biaya tetap jutaan rupiah per bulan.') }}</span>
                    </li>
                    <li class="flex items-start gap-4">
                        <i class="fas fa-times-circle text-red-500 mt-1"></i>
                        <span class="text-secondaryText">{{ __('Proses antri (menunggu desain/revisi).') }}</span>
                    </li>
                    <li class="flex items-start gap-4">
                        <i class="fas fa-times-circle text-red-500 mt-1"></i>
                        <span class="text-secondaryText">{{ __('Data bisnis Anda dipegang pihak ketiga.') }}</span>
                    </li>
                </ul>
            </div>

            <!-- AiWhat Tool -->
            <div class="bg-amber-600/10 p-12 relative overflow-hidden group">
                <div class="absolute top-0 right-0 bg-amber-500 text-white text-[10px] font-black px-6 py-2 uppercase tracking-widest rotate-45 translate-x-8 translate-y-2 shadow-lg">
                    Better Value
                </div>
                
                <div class="flex items-center gap-4 mb-10">
                    <div class="w-12 h-12 bg-amber-500 rounded-full flex items-center justify-center shadow-lg shadow-amber-500/40">
                        <i class="fas fa-tools text-white"></i>
                    </div>
                    <div>
                        <h4 class="text-2xl font-bold text-white">{{ __('Pakai Tools AiWhat') }}</h4>
                        <p class="text-sm text-blue-400 uppercase font-bold tracking-widest">{{ __('Hemat, Cepat, Mandiri') }}</p>
                    </div>
                </div>

                <ul class="space-y-6">
                    <li class="flex items-start gap-4">
                        <i class="fas fa-check-circle text-blue-400 mt-1"></i>
                        <span class="text-white font-medium">{{ __('Hanya bayar langganan software yang terjangkau.') }}</span>
                    </li>
                    <li class="flex items-start gap-4">
                        <i class="fas fa-check-circle text-blue-400 mt-1"></i>
                        <span class="text-white font-medium">{{ __('Instan! Konten jadi dalam hitungan detik.') }}</span>
                    </li>
                    <li class="flex items-start gap-4">
                        <i class="fas fa-check-circle text-blue-400 mt-1"></i>
                        <span class="text-white font-medium">{{ __('Kontrol penuh 100% di dashboard Anda sendiri.') }}</span>
                    </li>
                </ul>
            </div>
        </div>
    </div>
</section>

<!-- Tools Features -->
<section class="py-12 bg-bgDark1/30">
    <div class="content-container">
        <div class="text-center mb-8">
            <h2 class="text-3xl font-black mb-4">{{ __('Fitur All-in-One Social Tool') }}</h2>
            <p class="text-secondaryText">{{ __('Segala yang Anda butuhkan untuk mengelola sosmed profesional secara mandiri.') }}</p>
        </div>
        <div class="grid md:grid-cols-3 gap-8">
            <div class="card-premium p-10">
                <i class="fas fa-pen-nib text-amber-500 text-3xl mb-6"></i>
                <h3 class="text-xl font-bold mb-4">{{ __('AI Caption Writer') }}</h3>
                <p class="text-sm text-secondaryText">{{ __('Tulis caption persuasif dalam berbagai gaya bahasa hanya dengan satu klik.') }}</p>
            </div>
            <div class="card-premium p-10">
                <i class="fas fa-calendar-check text-amber-500 text-3xl mb-6"></i>
                <h3 class="text-xl font-bold mb-4">{{ __('Smart Scheduler') }}</h3>
                <p class="text-sm text-secondaryText">{{ __('Jadwalkan postingan untuk satu bulan penuh hanya dalam satu sore.') }}</p>
            </div>
            <div class="card-premium p-10">
                <i class="fas fa-comments text-amber-500 text-3xl mb-6"></i>
                <h3 class="text-xl font-bold mb-4">{{ __('Auto Engagement') }}</h3>
                <p class="text-sm text-secondaryText">{{ __('Balas komentar dan DM pelanggan secara otomatis menggunakan basis data AI.') }}</p>
            </div>
        </div>
    </div>
</section>

<!-- Final CTA -->
<section class="py-10 border-t border-white/5">
    <div class="content-container text-center fade-in">
        <h2 class="text-4xl md:text-6xl font-black mb-8">{{ __('Kuasai Sosmed Anda Sekarang') }}</h2>
        <p class="text-secondaryText text-xl mb-8 max-w-2xl mx-auto">{{ __('Daftar sekarang dan rasakan kemudahan mengelola brand Anda dengan kekuatan AI.') }}</p>
        <a href="https://portal.aiwhat.in/register" class="contained-button h-20 px-20 text-2xl font-bold btn-glow bg-amber-600 border-amber-500">
            {{ __('Mulai Coba Tools') }}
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
