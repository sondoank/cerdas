@extends('layouts.master')
@section('title', 'Panduan Lengkap WhatsApp Chatbot untuk Bisnis: Otomasi yang Meningkatkan Konversi - AiWhat')
@section('meta_description', 'Panduan step-by-step membuat WhatsApp chatbot untuk bisnis. Tingkatkan efisiensi CS hingga 80% dan conversion rate hingga 250% dengan automation yang tepat.')
@section('meta_keywords', 'whatsapp chatbot, chatbot bisnis, whatsapp automation, auto reply whatsapp, whatsapp bot indonesia')
@section('og_image')
{{ url('/') }}/assets/img/blog/whatsapp-chatbot-automation.jpg
@endsection

@section('schema_markup')
<script type="application/ld+json">
{
  "@context": "https://schema.org",
  "@type": "Article",
  "headline": "Panduan Lengkap WhatsApp Chatbot untuk Bisnis: Otomasi yang Meningkatkan Konversi - AiWhat",
  "description": "Panduan step-by-step membuat WhatsApp chatbot untuk bisnis. Tingkatkan efisiensi CS hingga 80% dan conversion rate hingga 250% dengan automation yang tepat.",
  "image": "{{ url('/') }}/assets/img/blog/whatsapp-chatbot-automation.jpg",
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
                    Panduan Lengkap WhatsApp Chatbot untuk Bisnis: Otomasi yang Meningkatkan Konversi
                </h1>
                <p class="text-secondaryText text-lg md:text-xl">
                    Bayangkan bisnis Anda bisa melayani <strong>ratusan customer sekaligus</strong>, 24/7, tanpa perlu menambah tim CS. Bukan mimpi—ini realitas dengan WhatsApp Chatbot. Bisnis yang sudah mengimplementasikan chatbot melaporkan peningkatan efisiensi hingga <strong>80%</strong> dan conversion rate naik hingga <strong>250%</strong>.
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
                
        <a href="{{ url('/') }}" class="back-link"><i class="fas fa-arrow-left"></i> Kembali ke Beranda</a>
        
        <p class="lead">
            Bayangkan bisnis Anda bisa melayani <strong>ratusan customer sekaligus</strong>, 24/7, tanpa perlu menambah tim CS. Bukan mimpi—ini realitas dengan WhatsApp Chatbot. Bisnis yang sudah mengimplementasikan chatbot melaporkan peningkatan efisiensi hingga <strong>80%</strong> dan conversion rate naik hingga <strong>250%</strong>.
        </p>

        <p>
            Artikel ini adalah panduan lengkap, step-by-step, untuk membuat WhatsApp chatbot yang tidak hanya menjawab pertanyaan, tapi juga <em>menjual</em> dan <em>membangun relasi</em> dengan customer Anda.
        </p>

        <div class="content-card">
            <h2>Apa Itu WhatsApp Chatbot dan Mengapa Bisnis Anda Membutuhkannya?</h2>
            
            <p>WhatsApp Chatbot adalah program otomatis yang dapat berinteraksi dengan customer melalui WhatsApp, menjawab pertanyaan, memberikan informasi, bahkan memproses pesanan—semuanya tanpa intervensi manusia.</p>

            <h3>Mengapa Chatbot Bukan Lagi Opsional:</h3>
            <ul>
                <li><strong>Customer Expect Instant Response:</strong> 82% customer mengharapkan respon dalam 10 menit</li>
                <li><strong>Biaya CS Mahal:</strong> 1 chatbot bisa menggantikan 5-10 CS untuk pertanyaan rutin</li>
                <li><strong>Tidak Ada Jam Kerja:</strong> Chatbot bekerja 24/7, tidak cuti, tidak sakit</li>
                <li><strong>Konsistensi Jawaban:</strong> Tidak ada human error atau mood swing</li>
                <li><strong>Scalability:</strong> Bisa handle 1000 chat bersamaan tanpa penurunan kualitas</li>
            </ul>

            <div class="highlight-box">
                <strong><i class="fas fa-chart-line"></i> Data Menarik:</strong> Menurut studi Juniper Research, chatbot akan menghemat biaya customer service global hingga $8 miliar per tahun pada 2024. Bisnis yang tidak adopt chatbot akan tertinggal jauh dari kompetitor.
            </div>
        </div>

        <div class="content-card">
            <h2>Jenis-Jenis WhatsApp Chatbot</h2>
            
            <p>Tidak semua chatbot diciptakan sama. Pilih jenis yang sesuai dengan kebutuhan bisnis Anda:</p>

            <h3>1. Rule-Based Chatbot (Chatbot Berbasis Aturan)</h3>
            <p><strong>Cara Kerja:</strong> Mengikuti decision tree yang sudah diprogram. Jika user klik A, bot jawab X. Jika klik B, bot jawab Y.</p>
            <p><strong>Kelebihan:</strong></p>
            <ul>
                <li>Mudah dibuat dan di-maintain</li>
                <li>Predictable dan konsisten</li>
                <li>Cocok untuk FAQ dan proses linear (order, tracking, dll)</li>
            </ul>
            <p><strong>Kekurangan:</strong></p>
            <ul>
                <li>Tidak bisa handle pertanyaan di luar script</li>
                <li>Terasa kaku dan robotic</li>
            </ul>

            <h3>2. AI-Powered Chatbot (Chatbot Berbasis AI)</h3>
            <p><strong>Cara Kerja:</strong> Menggunakan Natural Language Processing (NLP) untuk memahami maksud user, bahkan jika pertanyaannya tidak persis sama dengan yang diprogramkan.</p>
            <p><strong>Kelebihan:</strong></p>
            <ul>
                <li>Lebih natural dan human-like</li>
                <li>Bisa belajar dari interaksi sebelumnya</li>
                <li>Handle variasi pertanyaan dengan baik</li>
            </ul>
            <p><strong>Kekurangan:</strong></p>
            <ul>
                <li>Lebih kompleks dan mahal</li>
                <li>Butuh training data yang banyak</li>
            </ul>

            <h3>3. Hybrid Chatbot (Kombinasi Rule-Based + AI)</h3>
            <p>Ini adalah sweet spot untuk kebanyakan bisnis. Menggunakan rule-based untuk flow yang jelas (order, payment) dan AI untuk pertanyaan yang lebih kompleks.</p>

            <div class="highlight-box">
                <strong><i class="fas fa-star"></i> Rekomendasi:</strong> Untuk bisnis kecil-menengah, mulai dengan Rule-Based untuk proses utama, lalu tambahkan AI untuk FAQ. Platform seperti <strong>AiWhat</strong> sudah menyediakan hybrid chatbot yang siap pakai.
            </div>
        </div>

        <div class="content-card">
            <h2>Langkah 1: Tentukan Tujuan dan Use Case Chatbot</h2>
            
            <p>Sebelum mulai build, tentukan dulu <strong>apa yang ingin dicapai</strong>. Chatbot yang baik punya fokus yang jelas.</p>

            <h3>Use Case Umum WhatsApp Chatbot:</h3>
            <ol>
                <li><strong>Customer Service Automation</strong>
                    <ul>
                        <li>Menjawab FAQ (jam operasional, lokasi, cara order, dll)</li>
                        <li>Troubleshooting masalah umum</li>
                        <li>Escalate ke human CS jika perlu</li>
                    </ul>
                </li>
                <li><strong>Lead Generation & Qualification</strong>
                    <ul>
                        <li>Mengumpulkan data prospek (nama, email, kebutuhan)</li>
                        <li>Qualifying lead berdasarkan kriteria tertentu</li>
                        <li>Mengarahkan hot lead ke sales team</li>
                    </ul>
                </li>
                <li><strong>Sales & Order Processing</strong>
                    <ul>
                        <li>Menampilkan katalog produk</li>
                        <li>Membantu customer memilih produk yang tepat</li>
                        <li>Memproses order dan payment</li>
                    </ul>
                </li>
                <li><strong>Appointment Booking</strong>
                    <ul>
                        <li>Cek ketersediaan jadwal</li>
                        <li>Booking appointment otomatis</li>
                        <li>Kirim reminder sebelum appointment</li>
                    </ul>
                </li>
                <li><strong>Post-Purchase Support</strong>
                    <ul>
                        <li>Update status pengiriman</li>
                        <li>Collect feedback dan review</li>
                        <li>Handle return/refund request</li>
                    </ul>
                </li>
            </ol>

            <p><strong>Pro Tip:</strong> Jangan coba solve semua masalah sekaligus. Mulai dengan 1-2 use case yang paling high-impact, lalu expand bertahap.</p>
        </div>

        <div class="content-card">
            <h2>Langkah 2: Desain Conversation Flow</h2>
            
            <p>Ini adalah blueprint chatbot Anda. Conversation flow yang baik adalah kunci chatbot yang efektif.</p>

            <h3>Prinsip Desain Conversation Flow:</h3>

            <h3>1. Keep It Simple</h3>
            <p>Jangan buat flow yang terlalu kompleks. User harus bisa mencapai tujuan dalam maksimal 3-4 step.</p>

            <h3>2. Provide Clear Options</h3>
            <p>Gunakan button atau quick reply, jangan suruh user mengetik bebas (kecuali untuk input data spesifik).</p>

            <h3>3. Always Provide Escape Hatch</h3>
            <p>Selalu sediakan opsi "Hubungi CS Langsung" atau "Kembali ke Menu Utama".</p>

            <h3>4. Personalize When Possible</h3>
            <p>Gunakan nama customer, referensi pembelian sebelumnya, dll.</p>

            <h3>Contoh Conversation Flow Sederhana:</h3>
            <div class="highlight-box" style="font-family: 'Courier New', monospace; white-space: pre-wrap;">
START
  ↓
BOT: "Halo [Nama]! 👋 Selamat datang di [Bisnis]. 
     Saya bisa bantu apa hari ini?"
  ↓
[Button 1: Info Produk]  [Button 2: Cek Order]  [Button 3: Hubungi CS]
  ↓
Jika pilih "Info Produk":
  ↓
BOT: "Produk apa yang Anda cari?"
  ↓
[Button: Kategori A]  [Button: Kategori B]  [Button: Lihat Semua]
  ↓
BOT: "Ini produk terlaris di kategori [X]:"
     [Gambar + Deskripsi + Harga]
  ↓
[Button: Beli Sekarang]  [Button: Tanya Detail]  [Button: Lihat Lainnya]
  ↓
END atau LOOP
            </div>

            <p><strong>Tools untuk Desain Flow:</strong> Gunakan flowchart tools seperti Miro, Lucidchart, atau bahkan kertas dan pensil untuk visualisasi flow sebelum implementasi.</p>
        </div>

        <div class="content-card">
            <h2>Langkah 3: Pilih Platform Chatbot yang Tepat</h2>
            
            <p>Ada banyak platform untuk build WhatsApp chatbot. Pilih yang sesuai dengan skill dan budget Anda.</p>

            <h3>Opsi 1: Build from Scratch (Untuk Developer)</h3>
            <p>Menggunakan WhatsApp Business API langsung dan coding sendiri.</p>
            <p><strong>Kelebihan:</strong> Full control, customizable 100%</p>
            <p><strong>Kekurangan:</strong> Butuh skill programming, time-consuming, mahal</p>

            <h3>Opsi 2: No-Code Chatbot Builder</h3>
            <p>Platform seperti AiWhat, ManyChat, Chatfuel yang menyediakan drag-and-drop interface.</p>
            <p><strong>Kelebihan:</strong> Mudah, cepat, tidak perlu coding</p>
            <p><strong>Kekurangan:</strong> Terbatas pada fitur yang disediakan platform</p>

            <h3>Opsi 3: Hybrid (Low-Code Platform)</h3>
            <p>Platform yang menyediakan visual builder tapi juga allow custom code untuk kebutuhan spesifik.</p>
            <p><strong>Kelebihan:</strong> Balance antara ease-of-use dan flexibility</p>
            <p><strong>Kekurangan:</strong> Butuh sedikit technical knowledge</p>

            <div class="highlight-box">
                <strong><i class="fas fa-trophy"></i> Rekomendasi:</strong> Untuk bisnis yang ingin cepat launch tanpa ribet, gunakan <strong>AiWhat</strong>. Platform ini sudah include WhatsApp Business API, AI chatbot, CRM, dan analytics—all-in-one solution.
            </div>
        </div>

        <div class="content-card">
            <h2>Langkah 4: Build dan Configure Chatbot</h2>
            
            <p>Sekarang saatnya action! Berikut step-by-step build chatbot menggunakan no-code platform:</p>

            <h3>Step 1: Setup Welcome Message</h3>
            <p>Ini adalah first impression. Buat yang friendly dan clear.</p>
            <div class="highlight-box" style="font-family: 'Courier New', monospace;">
"Halo! 👋 Terima kasih sudah menghubungi [Nama Bisnis].

Saya adalah asisten virtual yang siap membantu Anda 24/7.

Silakan pilih kebutuhan Anda:
1️⃣ Info Produk & Harga
2️⃣ Cara Order
3️⃣ Cek Status Pesanan
4️⃣ Hubungi Customer Service

Ketik angka atau klik tombol di bawah ya! 😊"
            </div>

            <h3>Step 2: Setup Keywords & Triggers</h3>
            <p>Tentukan kata kunci yang akan trigger respon tertentu:</p>
            <ul>
                <li>Keyword: "harga", "price", "berapa" → Trigger: Tampilkan price list</li>
                <li>Keyword: "order", "beli", "pesan" → Trigger: Mulai order flow</li>
                <li>Keyword: "tracking", "resi", "pesanan" → Trigger: Cek status order</li>
            </ul>

            <h3>Step 3: Build Conversation Branches</h3>
            <p>Untuk setiap menu/opsi, buat conversation branch yang lengkap sampai end goal (order, appointment booked, question answered, dll).</p>

            <h3>Step 4: Add Fallback Responses</h3>
            <p>Untuk pertanyaan yang tidak dikenali bot, jangan biarkan user stuck. Berikan fallback:</p>
            <div class="highlight-box" style="font-family: 'Courier New', monospace;">
"Maaf, saya belum mengerti pertanyaan Anda 😅

Bisa diulang dengan kata lain? Atau pilih dari menu berikut:
[Button: Menu Utama]  [Button: Hubungi CS]"
            </div>

            <h3>Step 5: Integrate dengan Database/CRM</h3>
            <p>Agar chatbot bisa akses data real-time (stok produk, status order, customer history), integrasikan dengan sistem backend Anda.</p>
        </div>

        <div class="content-card">
            <h2>Langkah 5: Testing & Optimization</h2>
            
            <p>Jangan langsung launch ke semua customer. Test dulu secara menyeluruh.</p>

            <h3>Checklist Testing:</h3>
            <ol>
                <li><strong>Happy Path Testing</strong> - Test semua flow sesuai skenario ideal</li>
                <li><strong>Edge Case Testing</strong> - Test dengan input yang aneh/unexpected</li>
                <li><strong>Stress Testing</strong> - Simulasi banyak user sekaligus</li>
                <li><strong>User Acceptance Testing</strong> - Minta tim atau teman untuk test dan kasih feedback</li>
            </ol>

            <h3>Metrik yang Harus Dipantau:</h3>
            <ul>
                <li><strong>Completion Rate:</strong> Berapa % user yang menyelesaikan flow sampai akhir?</li>
                <li><strong>Fallback Rate:</strong> Berapa sering bot tidak mengerti pertanyaan user?</li>
                <li><strong>Handoff Rate:</strong> Berapa sering user minta escalate ke human CS?</li>
                <li><strong>Conversion Rate:</strong> Berapa % interaksi chatbot yang berujung penjualan?</li>
                <li><strong>User Satisfaction:</strong> Collect feedback setelah interaksi selesai</li>
            </ul>

            <h3>Continuous Improvement:</h3>
            <p>Chatbot bukan "set and forget". Review analytics setiap minggu dan improve:</p>
            <ul>
                <li>Tambahkan keyword baru yang sering ditanyakan user</li>
                <li>Perbaiki flow yang sering di-abandon</li>
                <li>Update informasi produk/promo secara berkala</li>
            </ul>
        </div>

        <div class="content-card">
            <h2>Best Practices WhatsApp Chatbot</h2>
            
            <h3>DO's:</h3>
            <ul>
                <li>✅ Gunakan emoji secukupnya untuk warmth</li>
                <li>✅ Personalize dengan nama customer</li>
                <li>✅ Provide quick replies/buttons untuk kemudahan</li>
                <li>✅ Set expectation (misal: "Respon dalam 1 menit")</li>
                <li>✅ Always provide human escalation option</li>
                <li>✅ Keep messages short (max 2-3 kalimat per bubble)</li>
            </ul>

            <h3>DON'Ts:</h3>
            <ul>
                <li>❌ Jangan pretend bot adalah manusia (be transparent)</li>
                <li>❌ Jangan spam dengan terlalu banyak pesan sekaligus</li>
                <li>❌ Jangan buat flow yang terlalu panjang</li>
                <li>❌ Jangan abaikan feedback user</li>
                <li>❌ Jangan lupa update informasi yang outdated</li>
            </ul>

            <div class="highlight-box">
                <strong><i class="fas fa-users"></i> Human Touch:</strong> Meskipun otomatis, chatbot harus tetap terasa "manusiawi". Gunakan bahasa yang conversational, empati saat customer komplain, dan celebrate saat customer berhasil order.
            </div>
        </div>

        <div class="cta-box">
            <h3>Siap Launch WhatsApp Chatbot Anda?</h3>
            <p style="font-size: 1.1rem; margin-bottom: 0;">
                Dengan <strong>AiWhat</strong>, Anda bisa setup chatbot dalam hitungan jam, bukan hari. Sudah termasuk AI, CRM, dan analytics.
            </p>
            <p style="font-size: 1.1rem;">
                ✅ No-Code Chatbot Builder<br>
                ✅ AI-Powered NLP<br>
                ✅ WhatsApp Business API Included<br>
                ✅ Real-Time Analytics Dashboard<br>
                ✅ Free Onboarding & Training
            </p>
            <a href="{{ url('/') }}#harga" class="btn-cta">
                <i class="fas fa-rocket"></i> Coba Gratis 14 Hari
            </a>
        </div>

        <div class="content-card">
            <h2>Kesimpulan</h2>
            
            <p>
                WhatsApp Chatbot bukan lagi teknologi futuristik—ini adalah <strong>kebutuhan bisnis modern</strong>. Dengan chatbot yang tepat, Anda bisa:
            </p>

            <ul>
                <li>Meningkatkan efisiensi operasional hingga 80%</li>
                <li>Melayani customer 24/7 tanpa tambahan biaya SDM</li>
                <li>Meningkatkan conversion rate hingga 250%</li>
                <li>Memberikan customer experience yang konsisten dan memuaskan</li>
            </ul>

            <p>
                Jangan tunggu kompetitor Anda duluan. Mulai build chatbot Anda hari ini dan rasakan transformasinya!
            </p>
        </div>

        <div class="alert alert-info border-0 rounded-4 p-4 mb-4">
            <h5 class="fw-bold"><i class="fas fa-book-open me-2"></i> Baca Juga Artikel Terkait:</h5>
            <p class="mb-2">
                • <a href="{{ url('/blog/integrasi-whatsapp-instagram-facebook') }}" class="fw-bold text-primary text-decoration-none">Cara Integrasi WhatsApp dengan Instagram dan Facebook</a>
            </p>
            <p class="mb-2">
                • <a href="{{ url('/blog/5-cara-meningkatkan-penjualan-whatsapp') }}" class="fw-bold text-primary text-decoration-none">5 Cara Meningkatkan Penjualan dengan WhatsApp</a>
            </p>
            <p class="mb-0">
                • <a href="{{ url('/blog/template-chat-whatsapp') }}" class="fw-bold text-primary text-decoration-none">10 Template Chat WhatsApp yang Mengubah Prospek Jadi Pembeli</a>
            </p>
        </div>

        <div class="highlight-box">
            <p style="margin: 0;"><strong><i class="fas fa-question-circle"></i> Ada Pertanyaan?</strong></p>
            <p style="margin: 10px 0 0 0;">
                Hubungi kami di WhatsApp: <a href="https://wa.me/628112663637" target="_blank" style="color: #25d366; font-weight: 700;">+62 811-2663-637</a><br>
                Atau email: <a href="mailto:support@aiwhat.in" style="color: #667eea; font-weight: 700;">support@aiwhat.in</a>
            </p>
        </div>

        <hr style="margin: 50px 0;">

        <div class="text-center" style="margin-bottom: 50px;">
            <p><strong>Bagikan artikel ini:</strong></p>
            <a href="https://www.facebook.com/sharer/sharer.php?u={{ urlencode(url('/blog/panduan-whatsapp-chatbot')) }}" target="_blank" class="btn btn-primary btn-sm me-2">
                <i class="fab fa-facebook"></i> Facebook
            </a>
            <a href="https://twitter.com/intent/tweet?url={{ urlencode(url('/blog/panduan-whatsapp-chatbot')) }}&text=Panduan Lengkap WhatsApp Chatbot untuk Bisnis" target="_blank" class="btn btn-info btn-sm me-2">
                <i class="fab fa-twitter"></i> Twitter
            </a>
            <a href="https://api.whatsapp.com/send?text=Panduan Lengkap WhatsApp Chatbot untuk Bisnis {{ url('/blog/panduan-whatsapp-chatbot') }}" target="_blank" class="btn btn-success btn-sm">
                <i class="fab fa-whatsapp"></i> WhatsApp
            </a>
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
