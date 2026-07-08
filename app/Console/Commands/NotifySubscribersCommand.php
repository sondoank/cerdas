<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use App\Models\BlogArticle;
use App\Models\User;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\Log;

class NotifySubscribersCommand extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'blog:notify-subscribers';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Send email notifications to all members when a new article is published';

    /**
     * Execute the console command.
     */
    public function handle()
    {
        $articles = BlogArticle::where('published_at', '<=', now())
            ->where('is_notified', false)
            ->get();

        if ($articles->isEmpty()) {
            $this->info('No new articles to notify.');
            return;
        }

        foreach ($articles as $article) {
            $this->info("Notifying for article: {$article->title}");
            
            // Get all users with valid email
            User::whereNotNull('email')->chunk(100, function ($users) use ($article) {
                foreach ($users as $user) {
                    $this->sendEmail($user, $article);
                }
            });

            $article->update([
                'is_notified' => true,
                'notification_sent_at' => now()
            ]);
        }

        $this->info('All notifications sent successfully.');
    }

    protected function sendEmail($user, $article)
    {
        if (!filter_var($user->email, FILTER_VALIDATE_EMAIL)) {
            return;
        }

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

        $meta = $metaMapping[$article->slug] ?? ['image' => 'blog-1.png'];
        $imagePath = $meta['image'];
        $imageUrl = url('/assets/img/' . $imagePath);
        $url = url('/blog/' . $article->slug);
        
        $htmlContent = "
        <div style='font-family: Arial, sans-serif; color: #333; line-height: 1.6; max-width: 600px; margin: auto; border: 1px solid #ddd; padding: 20px; border-radius: 10px;'>
            <div style='text-align: center; margin-bottom: 20px;'>
                <img src='{$imageUrl}' alt='{$article->title}' style='width: 100%; border-radius: 10px; max-width: 560px;'>
            </div>
            <h2 style='color: #2a5298;'>Halo " . ($user->name ?? 'Pelanggan') . ", Ada Artikel Baru untuk Anda!</h2>
            <p>Kami baru saja menerbitkan artikel edukasi terbaru yang mungkin bermanfaat untuk bisnis Anda:</p>
            <div style='background-color: #f9f9f9; padding: 20px; border-radius: 10px; margin: 20px 0; border-left: 5px solid #2a5298;'>
                <h3 style='margin-top: 0;'>{$article->title}</h3>
                <p>Klik tombol di bawah ini untuk membaca selengkapnya di blog AiWhat.</p>
                <div style='text-align: center; margin-top: 25px;'>
                    <a href='{$url}' style='background: #2a5298; color: white; padding: 12px 25px; text-decoration: none; font-weight: bold; border-radius: 50px; display: inline-block;'>BACA ARTIKEL SEKARANG</a>
                </div>
            </div>
            <p style='font-size: 14px; color: #666;'>Terima kasih telah menjadi bagian dari komunitas AiWhat.</p>
            <hr style='border: none; border-top: 1px solid #eee; margin: 20px 0;'>
            <p style='font-size: 12px; color: #999; text-align: center;'>&copy; 2026 AiWhat.in - All Rights Reserved.</p>
        </div>
        ";

        try {
            Mail::html($htmlContent, function($message) use ($user, $article) {
                $message->to($user->email)
                        ->subject('🚀 Artikel Baru: ' . $article->title);
            });
        } catch (\Exception $e) {
            Log::error("Failed to send blog notification to {$user->email}: " . $article->title . " Error: " . $e->getMessage());
        }
    }
}
