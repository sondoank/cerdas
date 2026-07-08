@extends('layouts.solution')

@section('title', __('Jasa WA Blast Terima Jadi - Official Meta API'))
@section('meta_description', __('Layanan managed service WA Blast melalui jalur resmi Meta API. Kami bantu eksekusi broadcast massal Anda dengan aman, profesional, dan laporan realtime.'))
@section('meta_keywords', 'Jasa WA Blast Official, WhatsApp Broadcast API, Meta API WhatsApp, Jasa Blast WA Terima Jadi, Marketing WhatsApp Profesional')

@section('content')
<!-- Hero Section -->
<section class="relative pt-24 pb-12 overflow-hidden section-glow-pink">
    <div class="content-container relative z-10">
        <div class="grid md:grid-cols-2 gap-16 items-center">
            <div class="fade-in">
                <div class="inline-flex items-center gap-2 bg-pink-500/10 border border-pink-500/20 px-4 py-2 rounded-full mb-6">
                    <span class="text-[10px] font-bold tracking-widest uppercase text-pink-500">{{ __('Jasa Managed Service') }}</span>
                </div>
                <h1 class="text-5xl md:text-7xl font-black mb-8 leading-tight">
                    {{ __('WA Blast') }} <br/>
                    <span class="text-pink-500">{{ __('Terima Jadi') }}</span>
                </h1>
                <p class="text-secondaryText text-xl leading-relaxed mb-10">
                    {{ __('Tak perlu pusing teknis. Cukup siapkan database & materi promo, biar tim ahli kami yang eksekusi broadcast massal Anda melalui jalur resmi Meta API. Aman, Anti-Blokir, dan Profesional.') }}
                </p>
                <div class="flex flex-wrap gap-4">
                    <a href="https://wa.me/628112663637?text=Halo+Admin+AiWhat,+saya+ingin+order+Jasa+WA+Blast+Terima+Jadi.+Berikut+detailnya:%0A%0A-+Nama+Bisnis:%0A-+Estimasi+Jumlah+Blast:%0A-+Tujuan+Promo:%0A%0AMohon+dibantu+perhitungannya+ya." class="contained-button h-16 px-12 text-lg font-bold btn-glow bg-pink-600 border-pink-500">
                        {{ __('Kirim Materi & Kami Blast') }}
                    </a>
                </div>
                <div class="flex flex-wrap items-center gap-6 mt-6 opacity-60">
                    <span class="text-[11px] font-bold uppercase tracking-widest text-pink-500 flex items-center gap-2">
                        <i class="fas fa-shield-check"></i> {{ __('Garansi Anti-Blokir') }}
                    </span>
                    <span class="text-[11px] font-bold uppercase tracking-widest text-pink-500 flex items-center gap-2">
                        <i class="fas fa-check-double"></i> {{ __('Jalur Resmi Meta API') }}
                    </span>
                    <span class="text-[11px] font-bold uppercase tracking-widest text-pink-500 flex items-center gap-2">
                        <i class="fas fa-file-chart-line"></i> {{ __('Laporan Real-time') }}
                    </span>
                </div>
            </div>
            <div class="relative fade-in">
                <div class="relative rounded-[2.5rem] overflow-hidden border border-white/10 shadow-2xl z-10 transform md:rotate-2 hover:rotate-0 transition-all duration-700">
                    <img src="{{ asset('images/previews/wa-blast-hero.webp') }}" alt="Official WA Blast Managed Service" class="w-full">
                </div>
                <div class="absolute -bottom-6 -left-6 bg-bgDark2 border border-white/10 p-6 rounded-2xl shadow-2xl z-20 fade-in delay-300">
                    <div class="flex items-center gap-4">
                        <div class="w-12 h-12 bg-green-500/20 rounded-full flex items-center justify-center">
                            <i class="fas fa-check text-green-500"></i>
                        </div>
                        <div>
                            <p class="text-xs text-secondaryText uppercase tracking-widest font-bold">{{ __('Status') }}</p>
                            <p class="text-lg font-bold text-white">{{ __('Blast Terkirim!') }}</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- 3 Simple Steps -->
<section class="py-16 border-t border-white/5">
    <div class="content-container">
        <div class="text-center mb-16">
            <h2 class="text-3xl md:text-5xl font-black mb-6">{{ __('Hanya 3 Langkah, Sisanya Tugas Kami') }}</h2>
            <p class="text-secondaryText max-w-2xl mx-auto">{{ __('Kami mengerti Anda sibuk mengurus bisnis. Inilah cara kerja layanan "Terima Jadi" kami.') }}</p>
        </div>
        
        <div class="grid md:grid-cols-3 gap-12">
            <div class="text-center fade-in">
                <div class="w-20 h-20 bg-pink-500/10 rounded-3xl flex items-center justify-center mx-auto mb-8 border border-pink-500/20">
                    <span class="text-3xl font-black text-pink-500">01</span>
                </div>
                <h4 class="text-xl font-bold mb-4">{{ __('Kirim Materi & Data') }}</h4>
                <p class="text-secondaryText text-sm leading-relaxed">{{ __('Anda cukup mengirimkan database nomor (Excel) dan materi promo (Teks/Gambar).') }}</p>
            </div>
            <div class="text-center fade-in delay-100">
                <div class="w-20 h-20 bg-pink-500 border border-pink-500/50 rounded-3xl flex items-center justify-center mx-auto mb-8 shadow-[0_0_30px_rgba(236,72,153,0.3)]">
                    <span class="text-3xl font-black text-white">02</span>
                </div>
                <h4 class="text-xl font-bold mb-4">{{ __('Eksekusi Broadcast') }}</h4>
                <p class="text-secondaryText text-sm leading-relaxed">{{ __('Tim kami melakukan setup dan pengiriman melalui Official Meta API untuk memastikan pesan sampai.') }}</p>
            </div>
            <div class="text-center fade-in delay-200">
                <div class="w-20 h-20 bg-pink-500/10 rounded-3xl flex items-center justify-center mx-auto mb-8 border border-pink-500/20">
                    <span class="text-3xl font-black text-pink-500">03</span>
                </div>
                <h4 class="text-xl font-bold mb-4">{{ __('Terima Laporan Beres') }}</h4>
                <p class="text-secondaryText text-sm leading-relaxed">{{ __('Kami kirimkan laporan lengkap jumlah pesan yang terkirim dan terbaca secara real-time.') }}</p>
            </div>
        </div>
    </div>
</section>

<!-- Features Grid -->
<section class="py-24 bg-bgDark1/50 relative overflow-hidden">
    <div class="content-container">
        <div class="grid md:grid-cols-3 gap-8">
            <div class="card-premium p-10 fade-in border-pink-500/20">
                <i class="fas fa-certificate text-pink-500 text-3xl mb-6"></i>
                <h3 class="text-xl font-bold mb-4">{{ __('Tanpa Scan QR Code') }}</h3>
                <p class="text-sm text-secondaryText leading-relaxed">
                    {{ __('Anda tidak perlu scan QR atau menyambungkan nomor pribadi. Kami menggunakan infrastruktur nomor resmi AiWhat sehingga nomor Anda 100% aman.') }}
                </p>
            </div>
            <div class="card-premium p-10 fade-in delay-100 border-pink-500/20">
                <i class="fas fa-shield-virus text-pink-500 text-3xl mb-6"></i>
                <h3 class="text-xl font-bold mb-4">{{ __('Garansi Anti-Blokir') }}</h3>
                <p class="text-sm text-secondaryText leading-relaxed">
                    {{ __('Menggunakan jalur resmi WhatsApp Business API (Meta). Pesan Anda legal dan memiliki prioritas pengiriman tertinggi.') }}
                </p>
            </div>
            <div class="card-premium p-10 fade-in delay-200 border-pink-500/20">
                <i class="fas fa-desktop text-pink-500 text-3xl mb-6"></i>
                <h3 class="text-xl font-bold mb-4">{{ __('Live Dashboard & Chat') }}</h3>
                <p class="text-sm text-secondaryText leading-relaxed">
                    {{ __('Dapatkan akses ke portal.aiwhat.in untuk memantau pesan secara real-time. Anda bahkan bisa membalas chat pelanggan langsung dari dashboard kami!') }}
                </p>
            </div>
        </div>
    </div>
</section>

<!-- Comparison: Ribet vs Beres -->
<section class="py-16 border-t border-white/5 relative overflow-hidden">
    <!-- Subtle Background Glow for the Section -->
    <div class="absolute top-1/2 left-1/2 -translate-x-1/2 -translate-y-1/2 w-[600px] h-[600px] bg-pink-500/5 blur-[120px] rounded-full pointer-events-none"></div>

    <div class="content-container relative z-10">
        <div class="text-center mb-20 fade-in">
            <h2 class="text-4xl md:text-5xl font-black mb-6 tracking-tight">{{ __('Solusi Pintar Bisnis Anda') }}</h2>
            <p class="text-secondaryText text-lg max-w-2xl mx-auto">{{ __('Bandingkan betapa jauh lebih mudah dan efisiennya menggunakan Jasa Managed Service kami.') }}</p>
        </div>

        <div class="grid md:grid-cols-2 gap-0 border border-white/10 rounded-[3rem] overflow-hidden bg-white/[0.01] backdrop-blur-sm fade-in shadow-2xl">
            <!-- Left: Kelola Sendiri -->
            <div class="p-12 md:p-16 border-b md:border-b-0 md:border-r border-white/10 bg-white/[0.01]">
                <div class="flex items-center gap-5 mb-14">
                    <div class="w-14 h-14 bg-white/5 rounded-2xl flex items-center justify-center border border-white/5">
                        <i class="fas fa-times text-gray-500 text-xl"></i>
                    </div>
                    <div>
                        <p class="text-xs font-bold uppercase tracking-widest text-gray-500 mb-1">{{ __('Tradisional') }}</p>
                        <h4 class="text-2xl font-bold text-gray-400">{{ __('Kelola Sendiri') }}</h4>
                    </div>
                </div>

                <div class="space-y-6">
                    <div class="flex items-start gap-6 group">
                        <div class="w-10 h-10 rounded-full bg-white/5 flex items-center justify-center flex-shrink-0 border border-white/5 group-hover:bg-red-500/10 transition-colors">
                            <i class="fas fa-minus text-gray-600 text-xs group-hover:text-red-500"></i>
                        </div>
                        <p class="text-secondaryText leading-relaxed pt-1">{{ __('Biaya langganan aplikasi & sewa server bulanan yang mahal.') }}</p>
                    </div>
                    <div class="flex items-start gap-6 group">
                        <div class="w-10 h-10 rounded-full bg-white/5 flex items-center justify-center flex-shrink-0 border border-white/5 group-hover:bg-red-500/10 transition-colors">
                            <i class="fas fa-minus text-gray-600 text-xs group-hover:text-red-500"></i>
                        </div>
                        <p class="text-secondaryText leading-relaxed pt-1">{{ __('Ribet dengan urusan teknis IT, Setup API & Webhook sendiri.') }}</p>
                    </div>
                    <div class="flex items-start gap-6 group">
                        <div class="w-10 h-10 rounded-full bg-white/5 flex items-center justify-center flex-shrink-0 border border-white/5 group-hover:bg-red-500/10 transition-colors">
                            <i class="fas fa-minus text-gray-600 text-xs group-hover:text-red-500"></i>
                        </div>
                        <p class="text-secondaryText leading-relaxed pt-1">{{ __('Wajib scan QR berkala & HP harus stand-by online 24 jam.') }}</p>
                    </div>
                    <div class="flex items-start gap-6 group">
                        <div class="w-10 h-10 rounded-full bg-white/5 flex items-center justify-center flex-shrink-0 border border-white/5 group-hover:bg-red-500/10 transition-colors">
                            <i class="fas fa-minus text-gray-600 text-xs group-hover:text-red-500"></i>
                        </div>
                        <p class="text-secondaryText leading-relaxed pt-1">{{ __('Resiko nomor utama diblokir permanen karena aktivitas blast.') }}</p>
                    </div>
                </div>
            </div>

            <!-- Right: Jasa AiWhat -->
            <div class="p-12 md:p-16 bg-pink-500/[0.03] relative">
                <!-- Premium Badge Inside -->
                <div class="absolute top-8 right-8 flex items-center gap-2 bg-pink-500/20 border border-pink-500/30 px-4 py-2 rounded-full">
                    <div class="w-2 h-2 bg-pink-500 rounded-full animate-pulse"></div>
                    <span class="text-[10px] font-black uppercase tracking-widest text-pink-500">{{ __('Recommended') }}</span>
                </div>

                <div class="flex items-center gap-5 mb-14">
                    <div class="w-14 h-14 bg-pink-500/20 rounded-2xl flex items-center justify-center border border-pink-500/30 shadow-[0_0_20px_rgba(236,72,153,0.2)]">
                        <i class="fas fa-check text-pink-500 text-xl"></i>
                    </div>
                    <div>
                        <p class="text-xs font-bold uppercase tracking-widest text-pink-500 mb-1">{{ __('Modern Solution') }}</p>
                        <h4 class="text-2xl font-bold text-white">{{ __('Jasa AiWhat (Terima Jadi)') }}</h4>
                    </div>
                </div>

                <div class="space-y-6">
                    <div class="flex items-start gap-6 group">
                        <div class="w-10 h-10 rounded-full bg-pink-500/20 flex items-center justify-center flex-shrink-0 border border-pink-500/30 shadow-[0_0_15px_rgba(236,72,153,0.1)]">
                            <i class="fas fa-plus text-pink-500 text-xs"></i>
                        </div>
                        <p class="text-white font-medium leading-relaxed pt-1">{{ __('Tanpa biaya langganan. Hanya bayar per-campaign saat dibutuhkan.') }}</p>
                    </div>
                    <div class="flex items-start gap-6 group">
                        <div class="w-10 h-10 rounded-full bg-pink-500/20 flex items-center justify-center flex-shrink-0 border border-pink-500/30 shadow-[0_0_15px_rgba(236,72,153,0.1)]">
                            <i class="fas fa-plus text-pink-500 text-xs"></i>
                        </div>
                        <p class="text-white font-medium leading-relaxed pt-1">{{ __('Zero Effort. Kirim materi & database, kami yang eksekusi semuanya.') }}</p>
                    </div>
                    <div class="flex items-start gap-6 group">
                        <div class="w-10 h-10 rounded-full bg-pink-500/20 flex items-center justify-center flex-shrink-0 border border-pink-500/30 shadow-[0_0_15px_rgba(236,72,153,0.1)]">
                            <i class="fas fa-plus text-pink-500 text-xs"></i>
                        </div>
                        <p class="text-white font-medium leading-relaxed pt-1">{{ __('Tanpa Scan QR. Menggunakan infrastruktur nomor kami (Nomor Anda Aman).') }}</p>
                    </div>
                    <div class="flex items-start gap-6 group">
                        <div class="w-10 h-10 rounded-full bg-pink-500/20 flex items-center justify-center flex-shrink-0 border border-pink-500/30 shadow-[0_0_15px_rgba(236,72,153,0.1)]">
                            <i class="fas fa-plus text-pink-500 text-xs"></i>
                        </div>
                        <p class="text-white font-medium leading-relaxed pt-1">{{ __('Live Chat Dashboard. Pantau & balas balasan pelanggan langsung di portal.') }}</p>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- FAQ Section -->
<section class="py-16 bg-bgDark1/30">
    <div class="content-container">
        <div class="text-center mb-12">
            <h2 class="text-3xl md:text-5xl font-black mb-6">{{ __('Pertanyaan Yang Sering Diajukan') }}</h2>
        </div>

        <div class="max-w-3xl mx-auto space-y-4">
            <!-- 1. Identitas (Pakai Nomor Siapa?) -->
            <div class="card-premium overflow-hidden border-white/5 transition-all duration-300">
                <button onclick="toggleFaq(this)" class="w-full p-6 text-left flex justify-between items-center group">
                    <span class="font-bold text-pink-500">{{ __('Q: Apakah saya harus menggunakan nomor WhatsApp saya sendiri?') }}</span>
                    <i class="fas fa-chevron-down text-secondaryText group-hover:text-pink-500 transition-transform duration-300"></i>
                </button>
                <div class="faq-answer hidden p-6 pt-0 border-t border-white/5">
                    <p class="text-sm text-secondaryText leading-relaxed">
                        {{ __('Tidak perlu. Kami menyediakan infrastruktur nomor resmi untuk mengirimkan pesan Anda. Anda tidak perlu scan QR, tidak perlu setup aplikasi, dan tidak perlu menyediakan HP/kartu perdana sendiri. Benar-benar terima jadi.') }}
                    </p>
                </div>
            </div>

            <!-- 2. Keamanan (Resiko Blokir) -->
            <div class="card-premium overflow-hidden border-white/5 transition-all duration-300">
                <button onclick="toggleFaq(this)" class="w-full p-6 text-left flex justify-between items-center group">
                    <span class="font-bold text-pink-500">{{ __('Q: Apakah nomor bisnis utama saya aman dari blokir?') }}</span>
                    <i class="fas fa-chevron-down text-secondaryText group-hover:text-pink-500 transition-transform duration-300"></i>
                </button>
                <div class="faq-answer hidden p-6 pt-0 border-t border-white/5">
                    <p class="text-sm text-secondaryText leading-relaxed">
                        {{ __('100% Aman. Karena aktivitas blast dilakukan melalui nomor kami, nomor bisnis utama Anda tidak akan terdeteksi oleh sistem WhatsApp sebagai pengirim massal. Bisnis Anda tetap berjalan normal tanpa resiko kehilangan nomor utama.') }}
                    </p>
                </div>
            </div>

            <!-- 3. Privasi (Database Aman?) -->
            <div class="card-premium overflow-hidden border-white/5 transition-all duration-300">
                <button onclick="toggleFaq(this)" class="w-full p-6 text-left flex justify-between items-center group">
                    <span class="font-bold text-pink-500">{{ __('Q: Apakah database pelanggan saya dijamin aman?') }}</span>
                    <i class="fas fa-chevron-down text-secondaryText group-hover:text-pink-500 transition-transform duration-300"></i>
                </button>
                <div class="faq-answer hidden p-6 pt-0 border-t border-white/5">
                    <p class="text-sm text-secondaryText leading-relaxed">
                        {{ __('Kami menjamin kerahasiaan data Anda. Database pelanggan yang Anda berikan hanya digunakan untuk kepentingan campaign Anda saat itu juga. Setelah campaign selesai, data akan dihapus dari sistem kami demi keamanan privasi Anda.') }}
                    </p>
                </div>
            </div>

            <!-- 4. Kecepatan (Berapa Lama?) -->
            <div class="card-premium overflow-hidden border-white/5 transition-all duration-300">
                <button onclick="toggleFaq(this)" class="w-full p-6 text-left flex justify-between items-center group">
                    <span class="font-bold text-pink-500">{{ __('Q: Berapa lama proses pengirimannya?') }}</span>
                    <i class="fas fa-chevron-down text-secondaryText group-hover:text-pink-500 transition-transform duration-300"></i>
                </button>
                <div class="faq-answer hidden p-6 pt-0 border-t border-white/5">
                    <p class="text-sm text-secondaryText leading-relaxed">
                        {{ __('Sangat cepat. Begitu materi dan database kami terima & validasi, tim akan langsung melakukan setup. Proses blast biasanya selesai dalam hitungan menit hingga beberapa jam saja tergantung jumlah antrian di sistem Meta.') }}
                    </p>
                </div>
            </div>

            <!-- 5. Bukti (Ada Laporan?) -->
            <div class="card-premium overflow-hidden border-white/5 transition-all duration-300">
                <button onclick="toggleFaq(this)" class="w-full p-6 text-left flex justify-between items-center group">
                    <span class="font-bold text-pink-500">{{ __('Q: Apakah saya akan mendapatkan laporan blast?') }}</span>
                    <i class="fas fa-chevron-down text-secondaryText group-hover:text-pink-500 transition-transform duration-300"></i>
                </button>
                <div class="faq-answer hidden p-6 pt-0 border-t border-white/5">
                    <p class="text-sm text-secondaryText leading-relaxed">
                        {{ __('Tentu. Anda akan menerima laporan lengkap yang menunjukkan status pesan: Terkirim (Delivered) dan Dibaca (Read). Anda bisa memantau efektivitas promosi Anda secara transparan.') }}
                    </p>
                </div>
            </div>

            <!-- 6. Interaksi (Bisa Balas Chat?) -->
            <div class="card-premium overflow-hidden border-white/5 transition-all duration-300">
                <button onclick="toggleFaq(this)" class="w-full p-6 text-left flex justify-between items-center group">
                    <span class="font-bold text-pink-500">{{ __('Q: Bagaimana jika ada calon pembeli yang membalas pesan blast?') }}</span>
                    <i class="fas fa-chevron-down text-secondaryText group-hover:text-pink-500 transition-transform duration-300"></i>
                </button>
                <div class="faq-answer hidden p-6 pt-0 border-t border-white/5">
                    <p class="text-sm text-secondaryText leading-relaxed">
                        {{ __('Ini keunggulan kami! Anda akan diberikan akses ke dashboard portal.aiwhat.in. Di sana, Anda bisa memantau semua balasan pesan secara real-time dan bahkan bisa menjawabnya langsung dari dashboard tersebut. Anda tetap memiliki kontrol penuh atas setiap interaksi pelanggan.') }}
                    </p>
                </div>
            </div>
        </div>
    </div>
</section>

<script>
    function toggleFaq(button) {
        const answer = button.nextElementSibling;
        const icon = button.querySelector('i');
        
        // Toggle hidden class
        if(answer.classList.contains('hidden')) {
            // Close other FAQs first
            document.querySelectorAll('.faq-answer').forEach(item => {
                item.classList.add('hidden');
                item.previousElementSibling.querySelector('i').classList.remove('rotate-180');
            });
            answer.classList.remove('hidden');
            icon.classList.add('rotate-180');
        } else {
            answer.classList.add('hidden');
            icon.classList.remove('rotate-180');
        }
    }
</script>

<!-- Final CTA -->
<section class="py-16 border-t border-white/5">
    <div class="content-container text-center fade-in">
        <h2 class="text-4xl md:text-6xl font-black mb-8">{{ __('Siap Blast Ribuan Pelanggan Sekarang?') }}</h2>
        <p class="text-secondaryText text-xl mb-12 max-w-2xl mx-auto">{{ __('Jangan biarkan database pelanggan Anda menganggur. Aktifkan promosi Anda hari ini tanpa pusing teknis.') }}</p>
        <a href="https://wa.me/628112663637?text=Halo+Admin+AiWhat,+saya+ingin+order+Jasa+WA+Blast+Terima+Jadi.+Berikut+detailnya:%0A%0A-+Nama+Bisnis:%0A-+Estimasi+Jumlah+Blast:%0A-+Tujuan+Promo:%0A%0AMohon+dibantu+perhitungannya+ya." class="contained-button h-20 px-20 text-2xl font-bold btn-glow bg-pink-600 border-pink-500">
            {{ __('Mulai Blast Sekarang') }}
        </a>
        <div class="mt-8 flex justify-center gap-8 opacity-50 grayscale">
            <i class="fab fa-whatsapp text-3xl"></i>
            <i class="fas fa-check-circle text-3xl"></i>
            <i class="fas fa-chart-line text-3xl"></i>
        </div>
    </div>
</section>
@endsection

