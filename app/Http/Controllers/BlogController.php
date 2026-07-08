<?php

namespace App\Http\Controllers;

use App\Models\BlogArticle;
use Illuminate\Http\Request;
use Inertia\Inertia;
use Illuminate\Support\Facades\Auth;

class BlogController extends Controller
{
    public function publicIndex()
    {
        $articles = BlogArticle::where('published_at', '<=', now())
            ->orderBy('published_at', 'desc')
            ->select('id', 'title', 'title_en', 'slug', 'category', 'thumbnail', 'content_id', 'published_at')
            ->paginate(12);

        $metaMapping = [
            'ramadhan-otomasi-whatsapp' => ['category' => 'Trending', 'image' => 'blog/ramadhan-ai-automation.png'],
            '5-cara-meningkatkan-penjualan-whatsapp' => ['category' => 'Marketing', 'image' => 'blog/strategi-jualan-whatsapp.jpg'],
            'apa-itu-crm-whatsapp-dan-manfaatnya' => ['category' => 'Tutorial', 'image' => 'pic-1.png'],
            'tips-auto-reply-whatsapp-bisnis' => ['category' => 'Automasi', 'image' => 'pic-2.png'],
            'anti-blokir-whatsapp-bisnis' => ['category' => 'Keamanan', 'image' => 'blog/anti-blokir-whatsapp.png'],
            'psikologi-closing-whatsapp' => ['category' => 'Copywriting', 'image' => 'blog/psikologi-closing-whatsapp.png'],
            'trust-whatsapp-business' => ['category' => 'Branding', 'image' => 'blog/trust-whatsapp-business.png'],
            'apa-itu-reply-status-whatsapp' => ['category' => 'Fitur Baru', 'image' => 'blog/apa-itu-reply-status-whatsapp.png'],
            'fungsi-nomor-dikeculikan-whatsapp' => ['category' => 'Privasi', 'image' => 'blog/fungsi-nomor-dikecualikan-whatsapp.png'],
            'ucapan-idul-fitri-1447h-2026' => ['category' => 'Event', 'image' => 'blog/ucapan-idul-fitri-1447h-2026.png'],
            'ai-customer-service-otomatis' => ['category' => 'AI Tech', 'image' => 'blog/ai-customer-service-otomatis.png'],
            'kesalahan-broadcast-whatsapp' => ['category' => 'Tips', 'image' => 'blog/kesalahan-broadcast-whatsapp.jpg'],
            'rahasia-wa-marketing-anti-blokir' => ['category' => 'Keamanan', 'image' => 'blog/rahasia-wa-marketing-anti-blokir.png'],
            'strategi-follow-up-whatsapp' => ['category' => 'Sales', 'image' => 'blog/strategi-follow-up-whatsapp.jpg'],
            'whatsapp-business-api-vs-biasa' => ['category' => 'Edukasi', 'image' => 'blog/whatsapp-api-comparison.jpg'],
            // New Automated Articles
            'melejitkan-omzet-pasca-lebaran-dengan-automasi-whatsapp' => ['category' => 'Marketing', 'image' => 'blog/blog_melejitkan_omzet_premium.png'],
            '5-tanda-bisnis-membutuhkan-chatbot-ai' => ['category' => 'AI Tech', 'image' => 'blog/blog_tanda_butuh_chatbot_premium.png'],
            'cara-elegan-menghadapi-komplain-pelanggan-aiwhat' => ['category' => 'Customer Service', 'image' => 'blog/blog_handle_komplain_premium.png'],
            'rahasia-broadcast-whatsapp-ribuan-tanpa-blokir' => ['category' => 'Keamanan', 'image' => 'blog/blog_broadcast_anti_blokir_premium.png'],
            'membangun-loyalitas-pelanggan-crm-whatsapp' => ['category' => 'CRM', 'image' => 'blog/blog_loyalitas_pelanggan_premium.png'],
            'teknik-copywriting-hypnosell-closing-kilat' => ['category' => 'Copywriting', 'image' => 'blog/blog_copywriting_hypnosell_premium.png'],
            'integrasi-whatsapp-marketplace-sinkronisasi-stok' => ['category' => 'E-commerce', 'image' => 'blog/blog_integrasi_marketplace_premium.png'],
            'tambah-device-dan-rotate-whatsapp' => ['category' => 'Fitur Utama', 'image' => 'blog/whatsapp-api-comparison.jpg'],
            'automasi-whatsapp-akhir-pekan' => ['category' => 'Strategi', 'image' => 'blog/automasi-akhir-pekan.png'],
            'inovasi-ai-customer-service' => ['category' => 'AI Tech', 'image' => 'blog/ai-customer-service-otomatis.png'],
            'cara-mengatasi-whatsapp-terblokir' => ['category' => 'Keamanan', 'image' => 'blog/anti-blokir-whatsapp.png'],
            'maksimalkan-grup-whatsapp-fitur-scrape-blast' => ['category' => 'Fitur Baru', 'image' => 'blog/whatsapp-group-scrape-feature.png'],
            'wa-marketing-umkm' => ['category' => 'Marketing', 'image' => 'blog/wa-marketing-umkm.png'],
            'keamanan-akun-whatsapp' => ['category' => 'Keamanan', 'image' => 'blog/keamanan-wa.png'],
            'fitur-unggulan-aiwhat' => ['category' => 'Fitur Utama', 'image' => 'blog/fitur-aiwhat.png'],
            'peran-ai-customer-experience' => ['category' => 'AI Tech', 'image' => 'blog/ai-experience.png'],
            'personalisasi-pesan-whatsapp' => ['category' => 'Strategi', 'image' => 'blog/personalisasi-wa.png'],
            'etika-broadcast-whatsapp' => ['category' => 'Edukasi', 'image' => 'blog/etika-broadcast.png'],
            'analisis-data-wa-marketing' => ['category' => 'Tutorial', 'image' => 'blog/analisis-data-wa.png'],
            'cara-meningkatkan-penjualan-auto-reply' => ['category' => 'Sales', 'image' => 'blog/blog_penjualan_naik_auto_reply.png'],
            'strategi-chatbot-whatsapp-24-7' => ['category' => 'Automasi', 'image' => 'blog/blog_strategi_chatbot_24_7.png'],
            'ai-kunci-kesuksesan-customer-service' => ['category' => 'AI Tech', 'image' => 'blog/blog_ai_kunci_kesuksesan_cs.png'],
            'panduan-whatsapp-marketing-umkm-2024' => ['category' => 'Marketing', 'image' => 'blog/blog_panduan_wa_marketing_umkm_2024.png'],
            'tips-template-broadcast-soft-selling' => ['category' => 'Copywriting', 'image' => 'blog/blog_tips_template_broadcast_soft_selling.png'],
            'kelola-ribuan-kontak-crm-aiwhat' => ['category' => 'CRM', 'image' => 'blog/blog_kelola_ribuan_kontak_crm_aiwhat.png'],
            'optimalkan-retensi-pelanggan-notifikasi' => ['category' => 'Strategi', 'image' => 'blog/blog_optimalkan_retensi_pelanggan_notifikasi.png'],
            'whatsapp-api-vs-biasa-perbandingan' => ['category' => 'Edukasi', 'image' => 'blog/blog_whatsapp_api_vs_biasa_perbandingan.png'],
            'cara-menghindari-banned-whatsapp-blast' => ['category' => 'Keamanan', 'image' => 'blog/blog_menghindari_banned_wa_blast.png'],
            'inovasi-ai-whatsapp-closing-cepat' => ['category' => 'AI Tech', 'image' => 'blog/blog_inovasi_ai_closing_cepat.png'],
            'aiwhat-builder-landingpage' => ['category' => 'Fitur Utama', 'image' => 'ai_images/aiwhat_landingpage_1780180952112.png'],
            'aiwhat-social-automator' => ['category' => 'Fitur Utama', 'image' => 'ai_images/aiwhat_social_1780180969708.png'],
            'whatsapp-blast-crm' => ['category' => 'Fitur Utama', 'image' => 'ai_images/aiwhat_whatsapp_1780180983686.png'],
            'ai-image-generator' => ['category' => 'Fitur Utama', 'image' => 'ai_images/aiwhat_aigenerator_1780180995029.png'],
            'whatsapp-auto-reply-chatbot' => ['category' => 'Fitur Utama', 'image' => 'ai_images/aiwhat_autoreply_1780181008165.png'],
            'data-extractor-lead-scraper' => ['category' => 'Fitur Utama', 'image' => 'ai_images/aiwhat_extractor_1780181458408.png'],
            'manajemen-pos-kasir' => ['category' => 'Fitur Utama', 'image' => 'ai_images/aiwhat_pos_1780181469686.png'],
            'digital-product-catalog' => ['category' => 'Fitur Utama', 'image' => 'ai_images/aiwhat_catalog_1780181482823.png'],
            'manajemen-tim-agen' => ['category' => 'Fitur Utama', 'image' => 'ai_images/aiwhat_team_1780181495551.png'],
            'broadcast-berkala-terjadwal' => ['category' => 'Fitur Utama', 'image' => 'ai_images/aiwhat_broadcast_1780181510478.png'],
            'multi-device-whatsapp' => ['category' => 'Fitur Utama', 'image' => 'ai_images/aiwhat_multidevice_1780181523843.png'],
            'analytics-laporan-lengkap' => ['category' => 'Fitur Utama', 'image' => 'ai_images/aiwhat_analytics_1780181538336.png'],
            'link-in-bio-biolink' => ['category' => 'Fitur Utama', 'image' => 'ai_images/aiwhat_biolink_1780181556022.png'],
            'all-in-one-digital-growth-ecosystem' => ['category' => 'Fitur Utama', 'image' => 'ai_images/aiwhat_ecosystem_1780181568483.png'],
            'apa-itu-aiwhat-pengenalan' => ['category' => 'Pengenalan', 'image' => 'ai_images/aiwhat_intro1_1780183780162.png'],
            'mengapa-umkm-wajib-pakai-aiwhat' => ['category' => 'Pengenalan', 'image' => 'ai_images/aiwhat_intro2_1780183798595.png'],
        ];

        $articles->getCollection()->transform(function ($article) use ($metaMapping) {
            $meta = $metaMapping[$article->slug] ?? [
                'category' => $article->category ?: 'WhatsApp Marketing', 
                'image' => $article->thumbnail ?: 'blog-1.png'
            ];
            $article->category = $meta['category'];
            $article->thumbnail = $meta['image'];
            $article->excerpt = strip_tags(substr($article->content_id, 0, 150)) . '...';
            return $article;
        });

        return view('blog-index', compact('articles'));
    }

    public function index()
    {
        $is_master_admin = Auth::user()->email === 'admin@aiwhat.in';

        $query = BlogArticle::orderBy('published_at', 'desc');
        
        if (!$is_master_admin) {
            $query->where('published_at', '<=', now());
        }

        $articles = $query->get()->map(function($article) {
            return [
                'id' => $article->id,
                'title' => $article->title,
                'slug' => $article->slug,
                'url' => url('/blog/' . $article->slug),
                'views' => $article->views,
                'published_at' => $article->published_at ? $article->published_at->format('d-m-Y') : '-',
                'status' => $article->published_at > now() ? 'Scheduled' : 'Published'
            ];
        });

        return Inertia::render('BlogAdmin', [
            'articles' => $articles,
            'is_master_admin' => $is_master_admin,
            'is_superadmin' => Auth::user()->role_id === 1
        ]);
    }

    public function show($slug)
    {
        $article = BlogArticle::where('slug', $slug)->first();
        
        if ($article) {
            // Check if published
            if ($article->published_at > now() && (!Auth::check() || Auth::user()->role_id !== 1)) {
                abort(404);
            }
            $article->increment('views');
            
            return view('blog-single', compact('article'));
        }

        abort(404);
    }
}
