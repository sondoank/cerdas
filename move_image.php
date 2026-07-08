<?php
$source = '/root/.gemini/antigravity/brain/7c6c6d60-77b5-456e-9d88-d99cc3dd14d1/crm_main_hero_v2_1778919971409.png';
$dest = '/www/wwwroot/aiwhat.in/aiweb/public/assets/img/crm-final.png';
if (file_exists($source)) {
    if (copy($source, $dest)) {
        chmod($dest, 0644);
        echo "Success: File copied to $dest";
    } else {
        echo "Error: Failed to copy file.";
    }
} else {
    echo "Error: Source file not found at $source";
}
