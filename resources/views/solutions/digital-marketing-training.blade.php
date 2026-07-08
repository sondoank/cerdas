@extends('layouts.solution')

@section('title', __('Pelatihan & Workshop Digital Marketing - AiWhat Academy'))
@section('meta_description', __('Kuasai teknologi AI dan strategi pemasaran digital terbaru bersama praktisi berpengalaman. Tingkatkan performa bisnis Anda dengan otomasi dan strategi yang tepat.'))
@section('meta_keywords', 'Pelatihan Digital Marketing, Workshop AI Business, SEO Training, WhatsApp Automation Workshop, Digital Marketing Academy')

@section('content')
<!-- Hero Section -->
<section class="relative pt-32 pb-12 overflow-hidden section-glow-amber">
    <div class="content-container relative z-10">
        <div class="text-center fade-in">
            <div class="inline-flex items-center bg-amber-500/10 border border-amber-500/20 px-6 py-2 rounded-full mb-8">
                <span class="text-xs font-bold tracking-[0.2em] uppercase text-amber-500">{{ __('Academy & Mentoring') }}</span>
            </div>
            <h1 class="text-5xl md:text-7xl font-black mb-8 leading-tight">
                {{ __('Kuasai Digital Marketing') }} <br/>
                <span class="text-amber-500">{{ __('Dengan Strategi AI') }}</span>
            </h1>
            <p class="text-secondaryText text-xl md:text-2xl max-w-3xl mx-auto mb-12 leading-relaxed">
                {{ __('Kami tidak hanya memberikan tools, tapi kami mengajarkan strategi bagaimana memanfaatkannya untuk mendominasi pasar di era kecerdasan buatan.') }}
            </p>
            <div class="flex justify-center gap-6">
                <a href="https://wa.me/628112663637?text=Halo+AiWhat,+saya+tertarik+untuk+mengikuti+pelatihan+digital+marketing" target="_blank" class="contained-button h-16 px-12 text-lg">
                    {{ __('Daftar Pelatihan Sekarang') }}
                </a>
            </div>
        </div>
    </div>
</section>

<!-- Curriculum Section -->
<section class="py-16 bg-bgDark1/50 relative overflow-hidden">
    <div class="content-container relative z-10">
        <div class="text-center mb-12 fade-in">
            <h2 class="text-4xl md:text-5xl font-black mb-6">{{ __('Apa yang Akan Anda Pelajari?') }}</h2>
            <p class="text-secondaryText text-lg max-w-2xl mx-auto">{{ __('Kurikulum praktis yang dirancang khusus untuk pemilik bisnis dan tim marketing agar siap menghadapi persaingan digital.') }}</p>
        </div>

        <div class="grid md:grid-cols-3 gap-8">
            <!-- AI Strategy -->
            <div class="card-premium p-10 group hover:border-amber-500/50 transition-all duration-500 fade-in">
                <div class="w-16 h-16 bg-amber-500/10 rounded-2xl flex items-center justify-center mb-8 group-hover:scale-110 transition-transform">
                    <i class="fas fa-brain text-amber-500 text-3xl"></i>
                </div>
                <h3 class="text-2xl font-bold mb-4 text-white">{{ __('AI for Marketing') }}</h3>
                <p class="text-secondaryText leading-relaxed mb-6">
                    {{ __('Efisiensikan waktu kerja Anda hingga 10x lipat dengan asisten AI.') }}
                </p>
                <ul class="space-y-4 text-sm">
                    <li class="flex items-start gap-3">
                        <i class="fas fa-check-circle text-amber-500 mt-1"></i>
                        <span class="text-white/80"><b>Prompt Engineering</b>: Cara memberikan instruksi tepat ke AI.</span>
                    </li>
                    <li class="flex items-start gap-3">
                        <i class="fas fa-check-circle text-amber-500 mt-1"></i>
                        <span class="text-white/80"><b>AI Content Creator</b>: Produksi konten video & teks massal.</span>
                    </li>
                    <li class="flex items-start gap-3">
                        <i class="fas fa-check-circle text-amber-500 mt-1"></i>
                        <span class="text-white/80"><b>Automated Research</b>: Riset kompetitor kilat dengan AI.</span>
                    </li>
                </ul>
            </div>

            <!-- SEO Mastery -->
            <div class="card-premium p-10 group hover:border-blue-500/50 transition-all duration-500 fade-in">
                <div class="w-16 h-16 bg-blue-500/10 rounded-2xl flex items-center justify-center mb-8 group-hover:scale-110 transition-transform">
                    <i class="fas fa-search-location text-blue-500 text-3xl"></i>
                </div>
                <h3 class="text-2xl font-bold mb-4 text-white">{{ __('SEO & Local SEO') }}</h3>
                <p class="text-secondaryText leading-relaxed mb-6">
                    {{ __('Pastikan bisnis Anda ditemukan saat orang mencari solusi di Google.') }}
                </p>
                <ul class="space-y-4 text-sm">
                    <li class="flex items-start gap-3">
                        <i class="fas fa-check-circle text-blue-500 mt-1"></i>
                        <span class="text-white/80"><b>GMB Optimization</b>: Dominiasi ranking di Google Maps.</span>
                    </li>
                    <li class="flex items-start gap-3">
                        <i class="fas fa-check-circle text-blue-500 mt-1"></i>
                        <span class="text-white/80"><b>Content Mapping</b>: Strategi artikel yang mendatangkan sales.</span>
                    </li>
                    <li class="flex items-start gap-3">
                        <i class="fas fa-check-circle text-blue-500 mt-1"></i>
                        <span class="text-white/80"><b>Backlink Strategy</b>: Membangun authority tanpa kena pinalti.</span>
                    </li>
                </ul>
            </div>

            <!-- WA Automation -->
            <div class="card-premium p-10 group hover:border-green-500/50 transition-all duration-500 fade-in">
                <div class="w-16 h-16 bg-green-500/10 rounded-2xl flex items-center justify-center mb-8 group-hover:scale-110 transition-transform">
                    <i class="fab fa-whatsapp text-green-500 text-3xl"></i>
                </div>
                <h3 class="text-2xl font-bold mb-4 text-white">{{ __('WA Sales Funnel') }}</h3>
                <p class="text-secondaryText leading-relaxed mb-6">
                    {{ __('Bangun aset database dan mesin closing otomatis di WhatsApp.') }}
                </p>
                <ul class="space-y-4 text-sm">
                    <li class="flex items-start gap-3">
                        <i class="fas fa-check-circle text-green-500 mt-1"></i>
                        <span class="text-white/80"><b>Lead Magnet Strategy</b>: Cara menarik database prospek.</span>
                    </li>
                    <li class="flex items-start gap-3">
                        <i class="fas fa-check-circle text-green-500 mt-1"></i>
                        <span class="text-white/80"><b>Anti-Block Broadcast</b>: Teknik kirim pesan massal yang aman.</span>
                    </li>
                    <li class="flex items-start gap-3">
                        <i class="fas fa-check-circle text-green-500 mt-1"></i>
                        <span class="text-white/80"><b>CS Automation</b>: Setting bot untuk handle FAQ pelanggan.</span>
                    </li>
                </ul>
            </div>
        </div>
    </div>
</section>

<!-- Training Atmosphere Section -->
<section class="py-16 relative overflow-hidden">
    <div class="content-container">
        <div class="grid md:grid-cols-2 gap-16 items-center">
            <div class="order-2 md:order-1 fade-in">
                <div class="relative group">
                    <div class="absolute -inset-4 bg-amber-500/20 rounded-[2rem] blur-2xl opacity-0 group-hover:opacity-100 transition-all duration-700"></div>
                    <div class="relative rounded-[2rem] overflow-hidden border border-white/10 shadow-2xl">
                        <img src="{{ asset('assets/img/training-session-indo.png') }}" alt="Suasana Pelatihan AiWhat Academy" class="w-full h-auto transform group-hover:scale-105 transition-all duration-700">
                        <div class="absolute inset-0 bg-gradient-to-t from-bgDark1/80 via-transparent to-transparent opacity-60"></div>
                    </div>
                    <!-- Stats Badge -->
                    <div class="absolute -bottom-6 -right-6 bg-amber-500 p-6 rounded-2xl shadow-xl fade-in-up">
                        <p class="text-3xl font-black text-white">100%</p>
                        <p class="text-[10px] font-bold uppercase tracking-widest text-white/80">{{ __('Materi Praktis') }}</p>
                    </div>
                </div>
            </div>
            <div class="order-1 md:order-2 fade-in">
                <div class="inline-flex items-center bg-amber-500/10 border border-amber-500/20 px-4 py-2 rounded-full mb-6">
                    <span class="text-[10px] font-bold tracking-widest uppercase text-amber-500">{{ __('Real Experience') }}</span>
                </div>
                <h2 class="text-4xl md:text-5xl font-black mb-8 leading-tight">
                    {{ __('Belajar Langsung dari') }} <br/>
                    <span class="text-amber-500">{{ __('Pakar yang Berpengalaman') }}</span>
                </h2>
                <p class="text-secondaryText text-lg mb-8 leading-relaxed">
                    {{ __('Suasana pelatihan kami dirancang interaktif dan personal. Mentor kami akan membimbing Anda langkah demi langkah, mulai dari setup tools hingga eksekusi strategi marketing yang nyata.') }}
                </p>
                <div class="space-y-4">
                    <div class="flex items-center gap-4">
                        <div class="w-10 h-10 rounded-full bg-white/5 border border-white/10 flex items-center justify-center">
                            <i class="fas fa-check text-amber-500 text-sm"></i>
                        </div>
                        <span class="text-white font-medium">{{ __('Pendampingan Intensif (Face-to-Face)') }}</span>
                    </div>
                    <div class="flex items-center gap-4">
                        <div class="w-10 h-10 rounded-full bg-white/5 border border-white/10 flex items-center justify-center">
                            <i class="fas fa-check text-amber-500 text-sm"></i>
                        </div>
                        <span class="text-white font-medium">{{ __('Kurikulum Berbasis Kasus Nyata') }}</span>
                    </div>
                    <div class="flex items-center gap-4">
                        <div class="w-10 h-10 rounded-full bg-white/5 border border-white/10 flex items-center justify-center">
                            <i class="fas fa-check text-amber-500 text-sm"></i>
                        </div>
                        <span class="text-white font-medium">{{ __('Langsung Praktik dengan Tools AiWhat') }}</span>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Why Learn from Us -->
<section class="py-16 border-t border-white/5">
    <div class="content-container">
        <div class="grid md:grid-cols-2 gap-20 items-center">
            <div class="fade-in">
                <h2 class="text-4xl font-black mb-8">{{ __('Mengapa Belajar di AiWhat Academy?') }}</h2>
                <div class="space-y-8">
                    <div class="flex gap-6">
                        <div class="w-12 h-12 shrink-0 bg-amber-500/10 rounded-full flex items-center justify-center">
                            <i class="fas fa-user-tie text-amber-500"></i>
                        </div>
                        <div>
                            <h4 class="text-xl font-bold mb-2">{{ __('Praktisi Bukan Teori') }}</h4>
                            <p class="text-secondaryText text-sm">{{ __('Materi yang diajarkan adalah strategi yang kami gunakan sendiri untuk membangun ekosistem AiWhat.') }}</p>
                        </div>
                    </div>
                    <div class="flex gap-6">
                        <div class="w-12 h-12 shrink-0 bg-amber-500/10 rounded-full flex items-center justify-center">
                            <i class="fas fa-tools text-amber-500"></i>
                        </div>
                        <div>
                            <h4 class="text-xl font-bold mb-2">{{ __('Akses Tools Premium') }}</h4>
                            <p class="text-secondaryText text-sm">{{ __('Peserta workshop mendapatkan akses khusus ke ekosistem AiWhat untuk langsung praktik.') }}</p>
                        </div>
                    </div>
                    <div class="flex gap-6">
                        <div class="w-12 h-12 shrink-0 bg-amber-500/10 rounded-full flex items-center justify-center">
                            <i class="fas fa-users text-amber-500"></i>
                        </div>
                        <div>
                            <h4 class="text-xl font-bold mb-2">{{ __('Komunitas Eksklusif') }}</h4>
                            <p class="text-secondaryText text-sm">{{ __('Tidak dilepas setelah pelatihan. Anda akan bergabung dalam grup alumni untuk update strategi terbaru.') }}</p>
                        </div>
                    </div>
                </div>
            </div>
            <div class="relative fade-in">
                <div class="aspect-video bg-gradient-to-br from-amber-500/20 to-bgDark3 rounded-3xl border border-white/10 flex items-center justify-center">
                    <i class="fas fa-play-circle text-6xl text-amber-500 opacity-50"></i>
                </div>
                <div class="absolute -bottom-6 -left-6 bg-bgDark1 p-6 rounded-2xl border border-white/10 shadow-2xl">
                    <p class="text-4xl font-black text-amber-500">100%</p>
                    <p class="text-[10px] font-bold uppercase tracking-widest text-white/40">{{ __('Practical Oriented') }}</p>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Pricing/Packages Section -->
<section class="py-16 relative overflow-hidden bg-bgDark1/50">
    <div class="content-container relative z-10">
        <div class="text-center mb-10 fade-in">
            <div class="inline-flex items-center bg-primaryColor/10 border border-primaryColor/20 px-4 py-2 rounded-full mb-6">
                <span class="text-[10px] font-bold tracking-widest uppercase text-primaryColor">{{ __('Investment & Packages') }}</span>
            </div>
            <h2 class="text-4xl md:text-5xl font-black mb-6">{{ __('Pilih Metode Pelatihan Anda') }}</h2>
            <p class="text-secondaryText text-lg max-w-2xl mx-auto">
                {{ __('Kami menyediakan berbagai pilihan metode belajar yang fleksibel, mulai dari sesi konsultasi gratis hingga pelatihan intensif langsung di kantor Anda.') }}
            </p>
        </div>

        <div class="grid md:grid-cols-3 gap-8">
            <!-- Online Starter (Free) -->
            <div class="p-10 flex flex-col rounded-3xl border border-gray-200 dark:border-white/10 bg-white dark:bg-[#111111] hover:border-amber-500/30 transition-all duration-500 fade-in relative overflow-hidden shadow-xl dark:shadow-2xl">
                <div class="mb-8">
                    <h3 class="text-xl font-bold text-bgDark1 dark:text-white mb-2">{{ __('Online Starter') }}</h3>
                    <div class="flex items-baseline gap-1">
                        <span class="text-4xl font-black text-amber-500">{{ __('FREE') }}</span>
                    </div>
                    <p class="text-bgDark1/40 dark:text-white/40 text-[10px] mt-2 uppercase tracking-widest font-bold">{{ __('Discovery Call') }}</p>
                </div>
                
                <ul class="space-y-5 mb-10 flex-grow">
                    <li class="flex items-center gap-4 text-sm text-bgDark1/70 dark:text-white/80">
                        <div class="w-8 h-8 rounded-lg bg-amber-500/10 flex items-center justify-center shrink-0">
                            <i class="fas fa-clock text-amber-500"></i>
                        </div>
                        <span>{{ __('Durasi 30 Menit') }}</span>
                    </li>
                    <li class="flex items-center gap-4 text-sm text-bgDark1/70 dark:text-white/80">
                        <div class="w-8 h-8 rounded-lg bg-amber-500/10 flex items-center justify-center shrink-0">
                            <i class="fas fa-video text-amber-500"></i>
                        </div>
                        <span>{{ __('Zoom / Google Meet') }}</span>
                    </li>
                    <li class="flex items-center gap-4 text-sm text-bgDark1/70 dark:text-white/80">
                        <div class="w-8 h-8 rounded-lg bg-amber-500/10 flex items-center justify-center shrink-0">
                            <i class="fas fa-search-plus text-amber-500"></i>
                        </div>
                        <span>{{ __('Audit Singkat Bisnis') }}</span>
                    </li>
                    <li class="flex items-center gap-4 text-sm text-bgDark1/30 dark:text-white/30">
                        <div class="w-8 h-8 rounded-lg bg-black/5 dark:bg-white/5 flex items-center justify-center shrink-0">
                            <i class="fas fa-times-circle"></i>
                        </div>
                        <span class="line-through">{{ __('Full Curriculum') }}</span>
                    </li>
                </ul>

                <a href="https://wa.me/628112663637?text=Halo+AiWhat,+saya+ingin+klaim+sesi+Online+Starter+Free+30+menit" target="_blank" class="w-full py-4 rounded-xl border border-bgDark1/10 dark:border-white/10 text-bgDark1 dark:text-white font-bold hover:bg-black/5 dark:hover:bg-white/5 text-center transition-all">
                    {{ __('Klaim Sesi Gratis') }}
                </a>
            </div>

            <!-- Online Professional (Most Popular) -->
            <div class="p-10 flex flex-col rounded-3xl border border-amber-500/50 bg-amber-50 dark:bg-[#1a1a1a] scale-105 shadow-2xl z-10 fade-in relative overflow-hidden">
                <div class="absolute top-4 right-4 bg-amber-500 text-white text-[10px] font-black px-3 py-1 rounded-full uppercase tracking-tighter">
                    {{ __('Most Popular') }}
                </div>
                <div class="mb-8">
                    <h3 class="text-xl font-bold text-bgDark1 dark:text-white mb-2">{{ __('Online Professional') }}</h3>
                    <div class="flex items-baseline gap-1">
                        <span class="text-4xl font-black text-amber-500">{{ __('Live') }}</span>
                    </div>
                    <p class="text-bgDark1/40 dark:text-white/40 text-[10px] mt-2 uppercase tracking-widest font-bold">{{ __('Deep-Dive Mentoring') }}</p>
                </div>
                
                <ul class="space-y-5 mb-10 flex-grow">
                    <li class="flex items-center gap-4 text-sm text-bgDark1 dark:text-white">
                        <div class="w-8 h-8 rounded-lg bg-amber-500/20 flex items-center justify-center shrink-0">
                            <i class="fas fa-graduation-cap text-amber-500"></i>
                        </div>
                        <span class="font-bold">{{ __('Kurikulum Lengkap (Full)') }}</span>
                    </li>
                    <li class="flex items-center gap-4 text-sm text-bgDark1/80 dark:text-white/90">
                        <div class="w-8 h-8 rounded-lg bg-amber-500/20 flex items-center justify-center shrink-0">
                            <i class="fas fa-video text-amber-500"></i>
                        </div>
                        <span>{{ __('Zoom / Google Meet') }}</span>
                    </li>
                    <li class="flex items-center gap-4 text-sm text-bgDark1/80 dark:text-white/90">
                        <div class="w-8 h-8 rounded-lg bg-amber-500/20 flex items-center justify-center shrink-0">
                            <i class="fas fa-comments text-amber-500"></i>
                        </div>
                        <span>{{ __('Sesi Tanya Jawab Intensif') }}</span>
                    </li>
                    <li class="flex items-center gap-4 text-sm text-bgDark1/80 dark:text-white/90">
                        <div class="w-8 h-8 rounded-lg bg-amber-500/20 flex items-center justify-center shrink-0">
                            <i class="fas fa-sync-alt text-amber-500"></i>
                        </div>
                        <span>{{ __('Gratis Update Materi') }}</span>
                    </li>
                </ul>

                <a href="https://wa.me/628112663637?text=Halo+AiWhat,+saya+tertarik+paket+Online+Professional+Training" target="_blank" class="contained-button w-full h-14 text-sm font-bold shadow-lg shadow-amber-500/20">
                    {{ __('Daftar Sekarang') }}
                </a>
            </div>

            <!-- Offline Enterprise (Best Value) -->
            <div class="p-10 flex flex-col rounded-3xl border border-gray-200 dark:border-white/10 bg-white dark:bg-[#111111] hover:border-blue-500/30 transition-all duration-500 fade-in relative overflow-hidden shadow-xl dark:shadow-2xl">
                <div class="mb-8">
                    <h3 class="text-xl font-bold text-bgDark1 dark:text-white mb-2">{{ __('Offline Enterprise') }}</h3>
                    <div class="flex items-baseline gap-1">
                        <span class="text-4xl font-black text-blue-500">{{ __('In-House') }}</span>
                    </div>
                    <p class="text-bgDark1/40 dark:text-white/40 text-[10px] mt-2 uppercase tracking-widest font-bold">{{ __('Customized Solutions') }}</p>
                </div>
                
                <ul class="space-y-5 mb-10 flex-grow">
                    <li class="flex items-center gap-4 text-sm text-bgDark1/70 dark:text-white/80">
                        <div class="w-8 h-8 rounded-lg bg-blue-500/10 flex items-center justify-center shrink-0">
                            <i class="fas fa-building text-blue-500"></i>
                        </div>
                        <span class="font-bold">{{ __('Di Kantor Klien (On-Site)') }}</span>
                    </li>
                    <li class="flex items-center gap-4 text-sm text-bgDark1/70 dark:text-white/80">
                        <div class="w-8 h-8 rounded-lg bg-blue-500/10 flex items-center justify-center shrink-0">
                            <i class="fas fa-users-gear text-blue-500"></i>
                        </div>
                        <span>{{ __('Training Seluruh Staf') }}</span>
                    </li>
                    <li class="flex items-center gap-4 text-sm text-bgDark1/70 dark:text-white/80">
                        <div class="w-8 h-8 rounded-lg bg-blue-500/10 flex items-center justify-center shrink-0">
                            <i class="fas fa-sliders text-blue-500"></i>
                        </div>
                        <span>{{ __('Materi Sesuai Kebutuhan') }}</span>
                    </li>
                    <li class="flex items-center gap-4 text-sm text-bgDark1/70 dark:text-white/80">
                        <div class="w-8 h-8 rounded-lg bg-blue-500/10 flex items-center justify-center shrink-0">
                            <i class="fas fa-handshake text-blue-500"></i>
                        </div>
                        <span>{{ __('Pendampingan Eksekusi') }}</span>
                    </li>
                </ul>

                <a href="https://wa.me/628112663637?text=Halo+AiWhat,+saya+ingin+tanya+estimasi+biaya+untuk+Offline+In-House+Training" target="_blank" class="w-full py-4 rounded-xl border border-bgDark1/10 dark:border-white/10 text-bgDark1 dark:text-white font-bold hover:bg-blue-500/10 hover:border-blue-500/30 text-center transition-all">
                    {{ __('Hubungi Kami (Quotation)') }}
                </a>
            </div>
        </div>
    </div>
</section>

<!-- Final CTA -->
<section class="py-16 border-t border-white/5">
    <div class="content-container text-center fade-in">
        <h2 class="text-4xl md:text-5xl font-black mb-8">{{ __('Siap Mengambil Kendali Bisnis Anda?') }}</h2>
        <p class="text-secondaryText text-xl mb-12 max-w-2xl mx-auto">{{ __('Jangan biarkan bisnis Anda tertinggal. Mulai transformasi digital Anda bersama AiWhat Academy hari ini.') }}</p>
        <a href="https://wa.me/628112663637?text=Halo+AiWhat,+saya+ingin+tanya+jadwal+pelatihan+terdekat" target="_blank" class="contained-button h-20 px-16 text-2xl font-bold btn-glow">
            {{ __('Tanya Jadwal Pelatihan') }}
        </a>
    </div>
</section>
@endsection
