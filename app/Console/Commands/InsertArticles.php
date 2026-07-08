<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use Carbon\Carbon;

class InsertArticles extends Command
{
    protected $signature = 'insert:articles';
    protected $description = 'Insert the 10 AI articles';

    public function handle()
    {
        $articles = [
            [
                'title' => 'Rahasia Follow-up Anti Bocor: Mengubah Cold Leads Menjadi Pelanggan Loyal',
                'img' => 'artikel_1_leads_1781654395622.png',
                'content' => '<p>Tahukah Anda bahwa lebih dari 44% tenaga penjual menyerah hanya setelah satu kali follow-up? Padahal, statistik membuktikan bahwa 80% penjualan membutuhkan setidaknya lima kali panggilan lanjutan. Masalah utama yang sering dihadapi bisnis adalah bocornya data prospek (leads) karena tidak adanya sistem pelacakan yang terpusat.</p><p>Dengan menggunakan <strong>Sistem CRM AiWhat</strong>, setiap prospek yang masuk akan otomatis dicatat dan dijadwalkan untuk proses follow-up. Tidak akan ada lagi pelanggan potensial yang terabaikan karena buku catatan manual yang hilang atau chat yang tenggelam. Kelola pipa penjualan Anda dari satu dasbor!</p>',
                'category' => 'Pemasaran & Penjualan'
            ],
            [
                'title' => 'Anatomi Landing Page yang Menjual: Tingkatkan Konversi Iklan',
                'img' => 'artikel_2_landingpage_1781654404198.png',
                'content' => '<p>Anda sudah menghabiskan jutaan rupiah untuk iklan, tapi penjualannya masih stagnan? Kemungkinan besar masalahnya ada pada Landing Page (Halaman Penjualan) Anda. Sebuah halaman penjualan yang baik harus memiliki kombinasi headline yang memikat, deskripsi produk yang jelas, dan tombol Call-to-Action (CTA) yang menggugah.</p><p>Membuat landing page yang profesional seringkali terdengar seperti pekerjaan rumit yang membutuhkan bantuan programmer ahli. Namun, dengan fitur <strong>Smart Landing Page Builder dari AiWhat</strong>, Anda bisa mendesain halaman berkonversi tinggi hanya dalam hitungan menit menggunakan sistem drag-and-drop.</p>',
                'category' => 'Pemasaran & Penjualan'
            ],
            [
                'title' => 'Revolusi Customer Service: Melayani Ribuan Chat 24/7',
                'img' => 'artikel_3_ai_cs_1781654414720.png',
                'content' => '<p>Di era digital yang serba cepat ini, pelanggan mengharapkan balasan instan kapan saja. Sayangnya, mempekerjakan staf layanan pelanggan (Customer Service) untuk berjaga selama 24 jam penuh sangat membebani biaya operasional perusahaan.</p><p>Inilah saatnya Anda mengimplementasikan <strong>AI CS Automator AiWhat</strong>. Robot cerdas bertenaga AI ini mampu memahami konteks pertanyaan pelanggan, merespons seketika, dan melayani ribuan pesan masuk secara bersamaan tanpa lelah. Biarkan manusia fokus pada negosiasi transaksi, dan biarkan AI mengurus pertanyaan umum pelanggan Anda.</p>',
                'category' => 'Customer Service'
            ],
            [
                'title' => 'Kerja Cerdas, Bukan Keras: Bagaimana Fitur AI Menghemat 20 Jam Waktu Operasional',
                'img' => 'artikel_4_time_saving_1781654424007.png',
                'content' => '<p>Seorang pengusaha sukses tidak menghabiskan waktunya untuk melakukan pekerjaan berulang secara manual. "Kerja cerdas, bukan keras" bukanlah sekadar jargon, melainkan strategi mutlak agar bisnis dapat scale-up (berkembang pesat).</p><p>Ekosistem otomasi cerdas <strong>AiWhat</strong> didesain secara khusus untuk mengambil alih pekerjaan administratif harian Anda. Dari merekap pesanan, mencatat stok, hingga membalas pesan, semuanya ditangani otomatis. Bebaskan setidaknya 20 jam waktu operasional Anda setiap minggu untuk beristirahat, atau untuk memikirkan strategi ekspansi yang lebih besar.</p>',
                'category' => 'Otomatisasi & AI'
            ],
            [
                'title' => 'Sinkronisasi Data Pelanggan dan Kasir: Menghindari Human Error di Bisnis Retail',
                'img' => 'artikel_5_pos_1781654432734.png',
                'content' => '<p>Selisih stok barang dan perbedaan laporan keuangan seringkali terjadi akibat pencatatan manual (human error). Dalam dunia ritel yang bergerak cepat, sistem kasir yang lambat dan rentan salah bisa berakibat fatal pada kepercayaan pelanggan.</p><p><strong>AiWhat Smart POS</strong> hadir menyatukan manajemen inventory, transaksi kasir, dan database pelanggan dalam satu ekosistem waktu-nyata (real-time). Ketika satu produk terjual secara offline melalui kasir, stok di toko online juga akan langsung otomatis terpotong. Sinkronisasi ini membuat bisnis Anda lebih kredibel dan dapat diandalkan!</p>',
                'category' => 'POS & Retail'
            ],
            [
                'title' => 'Mengelola HRD dan Absensi Secara Modern dan Otomatis',
                'img' => 'artikel_6_hrd_1781654442861.png',
                'content' => '<p>Merekap absensi dengan mesin sidik jari lama di akhir bulan seringkali menjadi mimpi buruk bagi tim HRD (Personalia). Belum lagi urusan menghitung lembur, pemotongan izin, dan distribusi slip gaji karyawan.</p><p>Beralihlah ke <strong>Sistem HRD AiWhat</strong>! Sistem ini memungkinan absensi cerdas langsung dari smartphone karyawan dengan pelacakan lokasi akurat. Proses penggajian kini hanya membutuhkan beberapa kali klik, memastikan transparansi penuh dan kepuasan tim dalam bekerja.</p>',
                'category' => 'HRD & Absensi'
            ],
            [
                'title' => 'Melacak Arus Kas Secara Otomatis untuk Mencegah Kebocoran',
                'img' => 'artikel_7_finance_1781654451324.png',
                'content' => '<p>Arus kas (Cashflow) adalah urat nadi bisnis. Banyak UMKM bangkrut bukan karena tidak memiliki pembeli, melainkan karena mereka tidak menyadari ke mana perginya uang mereka akibat manajemen keuangan yang berantakan.</p><p>Dengan <strong>Modul Keuangan AiWhat</strong>, setiap uang yang masuk melalui penjualan dan setiap uang yang keluar untuk biaya operasional akan otomatis tercatat menjadi Laporan Laba Rugi berstandar akuntansi. Anda bisa tidur tenang karena Anda selalu mengontrol pergerakan finansial Anda secara real-time.</p>',
                'category' => 'Keuangan'
            ],
            [
                'title' => 'Mengambil Keputusan Bisnis Cepat Menggunakan Dasbor Analitik',
                'img' => 'artikel_8_analytics_1781654460064.png',
                'content' => '<p>Memimpin bisnis tanpa melihat data ibarat menyetir mobil dengan mata tertutup. Intuisi memang penting, namun data analitik akan memberikan pijakan yang kokoh sebelum Anda mengeksekusi kampanye pemasaran berikutnya.</p><p>Di <strong>Dasbor AiWhat</strong>, Anda dapat melihat visualisasi grafis tentang produk mana yang paling laris, tren pengunjung harian, hingga staf mana yang mencetak penjualan terbanyak. Ambil langkah bisnis yang taktis, terukur, dan berdampak maksimum dengan dukungan data cerdas.</p>',
                'category' => 'Dasbor & Analitik'
            ],
            [
                'title' => 'Penangkal Sindrom Software Fatigue: Bahayanya Menggunakan Banyak Aplikasi',
                'img' => 'artikel_9_software_1781654468487.png',
                'content' => '<p>Pernahkah Anda merasa kelelahan karena harus membuka 5 aplikasi berbeda hanya untuk memproses 1 pesanan? Berpindah layar dari WhatsApp, Excel, aplikasi absensi, ke aplikasi kasir dapat memicu Software Fatigue pada Anda maupun karyawan Anda.</p><p>Di sinilah letak keunggulan sejati <strong>AiWhat</strong>. Sebagai Super-App Business Ecosystem, AiWhat memusnahkan silo-silo data. Anda tidak perlu lagi membeli banyak lisensi aplikasi terpisah. Satu langganan, satu platform, untuk menyelesaikan setiap mata rantai operasi bisnis Anda secara mulus.</p>',
                'category' => 'Manajemen Bisnis'
            ],
            [
                'title' => 'Roadmap Transformasi Digital UMKM 2026 Menuju Korporat',
                'img' => 'artikel_10_roadmap_1781654476327.png',
                'content' => '<p>Dunia bisnis di tahun 2026 akan 100% bergerak ke arah digitalisasi yang didorong oleh Artificial Intelligence. Jika UMKM tidak beradaptasi dengan merapikan fondasi teknologi operasionalnya hari ini, mereka akan sangat tertinggal oleh kompetitor.</p><p>Transformasi tidak harus sulit. <strong>AiWhat</strong> siap menjadi partner Anda menuju era baru ini. Dengan teknologi skala Enterprise yang dirancang sedemikian mudah (ramah-UMKM), Anda dapat merampingkan SOP perusahaan Anda dari ujung ke ujung. Bersiaplah melompat dari bisnis kecil menjadi bisnis dengan standard korporat modern bersama AiWhat!</p>',
                'category' => 'Strategi Bisnis'
            ]
        ];

        foreach ($articles as $index => $article) {
            $publishDate = Carbon::now();
            if ($index > 0) {
                $publishDate = Carbon::now()->addDays($index)->setHour(9)->setMinute(0)->setSecond(0);
            }
            
            $fullContentId = '<div class="text-center mb-4"><img src="/img/blog/' . $article['img'] . '" class="img-fluid rounded" alt="' . $article['title'] . '" style="max-width: 100%;"></div>' . $article['content'];
            
            $result = DB::table('blog_articles')->insert([
                'title' => $article['title'],
                'title_en' => $article['title'],
                'slug' => Str::slug($article['title']),
                'content_id' => $fullContentId,
                'content_en' => $fullContentId,
                'meta_description_id' => Str::limit(strip_tags($article['content']), 150),
                'meta_description_en' => Str::limit(strip_tags($article['content']), 150),
                'thumbnail' => '/img/blog/' . $article['img'],
                'category' => $article['category'],
                'views' => 0,
                'is_notified' => 0,
                'published_at' => $publishDate,
                'created_at' => Carbon::now(),
                'updated_at' => Carbon::now()
            ]);
            
            $this->info("Inserted: " . $article['title'] . " (Result: " . ($result ? 'true' : 'false') . ")");
        }
        $this->info("Done");
    }
}
