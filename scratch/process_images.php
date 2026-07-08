<?php

$images = [
    'tinggalkan_cara_manual' => '/root/.gemini/antigravity-ide/brain/13784fe7-edca-439a-9185-8a0f8f2de009/tinggalkan_cara_manual_1782451127863.png',
    'satu_dashboard_semua' => '/root/.gemini/antigravity-ide/brain/13784fe7-edca-439a-9185-8a0f8f2de009/satu_dashboard_semua_1782451137184.png',
    'pencarian_data_konversi' => '/root/.gemini/antigravity-ide/brain/13784fe7-edca-439a-9185-8a0f8f2de009/pencarian_data_konversi_1782451148438.png',
    'pembeli_ke_pelanggan_setia' => '/root/.gemini/antigravity-ide/brain/13784fe7-edca-439a-9185-8a0f8f2de009/pembeli_ke_pelanggan_setia_1782451157780.png',
];

$logoPath = '/www/wwwroot/aiwhat.in/aiweb/public/assets/img/new-logo-aiwhat.png';
$fontPath = '/usr/share/fonts/opentype/ipafont-gothic/ipag.ttf';

$logo = imagecreatefrompng($logoPath);
imagealphablending($logo, true);
imagesavealpha($logo, true);
$logoWidth = imagesx($logo);
$logoHeight = imagesy($logo);

// Scale logo to a reasonable size (e.g. 200px width)
$targetLogoWidth = 250;
$targetLogoHeight = ($logoHeight / $logoWidth) * $targetLogoWidth;
$resizedLogo = imagecreatetruecolor($targetLogoWidth, $targetLogoHeight);
imagealphablending($resizedLogo, false);
imagesavealpha($resizedLogo, true);
$transparent = imagecolorallocatealpha($resizedLogo, 255, 255, 255, 127);
imagefilledrectangle($resizedLogo, 0, 0, $targetLogoWidth, $targetLogoHeight, $transparent);
imagecopyresampled($resizedLogo, $logo, 0, 0, 0, 0, $targetLogoWidth, $targetLogoHeight, $logoWidth, $logoHeight);

$phoneNumber = "Hubungi Kami: 08112663637";

foreach ($images as $name => $path) {
    if (!file_exists($path)) {
        echo "File not found: $path\n";
        continue;
    }
    
    $baseImage = imagecreatefromjpeg($path);
    imagealphablending($baseImage, true);
    imagesavealpha($baseImage, true);
    
    $bgWidth = imagesx($baseImage);
    $bgHeight = imagesy($baseImage);
    
    // Add logo to top right
    $margin = 30;
    $logoX = $bgWidth - $targetLogoWidth - $margin;
    $logoY = $margin;
    imagecopy($baseImage, $resizedLogo, $logoX, $logoY, 0, 0, $targetLogoWidth, $targetLogoHeight);
    
    // Add phone number at the bottom center
    $fontSize = 32;
    $bbox = imagettfbbox($fontSize, 0, $fontPath, $phoneNumber);
    $textWidth = abs($bbox[4] - $bbox[0]);
    $textHeight = abs($bbox[5] - $bbox[1]);
    
    // Create a semi-transparent black background pill for the text
    $paddingX = 40;
    $paddingY = 20;
    $pillWidth = $textWidth + ($paddingX * 2);
    $pillHeight = $textHeight + ($paddingY * 2);
    $pillX = ($bgWidth - $pillWidth) / 2;
    $pillY = $bgHeight - $pillHeight - $margin;
    
    $blackAlpha = imagecolorallocatealpha($baseImage, 0, 0, 0, 50); // 50/127 alpha
    // Draw rounded rectangle manually by drawing circles at edges and rectangle in between
    $radius = $pillHeight / 2;
    imagefilledellipse($baseImage, $pillX + $radius, $pillY + $radius, $pillHeight, $pillHeight, $blackAlpha);
    imagefilledellipse($baseImage, $pillX + $pillWidth - $radius, $pillY + $radius, $pillHeight, $pillHeight, $blackAlpha);
    imagefilledrectangle($baseImage, $pillX + $radius, $pillY, $pillX + $pillWidth - $radius, $pillY + $pillHeight, $blackAlpha);
    
    // White text
    $white = imagecolorallocate($baseImage, 255, 255, 255);
    $textX = $pillX + $paddingX;
    $textY = $pillY + $paddingY + $textHeight - 4; // Adjust baseline
    
    imagettftext($baseImage, $fontSize, 0, $textX, $textY, $white, $fontPath, $phoneNumber);
    
    $outputPath = "/www/wwwroot/aiwhat.in/aiweb/public/img/blog/aiwhat_article_{$name}_v2.png";
    imagepng($baseImage, $outputPath);
    imagedestroy($baseImage);
    echo "Generated: $outputPath\n";
}

echo "Done.\n";
