@extends('layouts.master')
@section('title', 'Apa itu Nomor Dikecualikan (Excluded Numbers) di WhatsApp Marketing - AiWhat')
@section('meta_description', '')
@section('meta_keywords', 'nomor dikecualikan, excluded numbers, whatsapp automation, aiwhat.in')
@section('og_image')
{{ url('/') }}/assets/img/blog/fungsi-nomor-dikecualikan-whatsapp.png
@endsection

@section('schema_markup')
<script type="application/ld+json">
{
  "@context": "https://schema.org",
  "@type": "Article",
  "headline": "Apa itu Nomor Dikecualikan (Excluded Numbers) di WhatsApp Marketing - AiWhat",
  "description": "",
  "image": "{{ url('/') }}/assets/img/blog/fungsi-nomor-dikecualikan-whatsapp.png",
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
                    Fitur Nomor Dikecualikan: Jaga Profesionalisme Tanpa Mengganggu Orang Terdekat
                </h1>
                <p class="text-secondaryText text-lg md:text-xl">
                    Otomasi sangat bagus untuk bisnis, tetapi tentu Anda tidak ingin istri, suami, keluarga besar, atau atasan
            Anda menerima balasan bot otomatis saat mereka mengirimi pesan pribadi kepada Anda. Inilah mengapa fitur
            **Nomor Dikecualikan** sangat krusial.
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
            <img src="{{ url('/') }}/assets/img/blog/fungsi-nomor-dikecualikan-whatsapp.png" alt="Nomor Dikecualikan"
                class="img-fluid rounded-5 shadow-lg"
                style="max-height: 550px; width: 100%; object-fit: cover; border: 8px solid white;">
        </div>

        <p class="lead">
            Otomasi sangat bagus untuk bisnis, tetapi tentu Anda tidak ingin istri, suami, keluarga besar, atau atasan
            Anda menerima balasan bot otomatis saat mereka mengirimi pesan pribadi kepada Anda. Inilah mengapa fitur
            **Nomor Dikecualikan** sangat krusial.
        </p>

        <div class="content-card">
            <h2>Apa itu Nomor Dikecualikan?</h2>
            <p>Fitur ini memungkinkan Anda untuk memasukkan daftar nomor telepon tertentu yang tidak akan pernah
                direspon oleh AI atau sistem otomasi AiWhat. Dengan kata lain, nomor-nomor dalam daftar ini akan tetap
                Anda layani secara manual seperti biasa.</p>

            <h3>Kegunaan Utama Fitur Ini:</h3>

            <h3>1. Menjaga Kehangatan Keluarga</h3>
            <p>Anda tentu tidak ingin saat ibu Anda mengirim pesan <i>"Nak, lagi apa?"</i>, AI Anda malah menjawab
                <i>"Terima
                    kasih telah menghubungi SonyCRM, ada yang bisa kami bantu?"</i>. Fitur ini memastikan hal tersebut
                tidak
                terjadi.
            </p>

            <div class="highlight-box">
                <strong>💡 Tips Profesional:</strong> Masukkan nomor keluarga, sahabat dekat, dan rekan kerja internal
                ke dalam daftar pengecualian agar interaksi dengan mereka tetap manusiawi.
            </div>

            <h3>2. Menghindari Salah Paham dengan Atasan</h3>
            <p>Bagi Anda yang menggunakan nomor pribadi untuk bisnis, fitur ini sangat membantu agar atasan atau rekan
                kantor tidak merasa sedang berbicara dengan robot saat menghubungi Anda.</p>

            <h3>3. Fokus pada Pelanggan Baru</h3>
            <p>Anda bisa mengecualikan nomor-nomor database lama yang sudah tidak aktif atau nomor yang memang tidak
                ingin Anda prospek, sehingga sistem AI Anda bisa lebih fokus melayani chat yang benar-benar berpotensi
                closing.</p>

            <h3>Cara Setting yang Sangat Mudah</h3>
            <p>Di dashboard AiWhat, Anda cukup masuk ke pengaturan device dan klik tombol <b>Nomor Dikecualikan</b>.
                Anda
                bisa mengetikkan nomor secara manual atau memilih berdasarkan kategori kontak yang sudah ada. Sangat
                fleksibel!</p>
        </div>

        <div class="cta-box">
            <h3>Ingin Otomasi yang Tetap Terkontrol?</h3>
            <p style="font-size: 1.1rem; opacity: 0.8;">Atur pengecualian nomor Anda sekarang dan jalankan otomasi
                dengan tenang.</p>
            <a href="https://aiwhat.in/register" class="btn-cta">MULAI COBA GRATIS SEKARANG</a>
        </div>

        <div class="footer-text">
            © 2026 AiWhat.in - Solusi Otomasi WhatsApp Terbaik di Indonesia.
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
