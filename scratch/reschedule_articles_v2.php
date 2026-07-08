<?php
require '/www/wwwroot/aiwhat.in/aiweb/vendor/autoload.php';
$app = require_once '/www/wwwroot/aiwhat.in/aiweb/bootstrap/app.php';
$kernel = $app->make(Illuminate\Contracts\Console\Kernel::class);
$kernel->bootstrap();

use App\Models\BlogArticle;

$slugs = [
    'cara-meningkatkan-penjualan-auto-reply',
    'strategi-chatbot-whatsapp-24-7',
    'ai-kunci-kesuksesan-customer-service',
    'panduan-whatsapp-marketing-umkm-2024',
    'tips-template-broadcast-soft-selling',
    'kelola-ribuan-kontak-crm-aiwhat',
    'optimalkan-retensi-pelanggan-notifikasi',
    'whatsapp-api-vs-biasa-perbandingan',
    'cara-menghindari-banned-whatsapp-blast',
    'inovasi-ai-whatsapp-closing-cepat'
];

$startDate = new DateTime('2026-05-13 09:00:00');

foreach ($slugs as $index => $slug) {
    $article = BlogArticle::where('slug', $slug)->first();
    if ($article) {
        $date = clone $startDate;
        $date->modify("+{$index} days");
        $article->update(['published_at' => $date]);
        echo "Updated {$slug} to " . $date->format('Y-m-d H:i:s') . "\n";
    }
}
