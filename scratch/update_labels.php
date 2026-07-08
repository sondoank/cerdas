<?php

$file = '/www/wwwroot/aiwhat.in/aiweb/Modules/Whatsapp/Pages/Kontak.vue';
$content = file_get_contents($file);

// Replace label text-dark with the icon's color
$pattern = '/<label class="form-label fw-semibold text-dark small mb-1">\s*<i class="([^"]+) (text-[a-z]+|style=\"color:[^\"]+\")"><\/i>/s';

$content = preg_replace_callback($pattern, function($matches) {
    $iconClass = $matches[1];
    $colorProp = $matches[2]; // e.g., 'text-primary' or 'style="color:#8b5cf6;"'

    if (strpos($colorProp, 'text-') === 0) {
        $colorClass = $colorProp;
        return '<label class="form-label fw-semibold ' . $colorClass . ' small mb-1">' . "\n" . '                                    <i class="' . $iconClass . ' me-1 ' . $colorProp . '"></i>';
    } else {
        // inline style
        return '<label class="form-label fw-semibold small mb-1" ' . $colorProp . '>' . "\n" . '                                    <i class="' . $iconClass . ' me-1" ' . $colorProp . '"></i>';
    }
}, $content);

// Also handle the case where me-1 is before text-primary
$pattern2 = '/<label class="form-label fw-semibold text-dark small mb-1">\s*<i class="([^"]+)\s+me-1\s+(text-[a-z]+)"><\/i>/s';
$content = preg_replace_callback($pattern2, function($matches) {
    $iconClass = $matches[1];
    $colorProp = $matches[2]; 
    return '<label class="form-label fw-semibold ' . $colorProp . ' small mb-1">' . "\n" . '                                    <i class="' . $iconClass . ' me-1 ' . $colorProp . '"></i>';
}, $content);

$pattern3 = '/<label class="form-label fw-semibold text-dark small mb-1">\s*<i class="([^"]+)\s+me-1"\s+(style="color:[^"]+")><\/i>/s';
$content = preg_replace_callback($pattern3, function($matches) {
    $iconClass = $matches[1];
    $colorProp = $matches[2]; 
    return '<label class="form-label fw-semibold small mb-1" ' . $colorProp . '>' . "\n" . '                                    <i class="' . $iconClass . ' me-1" ' . $colorProp . '"></i>';
}, $content);

file_put_contents($file, $content);
echo "Labels updated.\n";
