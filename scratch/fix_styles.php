<?php

$dir = __DIR__ . '/../resources/views/';
$files = [
    'blog-aiwhat-builder-landingpage.blade.php',
    'blog-aiwhat-social-automator.blade.php',
    'blog-whatsapp-blast-crm.blade.php',
    'blog-ai-image-generator.blade.php',
    'blog-whatsapp-auto-reply-chatbot.blade.php',
    'blog-data-extractor-lead-scraper.blade.php',
    'blog-manajemen-pos-kasir.blade.php',
    'blog-digital-product-catalog.blade.php',
    'blog-manajemen-tim-agen.blade.php',
    'blog-broadcast-berkala-terjadwal.blade.php',
    'blog-multi-device-whatsapp.blade.php',
    'blog-analytics-laporan-lengkap.blade.php',
    'blog-link-in-bio-biolink.blade.php',
    'blog-all-in-one-digital-growth-ecosystem.blade.php',
    'blog-apa-itu-aiwhat-pengenalan.blade.php',
    'blog-mengapa-umkm-wajib-pakai-aiwhat.blade.php'
];

foreach ($files as $file) {
    $path = $dir . $file;
    if (file_exists($path)) {
        $content = file_get_contents($path);
        
        // Fix typo in manajemen-tim-agen
        $content = str_replace('background: background: linear-gradient', 'background: linear-gradient', $content);
        
        // Change max-width from 850px to 100% (full width)
        $content = str_replace('max-width: 850px;', 'width: 100%; max-width: 100%;', $content);
        
        file_put_contents($path, $content);
        echo "Updated $file\n";
    }
}

echo "All files updated.\n";
