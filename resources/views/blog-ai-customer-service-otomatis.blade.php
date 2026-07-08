@extends('layouts.master')
@section('title', 'Customer Service 24/7 Tanpa Lelah: Bagaimana AI Mengubah Cara Bisnis Menyapa Pelanggan - AiWhat')
@section('meta_description', 'Tingkatkan efisiensi layanan pelanggan Anda dengan teknologi AI dari AiWhat. Respon instan 24/7 untuk kepuasan pelanggan maksimal.')
@section('meta_keywords', 'ai customer service, otomasi cs, chatbot pintar, aiwhat.in')
@section('og_image')
{{ url('/') }}/assets/img/blog/ai-customer-service-otomatis.png
@endsection

@section('schema_markup')
<script type="application/ld+json">
{
  "@context": "https://schema.org",
  "@type": "Article",
  "headline": "Customer Service 24/7 Tanpa Lelah: Bagaimana AI Mengubah Cara Bisnis Menyapa Pelanggan - AiWhat",
  "description": "Tingkatkan efisiensi layanan pelanggan Anda dengan teknologi AI dari AiWhat. Respon instan 24/7 untuk kepuasan pelanggan maksimal.",
  "image": "{{ url('/') }}/assets/img/blog/ai-customer-service-otomatis.png",
  "author": {
    "@type": "Organization",
    "name": "AiWhat"
  },
  "publisher": {
    "@type": "Organization",
    "name": "AiWhat",
    "logo": {
      "@type": "ImageObject",
      "url": "{{ asset('assets/img/new-logo-aiwhat.png') }}"
    }
  }
}
</script>
@endsection

@section('content')
<div class="pt-32 pb-20 bg-white dark:bg-bgDark2 transition-colors duration-300">
    <div class="content-container">
        <div class="max-w-4xl mx-auto">
            <!-- Header -->
            <div class="text-center mb-12">
                <a href="{{ url('/blog') }}" class="inline-flex items-center gap-2 text-primaryColor font-bold text-sm mb-6 hover:gap-3 transition-all">
                    <i class="fas fa-arrow-left"></i> Kembali ke Blog
                </a>
                <h1 class="text-3xl md:text-5xl font-black mb-6 text-bgDark1 dark:text-white leading-tight">
                    Customer Service 24/7 Tanpa Lelah: Bagaimana AI Mengubah Cara Bisnis Menyapa Pelanggan
                </h1>
                <p class="text-secondaryText text-lg md:text-xl">
                    Di dunia digital yang serba cepat, kecepatan adalah mata uang baru. Kehilangan satu chat karena lambat membalas bisa berarti kehilangan satu transaksi potensial. AI hadir untuk membereskan masalah ini.
                </p>
            </div>

            <!-- Content -->
            <div class="prose prose-lg dark:prose-invert max-w-none">
                <style>
                    /* Tailwind Prose Overrides for Blog */
                    .prose img { border-radius: 1rem; box-shadow: 0 10px 30px rgba(0,0,0,0.1); width: 100%; object-fit: cover; margin-bottom: 2rem; }
                    .prose h2 { color: var(--tw-prose-headings); font-weight: 800; font-size: 1.8rem; margin-top: 3rem; margin-bottom: 1.5rem; }
                    .prose h3 { color: var(--tw-prose-headings); font-weight: 700; font-size: 1.4rem; }
                    .prose p { color: var(--tw-prose-body); line-height: 1.8; text-align: justify; margin-bottom: 1.5rem; }
                    .prose ul, .prose ol { margin-bottom: 1.5rem; }
                    .prose li { margin-bottom: 0.5rem; }
                    .highlight-box { background: rgba(251, 191, 36, 0.1); border-left: 4px solid #fbbf24; padding: 1.5rem; border-radius: 0.5rem; margin: 2rem 0; }
                    .highlight-box h5 { color: #d97706; font-weight: 700; margin-bottom: 0.5rem; font-size: 1.1rem; }
                    .highlight-box p { margin: 0; font-size: 0.95rem; text-align: left; }
                    .card.bg-light { background: rgba(255, 255, 255, 0.05); border: 1px solid rgba(255,255,255,0.1); padding: 2rem; border-radius: 1rem; margin-top: 3rem; }
                    .light .card.bg-light { background: #f8fafc; border: 1px solid #e2e8f0; }
                    .card.bg-light h5 { color: #6366f1; font-weight: 700; margin-bottom: 1rem; font-size: 1.25rem; }
                </style>
                
        <div class="text-center mb-5">
            <img src="{{ url('/') }}/assets/img/blog/ai-customer-service-otomatis.png" alt="AI Customer Service" class="img-fluid rounded-5 shadow-lg" style="max-height: 550px; width: 100%; object-fit: cover; border: 8px solid white;">
        </div>
        
        <p class="lead">
            Di dunia digital yang serba cepat, kecepatan adalah mata uang baru. Kehilangan satu chat karena lambat membalas bisa berarti kehilangan satu transaksi potensial. AI hadir untuk membereskan masalah ini.
        </p>

        <div class="content-card">
            <h2>Masa Depan Layanan Pelanggan</h2>
            <p>Gunakan teknologi AI di AiWhat.in untuk memberikan pengalaman layanan yang cerdas, cepat, dan selalu tersedia tanpa perlu menggaji tim admin tambahan untuk shift malam.</p>
            
            <h3>1. Respons Instan Tanpa Menunggu</h3>
            <p>AI tidak kenal lelah atau mengantuk. Begitu pelanggan menyapa, AI langsung memberikan jawaban yang akurat berdasarkan database pengetahuan bisnis Anda.</p>

            <a href="https://abce.in" target="_blank" class="ad-banner">
                <img src="{{ url('/') }}/assets/img/blog/abcein-ad-banner.png" class="ad-image" alt="abce.in Ad">
                <div class="ad-body">
                    <div class="ad-title">Otomasi Absensi Instan ke WhatsApp</div>
                    <div class="ad-desc">Permudah monitoring kehadiran staf atau siswa dengan notifikasi otomatis langsung ke WhatsApp wali atau manajer lewat abce.in.</div>
                    <div class="btn-ad btn-ad-abce">Cek Fitur abce.in</div>
                </div>
            </a>
            
            <h3>2. Memahami Kalimat Alami (Natural Language)</h3>
            <p>Lupakan bot kaku yang hanya bisa menjawab berdasarkan angka. AI kami mampu bercakap-cakap seperti manusia dan memahami maksud pelanggan dengan baik.</p>

            <div class="highlight-box">
                <strong>💡 Inovasi AI:</strong> Menggabungkan efisiensi sistem automasi dengan kenyamanan interaksi layaknya berbicara dengan asisten pribadi yang ramah.
            </div>

            <h3>3. Skalabilitas Tanpa Batas</h3>
            <p>Berapa pun banyaknya pesan yang masuk secara bersamaan, AI tetap mampu melayani setiap pelanggan dengan kualitas yang konsisten.</p>

            <a href="https://sirut.in" target="_blank" class="ad-banner">
                <img src="{{ url('/') }}/assets/img/blog/sirutin-ad-banner.png" class="ad-image" alt="Sirutin Ad">
                <div class="ad-body">
                    <div class="ad-title">Efisienkan Administrasi RT/RW Anda</div>
                    <div class="ad-desc">Software gratis untuk manajemen warga yang lebih modern. Dari iuran hingga pengumuman, semua jadi satu pintu di SISRUTIN.</div>
                    <div class="btn-ad">Daftar Sirutin Gratis</div>
                </div>
            </a>

            <h3>4. Admin Fokus pada Closing Eksklusif</h3>
            <p>Bebaskan tim admin Anda dari pertanyaan berulang seperti "harga berapa?" atau "alamatnya di mana?", sehingga mereka bisa fokus pada negosiasi besar.</p>

            <h3>5. Hemat Biaya Secara Signifikan</h3>
            <p>Investasi pada teknologi automasi AI jauh lebih efisien jangka panjang dibandingkan terus-menerus menambah jumlah staf layanan pelanggan manual.</p>
        </div>

        <div class="cta-box">
            <h3>Ingin Lihat Langsung AI Ini Bekerja?</h3>
            <p style="font-size: 1.1rem; opacity: 0.8;">Ikuti sesi Zoom kami sore ini untuk melihat demo eksklusif fitur AI terbaru di AiWhat.</p>
            <a href="https://us05web.zoom.us/j/88590207794?pwd=fz89ixWa5bYKaz6KOTbiv1ZRTsrHqd.1" class="btn-cta">KLIK UNTUK JOIN SESI ZOOM</a>
        </div>

        <div class="footer-text">
            © 2026 AiWhat.in - Solusi Masa Depan Bisnis & Layanan Digital Anda.
        </div>
    
            </div>
            
            <!-- Call to Action -->
            <div class="mt-16 p-8 bg-gradient-to-br from-primaryColor/20 to-blue-500/20 rounded-2xl border border-white/10 text-center fade-in">
                <h3 class="text-2xl font-bold mb-4 text-bgDark1 dark:text-white">Siap Mengotomasi Bisnis Anda?</h3>
                <p class="text-secondaryText mb-6">Mulai gunakan Ekosistem AiWhat hari ini dan nikmati kemudahan mengelola ratusan prospek secara otomatis.</p>
                <div class="flex flex-col sm:flex-row gap-4 justify-center">
                    <a href="https://aiwhat.in/register" class="contained-button h-12 px-8 text-sm">Coba Gratis Sekarang</a>
                    <a href="{{ url('/aiwhat-crm') }}" class="outlined-button h-12 px-8 text-sm">Pelajari AiWhat CRM</a>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
