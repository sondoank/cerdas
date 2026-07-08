<?php

require dirname(__DIR__).'/vendor/autoload.php';
$app = require_once dirname(__DIR__).'/bootstrap/app.php';
$kernel = $app->make(Illuminate\Contracts\Console\Kernel::class);
$kernel->bootstrap();

use App\Models\BlogArticle;
use Illuminate\Support\Str;
use Carbon\Carbon;

$articlesData = [
    [
        'title' => 'Tinggalkan Cara Manual: Bagaimana AI Customer Service AiWhat Menghemat Waktu & Biaya Operasional Anda',
        'title_en' => 'Leave Manual Methods: How AiWhat AI Customer Service Saves Time & Operational Costs',
        'slug' => 'tinggalkan-cara-manual-ai-customer-service-aiwhat',
        'category' => 'AI Tech',
        'thumbnail' => '/img/blog/aiwhat_article_tinggalkan_cara_manual_v2.png',
        'schedule_days' => 1,
        'content_id' => <<<HTML
<h2>Mengapa Membalas Pesan Manual Mulai Usang?</h2>
<p>Di era digital saat ini, kecepatan merespons pelanggan adalah salah satu kunci utama memenangkan persaingan bisnis. Sayangnya, masih banyak pebisnis dan UMKM yang mengandalkan cara manual untuk membalas pesan WhatsApp. Tidak hanya melelahkan, cara manual ini juga memiliki banyak kelemahan: memakan banyak waktu operasional, rentan terhadap human error (salah balas atau terlewat), dan biaya gaji tim customer service (CS) yang membengkak seiring bertambahnya volume pesan.</p>
<p>Inilah mengapa kecerdasan buatan (AI) kini menjadi solusi mutlak. Melalui ekosistem pertumbuhan digital AiWhat, fitur <strong>AI Customer Service</strong> hadir sebagai penyelamat untuk para pemilik bisnis yang kewalahan menghadapi ribuan obrolan harian.</p>

<h2>Bagaimana AI Chatbot AiWhat Bekerja?</h2>
<p>AI Customer Service di dalam AiWhat bukan sekadar bot penjawab otomatis biasa. Ini adalah asisten cerdas yang dilatih untuk memahami konteks percakapan secara natural, layaknya manusia sesungguhnya. Beberapa keunggulannya antara lain:</p>
<ul>
    <li><strong>Layanan 24/7 Tanpa Henti:</strong> Bot AI tidak pernah tidur. Pelanggan yang bertanya di tengah malam pun akan mendapatkan jawaban yang akurat dan sopan dalam hitungan detik.</li>
    <li><strong>Pemahaman Bahasa Natural (NLP):</strong> Bot AiWhat memahami maksud pelanggan meskipun mereka menggunakan bahasa tidak baku atau singkatan, sehingga percakapan terasa lebih luwes.</li>
    <li><strong>Personalisasi Pesan:</strong> Bot dapat menyapa nama pelanggan dan merekomendasikan produk yang spesifik sesuai dengan riwayat interaksi mereka sebelumnya.</li>
</ul>

<h2>Dampak Signifikan pada Biaya Operasional</h2>
<p>Dengan mengimplementasikan AI Customer Service dari AiWhat, bisnis Anda dapat langsung merasakan penurunan drastis pada biaya operasional. Anda tidak perlu lagi merekrut puluhan agen CS hanya untuk membalas pertanyaan repetitif seperti "Berapa harganya?" atau "Apakah barang ready?". Cukup satu agen AI pintar dari AiWhat, dan tim Anda bisa dialihkan untuk menangani komplain kompleks atau tugas lain yang membutuhkan pemikiran strategis.</p>
<p>Jangan biarkan pesaing Anda merebut pelanggan hanya karena keterlambatan respons. Bergabunglah dengan revolusi AI AiWhat hari ini dan nikmati efisiensi operasional yang sesungguhnya!</p>
HTML,
    ],
    [
        'title' => 'Satu Dashboard untuk Semua: Mengelola Penjualan, Kasir (POS), dan Follow-Up Pelanggan Tanpa Ribet',
        'title_en' => 'One Dashboard for All: Manage Sales, POS, and Follow-Up Effortlessly',
        'slug' => 'satu-dashboard-untuk-semua-pos-crm-aiwhat',
        'category' => 'Fitur Utama',
        'thumbnail' => '/img/blog/aiwhat_article_satu_dashboard_semua_v2.png',
        'schedule_days' => 2,
        'content_id' => <<<HTML
<h2>Bahaya "Software Fatigue" bagi Pertumbuhan Bisnis</h2>
<p>Bayangkan rutinitas harian bisnis Anda: pagi hari mencatat penjualan di aplikasi A, siang hari melihat laporan keuangan di aplikasi B, dan sore hari memindahkan daftar kontak pelanggan ke aplikasi C untuk dilakukan follow-up. Kondisi menggunakan banyak aplikasi yang terpisah dan tidak terintegrasi ini sering disebut sebagai <strong>Software Fatigue</strong>. Selain menyita waktu, Software Fatigue membuat data bisnis Anda berceceran dan berisiko tinggi mengalami kebocoran (data loss).</p>
<p>Untuk mencapai eskalasi bisnis yang cepat, Anda membutuhkan integrasi. Di sinilah All-in-One Digital Growth Ecosystem dari AiWhat memberikan solusi komprehensif.</p>

<h2>Semuanya Ada di Satu Layar (Dashboard)</h2>
<p>Platform AiWhat dirancang agar semua instrumen bisnis Anda terhubung dalam satu dasbor cerdas. Fitur ini dirancang khusus untuk memanjakan pemilik bisnis dan UMKM:</p>
<ul>
    <li><strong>Manajemen Kasir (POS) Terintegrasi:</strong> Catat setiap transaksi secara mulus. Semua data penjualan, stok barang, hingga riwayat belanja pelanggan langsung terekam seketika di sistem cloud AiWhat.</li>
    <li><strong>Analisis dan Laporan Instan:</strong> Tidak perlu lagi membuat rekap manual di Excel. Dasbor analitik AiWhat menyajikan grafik pertumbuhan yang indah, sehingga Anda bisa mengambil keputusan berbasis data yang akurat dalam sekejap.</li>
    <li><strong>Transisi Mulus dari Transaksi ke Retensi:</strong> Ini adalah bagian terbaiknya. Data pelanggan yang terekam di sistem POS akan langsung terhubung ke sistem CRM WhatsApp AiWhat. Anda bisa menyeting agar pelanggan langsung menerima WhatsApp otomatis berupa struk digital atau ucapan terima kasih usai berbelanja.</li>
</ul>

<h2>Fokus pada Ekspansi, Bukan Sekadar Administrasi</h2>
<p>Saat Anda memiliki satu sistem yang rapi dari hulu ke hilir (dari kasir hingga CRM), waktu yang biasanya habis untuk urusan administratif bisa dialihkan sepenuhnya ke strategi ekspansi pasar. Mulai gunakan dasbor AiWhat hari ini dan ucapkan selamat tinggal pada aplikasi yang berceceran!</p>
HTML,
    ],
    [
        'title' => 'Dari Pencarian Data Hingga Konversi: Rahasia Mendapatkan Ribuan Leads Tertarget dalam Hitungan Menit',
        'title_en' => 'From Data Scraping to Conversion: Get Thousands of Targeted Leads in Minutes',
        'slug' => 'dari-pencarian-data-hingga-konversi-leads-aiwhat',
        'category' => 'Marketing',
        'thumbnail' => '/img/blog/aiwhat_article_pencarian_data_konversi_v2.png',
        'schedule_days' => 3,
        'content_id' => <<<HTML
<h2>Tantangan Terbesar: Mencari Prospek Berkualitas</h2>
<p>Setiap bisnis memiliki satu keluhan yang sama: "Bagaimana cara mendapatkan lebih banyak pelanggan baru secara konsisten?" Mengandalkan iklan berbayar (ads) memang bisa memberikan hasil, namun biayanya kian hari kian membengkak. Sementara itu, menunggu pelanggan datang secara organik (Word of Mouth) membutuhkan waktu yang sangat lama.</p>
<p>Bagaimana jika Anda bisa mendapatkan database target pasar ideal Anda secara aktif dan massal hanya dalam hitungan menit? Bersama AiWhat, konsep ini bukan sekadar angan-angan.</p>

<h2>Ekosistem Akuisisi Pelanggan (Customer Acquisition) AiWhat</h2>
<p>AiWhat menyediakan seperangkat senjata (tools) mematikan yang dirangkai khusus untuk merajai konversi prospek menjadi pelanggan:</p>
<ol>
    <li><strong>Data Extractor (Lead Scraper):</strong> Fitur ini memungkinkan Anda untuk mengumpulkan ribuan kontak (leads) prospektif secara legal dari berbagai platform publik seperti Google Maps. Anda bisa menargetkan kata kunci dan lokasi spesifik, sehingga kontak yang didapatkan benar-benar relevan dengan bisnis Anda.</li>
    <li><strong>Landing Page Builder yang Menarik:</strong> Setelah Anda memiliki leads, arahkan mereka ke landing page (halaman penawaran) yang dibuat dengan AI builder dari AiWhat. Desain yang modern, profesional, dan fast-loading akan memaksimalkan minat pengunjung.</li>
    <li><strong>WA Blast Official yang Aman:</strong> Terakhir, manfaatkan fitur WhatsApp Blast dari AiWhat untuk mengirimkan penawaran edukasi yang dipersonalisasi. Karena terintegrasi dengan berbagai protokol keamanan dan rotasi perangkat, broadcast Anda akan jauh lebih aman dari risiko blokir.</li>
</ol>

<h2>Formula Konversi Tinggi (High Conversion)</h2>
<p>Perpaduan antara kualitas data yang diekstrak, halaman penawaran yang meyakinkan, serta cara pengiriman pesan yang dipersonalisasi adalah resep pasti untuk meningkatkan omzet penjualan secara instan. Jangan tunggu pesaing Anda menemukan strategi ini, segera aplikasikan ekosistem AiWhat di bisnis Anda sekarang juga!</p>
HTML,
    ],
    [
        'title' => 'Mengubah Pembeli Sesekali Menjadi Pelanggan Setia: Strategi CRM WhatsApp Modern untuk UMKM',
        'title_en' => 'Turning One-Time Buyers into Loyal Customers: Modern WhatsApp CRM for SMEs',
        'slug' => 'mengubah-pembeli-sesekali-menjadi-pelanggan-setia-crm-aiwhat',
        'category' => 'CRM',
        'thumbnail' => '/img/blog/aiwhat_article_pembeli_ke_pelanggan_setia_v2.png',
        'schedule_days' => 4,
        'content_id' => <<<HTML
<h2>Kesalahan Umum Bisnis: Melupakan Pelanggan Lama</h2>
<p>Fakta bisnis yang sering dilupakan: Biaya untuk mendapatkan pelanggan baru 5 hingga 25 kali lebih mahal daripada mempertahankan pelanggan yang sudah ada. Ironisnya, setelah pembeli mentransfer uang dan menerima barangnya, kebanyakan bisnis langsung melupakan mereka. Tidak ada sapaan, tidak ada follow-up, dan hubungan pun berakhir begitu saja.</p>
<p>Strategi inilah yang membuat bisnis sulit untuk benar-benar besar. Kunci dari keuntungan jangka panjang adalah <em>Customer Lifetime Value</em> (CLV), yaitu seberapa sering seorang pelanggan terus membeli dari Anda. Untuk itu, Anda butuh CRM (Customer Relationship Management) yang kuat.</p>

<h2>Kekuatan CRM WhatsApp di Dalam Ekosistem AiWhat</h2>
<p>WhatsApp adalah platform komunikasi paling intim di Indonesia dengan tingkat open-rate mencapai 98%. Melalui fitur CRM AiWhat, Anda bisa mendominasi platform ini untuk membangun loyalitas tak terbatas:</p>
<ul>
    <li><strong>Manajemen Tag dan Label Kontak:</strong> Kelompokkan pelanggan berdasarkan minat, status pembelian, atau demografi. Misalnya: tag "Pembeli Premium", "Doyan Diskon", atau "Pending Payment". Ini memastikan promosi Anda sangat tertarget dan relevan.</li>
    <li><strong>Broadcast Terjadwal (Scheduled Campaign):</strong> Atur pengiriman pesan promosi berkala secara otomatis. Anda bisa menjadwalkan agar sistem AiWhat mengirimkan katalog produk baru atau voucher belanja di saat-saat tertentu tanpa Anda harus memencet tombol 'Kirim' lagi.</li>
    <li><strong>Automasi Ulang Tahun dan Momen Spesial:</strong> Sentuh hati pelanggan Anda. Atur agar AiWhat mengirimkan ucapan ulang tahun lengkap dengan voucher diskon hadiah secara otomatis, menciptakan ikatan emosional (emotional bonding) yang kuat dengan pelanggan.</li>
</ul>

<h2>Dari Transaksi Menuju Relasi</h2>
<p>Membangun loyalitas bukan sekadar memberikan diskon, melainkan tentang menunjukkan bahwa Anda peduli. Dengan alat CRM dari AiWhat, Anda bisa membuat setiap pelanggan merasa seperti tamu VIP. Mulai bangun relasi seumur hidup dengan pelanggan Anda hari ini!</p>
HTML,
    ],
];

foreach ($articlesData as $data) {
    $publishedAt = Carbon::now()->addDays($data['schedule_days'])->setTime(8, 0, 0);
    
    // Create or update the article
    BlogArticle::updateOrCreate(
        ['slug' => $data['slug']],
        [
            'title' => $data['title'],
            'title_en' => $data['title_en'],
            'content_id' => $data['content_id'],
            'content_en' => $data['content_id'], // fallback
            'category' => $data['category'],
            'thumbnail' => $data['thumbnail'],
            'published_at' => $publishedAt,
            'is_notified' => false,
            'meta_description_id' => Str::limit(strip_tags($data['content_id']), 150),
            'meta_description_en' => Str::limit(strip_tags($data['content_id']), 150),
        ]
    );
    echo "Inserted/Updated article: {$data['title']} scheduled for {$publishedAt}\n";
}

echo "All articles successfully inserted.\n";
