<?php
require __DIR__ . '/../vendor/autoload.php';
$app = require_once __DIR__ . '/../bootstrap/app.php';
$kernel = $app->make(Illuminate\Contracts\Console\Kernel::class);
$kernel->bootstrap();

use App\Models\BlogArticle;
use Carbon\Carbon;

$articles = [
    'aiwhat-builder-landingpage' => 'AiWhat Builder LandingPage',
    'aiwhat-social-automator' => 'AiWhat Social Automator',
    'whatsapp-blast-crm' => 'WhatsApp Blast & CRM',
    'ai-image-generator' => 'AI Image Generator',
    'whatsapp-auto-reply-chatbot' => 'WhatsApp Auto Reply / Chatbot',
    'data-extractor-lead-scraper' => 'Data Extractor / Lead Scraper',
    'manajemen-pos-kasir' => 'Manajemen POS & Kasir',
    'digital-product-catalog' => 'Digital Product Catalog',
    'manajemen-tim-agen' => 'Manajemen Tim & Agen',
    'broadcast-berkala-terjadwal' => 'Broadcast Berkala (Schedule Message)',
    'multi-device-whatsapp' => 'Multi-Device WhatsApp',
    'analytics-laporan-lengkap' => 'Analytics & Laporan Lengkap',
    'link-in-bio-biolink' => 'Link in Bio (Biolink)',
    'all-in-one-digital-growth-ecosystem' => 'All-in-One Digital Growth Ecosystem',
    'apa-itu-aiwhat-pengenalan' => 'Apa Itu AiWhat? (Pengenalan Platform)',
    'mengapa-umkm-wajib-pakai-aiwhat' => 'Mengapa UMKM Wajib Pakai AiWhat? (Problem-Solution)'
];

// Determine if we start today or tomorrow based on current time
// Time in Jakarta is 06:52 AM, so today's 12:00 PM is valid.
$startDate = Carbon::today('Asia/Jakarta')->setTime(12, 0, 0);

$i = 0;
foreach ($articles as $slug => $title) {
    // Schedule for $startDate + $i days
    $publishDate = $startDate->copy()->addDays($i);
    // Convert to UTC as Laravel typically stores UTC
    $publishDate->setTimezone('UTC');
    
    // Check if it already exists
    $existing = BlogArticle::where('slug', $slug)->first();
    if ($existing) {
        $existing->update([
            'title' => $title,
            'published_at' => $publishDate,
            'is_notified' => false
        ]);
        echo "Updated {$slug} for {$publishDate->format('Y-m-d H:i:s')} UTC (Asia/Jakarta: {$publishDate->copy()->setTimezone('Asia/Jakarta')->format('Y-m-d H:i:s')})\n";
    } else {
        BlogArticle::create([
            'slug' => $slug,
            'title' => $title,
            'published_at' => $publishDate,
            'views' => 0,
            'is_notified' => false
        ]);
        echo "Created {$slug} for {$publishDate->format('Y-m-d H:i:s')} UTC (Asia/Jakarta: {$publishDate->copy()->setTimezone('Asia/Jakarta')->format('Y-m-d H:i:s')})\n";
    }
    $i++;
}

echo "Done seeding 16 scheduled articles.\n";
