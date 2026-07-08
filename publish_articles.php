<?php

/**
 * Script untuk menerbitkan 5 artikel WhatsApp Marketing
 * Run: php publish_articles.php
 */

require __DIR__.'/vendor/autoload.php';

$app = require_once __DIR__.'/bootstrap/app.php';
$app->make('Illuminate\Contracts\Console\Kernel')->bootstrap();

use App\Models\BlogArticle;
use Illuminate\Support\Facades\DB;

echo "🚀 Memulai publikasi 5 artikel WhatsApp Marketing...\n\n";

$articles = [
    [
        'title' => '10 Template Chat WhatsApp yang Mengubah Prospek Jadi Pembeli',
        'slug' => 'template-chat-whatsapp',
        'published_at' => now(),
        'views' => 0
    ],
    [
        'title' => '7 Kesalahan Fatal Broadcast WhatsApp yang Bikin Pelanggan Kabur',
        'slug' => 'kesalahan-broadcast-whatsapp',
        'published_at' => now(),
        'views' => 0
    ],
    [
        'title' => 'Strategi Follow-Up Pelanggan via WhatsApp Tanpa Terkesan Mengganggu',
        'slug' => 'strategi-follow-up-whatsapp',
        'published_at' => now(),
        'views' => 0
    ],
    [
        'title' => 'WhatsApp Business API vs WhatsApp Business Biasa: Mana yang Tepat untuk Bisnis Anda?',
        'slug' => 'whatsapp-business-api-vs-biasa',
        'published_at' => now(),
        'views' => 0
    ],
    [
        'title' => 'Cara Membuat Katalog Produk WhatsApp yang Menarik dan Meningkatkan Konversi',
        'slug' => 'katalog-produk-whatsapp',
        'published_at' => now(),
        'views' => 0
    ]
];

DB::beginTransaction();

try {
    foreach ($articles as $article) {
        // Cek apakah artikel sudah ada
        $existing = BlogArticle::where('slug', $article['slug'])->first();
        
        if ($existing) {
            echo "⚠️  Artikel '{$article['title']}' sudah ada (ID: {$existing->id})\n";
        } else {
            $created = BlogArticle::create($article);
            echo "✅ Artikel '{$article['title']}' berhasil dibuat (ID: {$created->id})\n";
        }
    }
    
    DB::commit();
    echo "\n🎉 Selesai! Semua artikel berhasil dipublikasikan.\n";
    echo "\n📊 Total artikel di database: " . BlogArticle::count() . "\n";
    
} catch (\Exception $e) {
    DB::rollBack();
    echo "\n❌ Error: " . $e->getMessage() . "\n";
    exit(1);
}
