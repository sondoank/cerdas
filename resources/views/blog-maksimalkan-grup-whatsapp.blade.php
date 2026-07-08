@extends('layouts.master')
@section('title', 'Maksimalkan Grup WhatsApp: Fitur Scrape & Blast AiWhat - AiWhat')
@section('meta_description', 'Pelajari cara mengoptimalkan grup WhatsApp untuk bisnis Anda. Gunakan fitur Scrape Anggota Grup dan Group Blast dari AiWhat untuk jangkauan lebih luas.')
@section('meta_keywords', 'scrape grup whatsapp, blast grup whatsapp, whatsapp marketing grup, fitur aiwhat, optimasi wa grup')
@section('og_image')
{{ asset('assets/img/blog/whatsapp-group-scrape-feature.png
{{ url('/') }}
@endsection

@section('schema_markup')
<script type="application/ld+json">
{
  "@context": "https://schema.org",
  "@type": "Article",
  "headline": "Maksimalkan Grup WhatsApp: Fitur Scrape & Blast AiWhat - AiWhat",
  "description": "Pelajari cara mengoptimalkan grup WhatsApp untuk bisnis Anda. Gunakan fitur Scrape Anggota Grup dan Group Blast dari AiWhat untuk jangkauan lebih luas.",
  "image": "{{ asset('assets/img/blog/whatsapp-group-scrape-feature.png') }}",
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
                    Maksimalkan Grup WhatsApp dengan AiWhat
                </h1>
                <p class="text-secondaryText text-lg md:text-xl">
                    Strategi Scrape Anggota & Kirim Pesan Massal ke Grup secara Efektif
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
                
        

        <img src="{{ asset('assets/img/blog/whatsapp-group-scrape-feature.png') }}" class="img-fluid rounded-4 mb-5 shadow" alt="WhatsApp Group Scrape and Blast Feature">

        <p class="lead fw-bold">
            Grup WhatsApp adalah tambang emas untuk promosi bisnis, namun mengelolanya secara manual bisa memakan waktu berjam-jam. Bagaimana jika Anda bisa mengambil ribuan nomor dari grup relevan dan mengirim pesan ke puluhan grup sekaligus hanya dalam hitungan menit?
        </p>

        <p>
            Platform **AiWhat** kini menghadirkan solusi cerdas bagi Anda yang ingin mengoptimalkan interaksi di dalam Grup WhatsApp tanpa ribet. Tidak hanya sekadar fitur pelengkap, fungsionalitas grup di AiWhat dirancang untuk membantu Anda menjangkau audiens tertarget secara masif namun tetap profesional.
        </p>

        <h2>1. Fitur Scrape Nomor Anggota Grup</h2>
        <p>
            Pernahkah Anda bergabung di sebuah grup komunitas atau jual-beli dan ingin menyimpan seluruh nomor anggotanya untuk database promosi? Melakukan hal ini satu per satu akan sangat membosankan. Dengan AiWhat, Anda bisa melakukan <span class="highlight-blue">Scrape Anggota Grup</span> secara otomatis.
        </p>

        <div class="step-box">
            <h5><i class="fas fa-cogs me-2"></i> Cara Menggunakan:</h5>
            <ol>
                <li>Masuk ke menu **Device** di dashboard AiWhat.</li>
                <li>Klik tombol **Scan** pada perangkat Anda yang berstatus ONLINE.</li>
                <li>Cari dan klik tombol <span class="fw-bold text-danger">"Scrape Nomor Group"</span>.</li>
                <li>Pilih grup yang ingin Anda ambil datanya, lalu klik Scrape!</li>
            </ol>
            <p class="mb-0 mt-2 small text-muted"><i class="fas fa-info-circle me-1"></i> Anda bisa mendownload hasilnya dalam format <strong>.txt</strong> atau <strong>.csv (Excel)</strong> yang siap digunakan untuk blast.</p>
        </div>

        <h2>2. Pengiriman Pesan ke Grup (Blast/Manual)</h2>
        <p>
            Banyak pengguna mengira fitur **Blast** hanya digunakan untuk mengirim pesan ke nomor pribadi (chat 1-on-1). Padahal, sistem backend AiWhat sangat fleksibel dan tidak membatasi input hanya untuk nomor individu.
        </p>
        
        <p>
            Anda dapat mengirim pesan massal langsung ke dalam grup-grup WhatsApp tempat Anda bergabung. Ini sangat efektif untuk pengumuman, promo produk ke grup reseller, atau sekadar berbagi informasi di komunitas.
        </p>

        <div class="highlight-box border-start border-4 border-primary bg-light p-4 mb-4 rounded">
            <h5><i class="fas fa-paper-plane me-2 text-primary"></i> Cara Kirim ke Grup:</h5>
            <p class="mb-2">Gunakan **Group JID** (ID unik grup) sebagai pengganti nomor telepon. Formatnya biasanya seperti: <code class="bg-dark text-light px-2 rounded">1234567890-162738@g.us</code>.</p>
            <p class="mb-0">ID grup ini bisa Anda dapatkan dari hasil scrape atau dari log sistem. Anda cukup memasukkannya secara Manual di kolom nomor atau melalui **Impor Excel** pada fitur Blast.</p>
        </div>

        <h2>3. Kemampuan Teknis di Balik Layar</h2>
        <p>
            Dibalik kemudahannya, AiWhat didukung oleh sistem <span class="highlight-blue">AutomationProvider</span> yang sangat stabil. Infrastruktur ini memungkinkan Anda melakukan operasi grup tingkat lanjut seperti:
        </p>
        <ul class="list-unstyled mb-4">
            <li class="mb-2"><i class="fas fa-check-circle icon-feature"></i> <strong>groupList:</strong> Menampilkan daftar semua grup yang aktif di akun WA Anda.</li>
            <li class="mb-2"><i class="fas fa-check-circle icon-feature"></i> <strong>groupInfo:</strong> Memberikan detail lengkap grup seperti nama subject dan jumlah anggota.</li>
        </ul>

        <div class="tip-card">
            <h5><i class="fas fa-lightbulb me-2 text-warning"></i> Tips Profesional: "Blast ke Grup"</h5>
            <p class="mb-2">Jika Anda ingin mengirim pesan ke banyak grup sekaligus, ikuti strategi ini:</p>
            <ol class="small mb-0">
                <li>Gunakan fitur **Scrape Nomor Group** untuk mendapatkan daftar JID grup yang Anda ikuti.</li>
                <li>Pindahkan daftar JID tersebut ke kolom "phone" di file Excel template Blast AiWhat.</li>
                <li>Upload file Excel tersebut di menu Blast.</li>
                <li>Klik kirim, dan AiWhat akan menyebarkan pesan Anda ke semua grup tersebut secara otomatis!</li>
            </ol>
        </div>

        <div class="cta-box">
            <h3>Tingkatkan Reach Bisnis Anda Sekarang!</h3>
            <p style="opacity: 0.8;">Manfaatkan kekuatan grup WhatsApp untuk mendominasi pasar Anda. Fitur grup AiWhat siap membantu Anda.</p>
            <a href="https://us05web.zoom.us/j/88590207794?pwd=fz89ixWa5bYKaz6KOTbiv1ZRTsrHqd.1" class="btn btn-primary btn-lg rounded-pill fw-bold" style="background: linear-gradient(135deg, #0ea5e9 0%, #2563eb 100%); border: none; padding: 15px 40px; margin-top: 20px;">HUBUNGI TIM KAMI (FREE ZOOM)</a>
        </div>

        <div class="related-links mt-5 p-4 bg-light rounded-4 border">
            <h4>📖 Baca Juga:</h4>
            <ul class="list-unstyled mb-0">
                <li class="mb-2"><i class="fas fa-link text-primary"></i> <a href="{{ url('/blog/fungsi-nomor-dikeculikan-whatsapp') }}" class="text-decoration-none fw-bold text-dark">Apa itu Nomor Dikecualikan & Fungsinya?</a></li>
                <li class="mb-2"><i class="fas fa-link text-primary"></i> <a href="{{ url('/blog/anti-blokir-whatsapp-bisnis') }}" class="text-decoration-none fw-bold text-dark">Tips Ampuh Anti-Blokir Saat Blast WhatsApp</a></li>
                <li class="mb-2"><i class="fas fa-link text-primary"></i> <a href="{{ url('/blog/rahasia-broadcast-whatsapp-ribuan-tanpa-blokir') }}" class="text-decoration-none fw-bold text-dark">Rahasia Broadcast ke Ribuan Nomor dengan Aman</a></li>
            </ul>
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
