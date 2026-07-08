<?php
require '/www/wwwroot/aiwhat.in/aiweb/vendor/autoload.php';
$app = require_once '/www/wwwroot/aiwhat.in/aiweb/bootstrap/app.php';
$kernel = $app->make(Illuminate\Contracts\Console\Kernel::class);
$kernel->bootstrap();

use App\Models\BlogArticle;
use Illuminate\Support\Str;

$articles = [
    [
        'title' => 'Cara Meningkatkan Penjualan 2x Lipat dengan Fitur Auto-Reply AI',
        'slug' => 'cara-meningkatkan-penjualan-auto-reply',
        'category' => 'Sales',
        'image' => 'blog/blog_penjualan_naik_auto_reply.png',
        'content' => 'Di era kompetisi bisnis digital yang semakin ketat, kecepatan merespons pelanggan adalah segalanya. Seringkali, calon pembeli yang bertanya melalui WhatsApp akan segera berpindah ke kompetitor jika tidak mendapatkan balasan dalam hitungan menit. Inilah alasan mengapa fitur Auto-Reply AI dari AiWhat menjadi game-changer bagi banyak bisnis.\n\nDengan bantuan kecerdasan buatan, Anda tidak hanya sekadar memberikan balasan otomatis kaku seperti "Mohon tunggu sebentar". AI kami mampu memahami konteks pertanyaan pelanggan dan memberikan jawaban yang relevan, informatif, dan persuasif layaknya admin manusia profesional. Hal ini memastikan bahwa setiap prospek yang masuk mendapatkan perhatian instan, yang pada akhirnya meningkatkan konversi penjualan hingga dua kali lipat.\n\nSelain itu, fitur ini bekerja 24 jam sehari, 7 hari seminggu. Artinya, saat Anda tertidur atau sedang libur, sistem AiWhat tetap aktif melayani pelanggan dan melakukan "closing" penjualan. Investasi pada teknologi AI bukan lagi pilihan, melainkan kebutuhan bagi bisnis yang ingin bertumbuh pesat di masa depan.'
    ],
    [
        'title' => 'Strategi Chatbot WhatsApp: Membangun Hubungan Pelanggan 24/7 Tanpa Lelah',
        'slug' => 'strategi-chatbot-whatsapp-24-7',
        'category' => 'Automasi',
        'image' => 'blog/blog_strategi_chatbot_24_7.png',
        'content' => 'Membangun loyalitas pelanggan dimulai dari komunikasi yang konsisten dan berkualitas. Namun, bagi pemilik bisnis, menjaga komunikasi tetap aktif selama 24 jam bisa menjadi tantangan yang sangat melelahkan. Di sinilah strategi Chatbot WhatsApp yang cerdas mengambil peran penting.\n\nChatbot yang didukung oleh teknologi AI dari AiWhat memungkinkan bisnis Anda untuk memberikan layanan pelanggan tingkat dewa tanpa perlu menambah staf admin dalam jumlah besar. Pelanggan modern menghargai efisiensi; mereka ingin jawaban cepat untuk pertanyaan umum seperti stok produk, harga, atau status pengiriman. Dengan Chatbot, jawaban tersebut tersedia secara instan.\n\nLebih dari sekadar menjawab, Chatbot AI juga bisa dilatih untuk memiliki "personality" yang ramah dan sesuai dengan branding bisnis Anda. Ini menciptakan pengalaman pelanggan yang personal dan menyenangkan, yang merupakan fondasi utama dalam membangun hubungan jangka panjang dengan pelanggan Anda.'
    ],
    [
        'title' => 'Mengapa AI Menjadi Kunci Kesuksesan Customer Service Modern di WhatsApp',
        'slug' => 'ai-kunci-kesuksesan-customer-service',
        'category' => 'AI Tech',
        'image' => 'blog/blog_ai_kunci_kesuksesan_cs.png',
        'content' => 'Dunia Customer Service (CS) telah berevolusi. Pelanggan kini tidak lagi bersedia menunggu lama di telepon atau email; mereka menginginkan solusi yang cepat dan praktis melalui aplikasi pesan singkat seperti WhatsApp. Kecerdasan Buatan (AI) telah menjadi kunci utama untuk menjawab ekspektasi tersebut secara efektif.\n\nImplementasi AI dalam CS modern memungkinkan sistem untuk menangani ribuan pertanyaan secara simultan tanpa penurunan kualitas layanan. Berbeda dengan sistem otomatis biasa yang seringkali membingungkan pelanggan, AI generasi terbaru mampu melakukan percakapan alami yang cerdas. Ia bisa memberikan rekomendasi produk, membantu proses troubleshooting, bahkan menangani keluhan pelanggan dengan bahasa yang sopan dan menenangkan.\n\nBagi perusahaan, ini berarti penghematan biaya operasional yang signifikan sambil tetap meningkatkan kepuasan pelanggan (Customer Satisfaction Score). AiWhat hadir untuk menjembatani kesenjangan teknologi ini, memberikan akses bagi bisnis skala apa pun untuk memiliki sistem CS kelas dunia yang didukung AI.'
    ],
    [
        'title' => 'Panduan Lengkap Menggunakan WhatsApp Marketing untuk UMKM di Tahun 2024',
        'slug' => 'panduan-whatsapp-marketing-umkm-2024',
        'category' => 'Marketing',
        'image' => 'blog/blog_panduan_wa_marketing_umkm_2024.png',
        'content' => 'Tahun 2024 membawa tantangan baru sekaligus peluang besar bagi UMKM di Indonesia. WhatsApp tetap menjadi aplikasi pesan paling populer, menjadikannya kanal pemasaran paling potensial untuk menjangkau target pasar secara langsung. Namun, strategi "asal sebar pesan" sudah tidak lagi efektif dan berisiko membuat nomor Anda diblokir.\n\nPanduan sukses WhatsApp Marketing untuk UMKM dimulai dengan segmentasi database yang tepat. Anda perlu mengenal siapa pelanggan Anda dan apa yang mereka butuhkan. Langkah selanjutnya adalah menggunakan alat bantu seperti AiWhat untuk melakukan personalisasi pesan secara masal. Pesan yang dipersonalisasi—menyebutkan nama pelanggan atau riwayat pembelian mereka—memiliki tingkat keterbacaan (open rate) hingga 90% lebih tinggi dibandingkan pesan broadcast biasa.\n\nSelain itu, konsistensi adalah kunci. Jangan hanya menghubungi pelanggan saat Anda ingin berjualan. Berikan nilai tambah seperti tips bermanfaat atau informasi produk terbaru secara berkala. Dengan strategi yang terukur dan bantuan teknologi automasi, UMKM bisa bersaing dengan brand besar dalam memperebutkan perhatian pelanggan di layar ponsel mereka.'
    ],
    [
        'title' => 'Tips Membuat Template Pesan Broadcast yang Menarik dan Soft-Selling',
        'slug' => 'tips-template-broadcast-soft-selling',
        'category' => 'Copywriting',
        'image' => 'blog/blog_tips_template_broadcast_soft_selling.png',
        'content' => 'Pernahkah Anda menerima pesan broadcast di WhatsApp dan langsung menghapusnya karena terasa terlalu agresif? Itu adalah contoh "hard-selling" yang kurang tepat. Di dunia digital yang berisik, teknik "soft-selling" melalui copywriting yang cerdas jauh lebih dihargai oleh pelanggan.\n\nTips pertama dalam membuat template broadcast yang menarik adalah mulai dengan kalimat pembuka yang personal dan berempati. Alih-alih langsung menawarkan produk, mulailah dengan menanyakan kabar atau memberikan solusi atas masalah yang mungkin dihadapi pelanggan. Gunakan bahasa yang santai namun tetap profesional, seolah-olah Anda sedang berbicara dengan seorang teman.\n\nKedua, berikan penawaran yang eksklusif dan terbatas. Gunakan prinsip kelangkaan (scarcity) untuk mendorong tindakan tanpa terkesan memaksa. Misalnya, "Khusus hari ini, kami ada diskon tambahan untuk pelanggan setia seperti Kakak." Terakhir, pastikan Call to Action (CTA) Anda jelas dan mudah dilakukan. Dengan platform AiWhat, Anda bisa menyimpan berbagai template ini dan mengirimkannya secara terjadwal untuk hasil yang optimal.'
    ],
    [
        'title' => 'Cara Mengelola Ribuan Kontak Pelanggan dengan Mudah Menggunakan Fitur CRM AiWhat',
        'slug' => 'kelola-ribuan-kontak-crm-aiwhat',
        'category' => 'CRM',
        'image' => 'blog/blog_kelola_ribuan_kontak_crm_aiwhat.png',
        'content' => 'Banyak pebisnis kewalahan bukan karena kekurangan pelanggan, tapi karena ketidakmampuan mengelola data pelanggan yang sudah ada. Bayangkan jika Anda memiliki ribuan kontak di WhatsApp tanpa label atau catatan riwayat; Anda akan kesulitan melakukan follow-up dan akhirnya kehilangan banyak peluang closing.\n\nFitur CRM (Customer Relationship Management) dari AiWhat dirancang untuk menyelesaikan masalah klasik ini. Dengan CRM kami, setiap kontak pelanggan dapat dikategorikan secara otomatis berdasarkan perilaku mereka—apakah mereka pelanggan baru, sedang bertanya-tanya, atau pelanggan setia yang sudah sering belanja. Anda bisa menambahkan catatan khusus pada setiap profil pelanggan, sehingga CS Anda selalu tahu konteks pembicaraan sebelumnya.\n\nManajemen data yang rapi adalah kunci untuk melakukan kampanye pemasaran yang tertarget. Dengan CRM AiWhat, Anda tidak lagi melakukan "blind marketing", melainkan strategi berbasis data yang akurat. Hal ini tidak hanya menghemat waktu admin Anda, tapi juga memberikan kesan profesional di mata pelanggan Anda.'
    ],
    [
        'title' => 'Mengoptimalkan Retensi Pelanggan Melalui Notifikasi Pengingat Otomatis di WhatsApp',
        'slug' => 'optimalkan-retensi-pelanggan-notifikasi',
        'category' => 'Strategi',
        'image' => 'blog/blog_optimalkan_retensi_pelanggan_notifikasi.png',
        'content' => 'Mendapatkan pelanggan baru biayanya jauh lebih mahal daripada mempertahankan pelanggan lama. Inilah alasan mengapa "Customer Retention" atau retensi pelanggan sangat krusial bagi keberlangsungan bisnis. Salah satu alat paling efektif untuk meningkatkan retensi adalah melalui notifikasi pengingat otomatis di WhatsApp.\n\nDengan AiWhat, Anda bisa menyetel pengingat otomatis untuk berbagai keperluan, seperti pengingat pembayaran yang belum diselesaikan, notifikasi perpanjangan layanan, atau sekadar ucapan selamat ulang tahun kepada pelanggan. Pesan-pesan kecil namun perhatian ini sangat efektif membuat pelanggan merasa dihargai dan diingat oleh brand Anda.\n\nStatistik menunjukkan bahwa pelanggan yang mendapatkan perhatian berkala memiliki kemungkinan 50% lebih besar untuk melakukan pembelian ulang. Otomatisasi memastikan tidak ada pelanggan yang terlewatkan, sementara personalisasi memastikan pesan tetap terasa manusiawi. Mulailah mengoptimalkan retensi pelanggan Anda hari ini dan lihat bagaimana bisnis Anda bertumbuh secara organik.'
    ],
    [
        'title' => 'WhatsApp Biasa vs WhatsApp API: Mana yang Terbaik untuk Bisnis Anda?',
        'slug' => 'whatsapp-api-vs-biasa-perbandingan',
        'category' => 'Edukasi',
        'image' => 'blog/blog_whatsapp_api_vs_biasa_perbandingan.png',
        'content' => 'Banyak pemilik bisnis bingung menentukan apakah mereka cukup menggunakan WhatsApp Business biasa atau harus beralih ke WhatsApp Business API (WABA). Memang keduanya memiliki tujuan yang sama untuk bisnis, namun fitur dan skalabilitasnya sangat berbeda.\n\nWhatsApp Business biasa cocok untuk bisnis mikro dengan volume chat yang rendah. Namun, ia memiliki batasan seperti hanya bisa digunakan di sedikit perangkat dan berisiko banned jika melakukan pengiriman pesan masal secara tidak wajar. Di sisi lain, WhatsApp Business API (WABA) yang disediakan oleh Meta adalah solusi kelas enterprise. WABA memungkinkan satu nomor digunakan oleh puluhan agen sekaligus, memiliki centang hijau (Verified Badge), dan bisa diintegrasikan dengan sistem chatbot AI yang canggih.\n\nMelalui AiWhat, kami menyediakan integrasi untuk kedua jenis akun tersebut. Kami membantu Anda meminimalkan risiko banned pada akun biasa melalui fitur rotasi device, sekaligus menyediakan akses resmi ke Meta Cloud API bagi bisnis yang sudah siap naik kelas. Pilihan ada di tangan Anda, tergantung pada skala dan target pertumbuhan bisnis Anda ke depan.'
    ],
    [
        'title' => 'Cara Menghindari Banned WhatsApp Saat Melakukan Blast Pesan ke Pelanggan Baru',
        'slug' => 'cara-menghindari-banned-whatsapp-blast',
        'category' => 'Keamanan',
        'image' => 'blog/blog_menghindari_banned_wa_blast.png',
        'content' => 'Ketakutan terbesar pelaku WhatsApp Marketing adalah nomor mereka terkena blokir atau "banned" oleh pihak WhatsApp. Hal ini biasanya terjadi karena aktivitas pengiriman pesan yang dianggap spam oleh algoritma keamanan WhatsApp. Namun, bukan berarti Anda tidak bisa melakukan blast pesan; Anda hanya perlu melakukannya dengan cara yang benar dan aman.\n\nSalah satu cara utama menghindari banned adalah dengan menerapkan jeda waktu (delay) yang acak di setiap pengiriman pesan. Jangan mengirim ribuan pesan dalam satu detik yang sama. AiWhat memiliki fitur cerdas yang mensimulasikan perilaku manusia dalam mengirim pesan, sehingga tidak terbaca sebagai aktivitas bot oleh WhatsApp.\n\nSelain itu, pastikan konten pesan Anda relevan dan memberikan opsi bagi penerima untuk berhenti berlangganan (Unsubscribe). Melaporkan pesan sebagai spam oleh pengguna jauh lebih berbahaya bagi kesehatan nomor Anda daripada deteksi algoritma. Dengan teknik rotasi device dan manajemen konten yang tepat di AiWhat, Anda bisa melakukan kampanye pemasaran dengan rasa aman dan hasil yang maksimal.'
    ],
    [
        'title' => 'Inovasi Terbaru: Menggabungkan Kecerdasan Buatan dengan Chat WhatsApp untuk Closing Lebih Cepat',
        'slug' => 'inovasi-ai-whatsapp-closing-cepat',
        'category' => 'AI Tech',
        'image' => 'blog/blog_inovasi_ai_closing_cepat.png',
        'content' => 'Inovasi tidak pernah berhenti, dan di tahun ini, penggabungan antara Kecerdasan Buatan (AI) dengan aplikasi chat menjadi tren paling panas di dunia bisnis. Bukan lagi sekadar asisten virtual sederhana, AI masa kini mampu berperan sebagai tenaga sales handal yang bekerja langsung di dalam WhatsApp Anda.\n\nBayangkan sebuah sistem yang bisa menjawab keberatan pelanggan (handling objections), memberikan rekomendasi produk berdasarkan kebutuhan, hingga memandu proses checkout secara otomatis sampai terjadi pembayaran. Inilah inovasi yang kami hadirkan di AiWhat. Dengan menghubungkan basis pengetahuan bisnis Anda (Data Source) ke AI kami, AI tersebut akan belajar tentang produk Anda dan mampu menjawab pertanyaan sekompleks apa pun.\n\nKecepatan dalam menjawab pertanyaan teknis seringkali menjadi faktor penentu "closing". Pelanggan yang mendapatkan jawaban akurat secara instan akan memiliki tingkat kepercayaan yang jauh lebih tinggi. Dengan inovasi AI dari AiWhat, Anda tidak hanya mempermudah kerja admin, tapi secara aktif mempercepat siklus penjualan dan meningkatkan profitabilitas bisnis Anda.'
    ],
];

$startDate = new DateTime('2026-05-13 09:00:00');

foreach ($articles as $index => $art) {
    $publishDate = clone $startDate;
    $publishDate->modify("+{$index} days");
    
    // 1. Create Article Entry
    BlogArticle::updateOrCreate(
        ['slug' => $art['slug']],
        [
            'title' => $art['title'],
            'published_at' => $publishDate,
            'views' => rand(5, 20)
        ]
    );

    // 2. Create Blade View
    $viewPath = "/www/wwwroot/aiwhat.in/aiweb/resources/views/blog-{$art['slug']}.blade.php";
    $content = $art['content'];
    $title = $art['title'];
    $image = $art['image'];
    $category = $art['category'];
    $formattedDate = $publishDate->format('d F Y');

    $html = <<<HTML
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{$title} - AiWhat</title>
    <meta name="description" content="Baca artikel lengkap tentang {$title} dan bagaimana AiWhat dapat membantu bisnis Anda.">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        body { font-family: 'Inter', sans-serif; background: #fff; color: #333; line-height: 1.8; }
        .post-header { padding: 60px 0; background: #f8fafc; text-align: center; }
        .post-content { max-width: 900px; margin: -50px auto 100px; background: white; padding: 50px; border-radius: 20px; box-shadow: 0 10px 40px rgba(0,0,0,0.08); }
        .post-meta { color: #64748b; font-size: 0.95rem; margin-bottom: 20px; font-weight: 500; }
        .cta-box { background: linear-gradient(135deg, #eff6ff 0%, #dbeafe 100%); padding: 40px; border-radius: 20px; border-left: 6px solid #2563eb; margin: 50px 0; }
        h1 { font-weight: 800; margin-bottom: 25px; color: #1e293b; font-size: 2.8rem; }
        h2 { font-weight: 700; margin-top: 40px; margin-bottom: 20px; color: #1e293b; }
        .img-fluid { border-radius: 20px; margin-bottom: 40px; box-shadow: 0 5px 15px rgba(0,0,0,0.1); }
        p { margin-bottom: 25px; font-size: 1.1rem; color: #475569; }
        .navbar { box-shadow: 0 2px 10px rgba(0,0,0,0.05); }
    </style>
    @include("partials.meta-pixel")
</head>
<body>
    <nav class="navbar navbar-expand-lg navbar-dark bg-dark sticky-top">
        <div class="container">
            <a class="navbar-brand" href="{{ url('/') }}">
                <img src="{{ url('/') }}/assets/img/logo-aiwhat-transparent.png" height="35" alt="AiWhat Logo">
            </a>
            <div class="collapse navbar-collapse" id="navbarNav">
                <ul class="navbar-nav ms-auto">
                    <li class="nav-item"><a class="nav-link" href="{{ url('/') }}">Beranda</a></li>
                    <li class="nav-item"><a class="nav-link active" href="{{ url('/blog') }}">Blog</a></li>
                    <li class="nav-item"><a class="nav-link" href="{{ url('/login') }}">Masuk</a></li>
                </ul>
            </div>
        </div>
    </nav>

    <header class="post-header">
        <div class="container">
            <div class="post-meta">{$category} &bull; {$formattedDate}</div>
            <h1>{$title}</h1>
        </div>
    </header>

    <header class="container text-center mt-n5" style="z-index: 10; position: relative;">
         <img src="{{ url('/') }}/assets/img/{$image}" class="img-fluid" style="max-width: 800px;" alt="{$title}">
    </header>

    <main class="container">
        <article class="post-content">
            
            <p>{nl2br($content)}</p>

            <div class="cta-box text-center">
                <h3 class="fw-bold text-primary mb-3">Siap Melejitkan Bisnis Anda dengan AI?</h3>
                <p class="mb-4">Bergabunglah dengan ribuan pebisnis yang telah menggunakan AiWhat untuk mengotomatisasi penjualan dan layanan pelanggan mereka.</p>
                <a href="{{ url('/') }}#harga" class="btn btn-primary btn-lg px-5 py-3 rounded-pill shadow">Mulai Sekarang Gratis</a>
            </div>

            <h2>Kesimpulan</h2>
            <p>Implementasi teknologi di waktu yang tepat adalah pembeda antara bisnis yang bertahan dan bisnis yang berkembang. Dengan solusi dari AiWhat, Anda siap menghadapi tantangan pasar modern dengan lebih percaya diri.</p>
        </article>
    </main>

    <footer class="bg-dark text-white py-5 text-center">
        <div class="container">
            <p class="mb-0">&copy; 2026 - AiWhat Indonesia. Powered by Advanced AI Technology.</p>
        </div>
    </footer>
</body>
</html>
HTML;

    file_put_contents($viewPath, $html);
    echo "Created: {$art['slug']}\n";
}

echo "Articles generated and scheduled successfully.\n";
