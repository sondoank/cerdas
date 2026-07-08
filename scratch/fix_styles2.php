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
        
        // Justify text
        $content = str_replace(
            '.blog-content p { font-size: 1.1rem; margin-bottom: 20px; }', 
            '.blog-content p { font-size: 1.1rem; margin-bottom: 20px; text-align: justify; }', 
            $content
        );
        
        // Adjust width to 1100px instead of 100%
        $content = str_replace(
            'width: 100%; max-width: 100%;', 
            'max-width: 1100px;', 
            $content
        );
        
        file_put_contents($path, $content);
        echo "Updated $file\n";
    }
}

echo "All files updated.\n";
