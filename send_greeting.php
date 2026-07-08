<?php

use Illuminate\Support\Facades\Mail;
use Illuminate\Foundation\Application;

define('LARAVEL_START', microtime(true));

// Bootstrap Laravel
require __DIR__ . '/vendor/autoload.php';
$app = require_once __DIR__ . '/bootstrap/app.php';
$kernel = $app->make(Illuminate\Contracts\Console\Kernel::class);
$kernel->bootstrap();

$to = 'lisonahmad@gmail.com';
$subject = 'Selamat Hari Raya Idul Fitri 1447 H / 2026 M - CV Pairing Sarana Jaya';
$html = file_get_contents('/root/.gemini/antigravity/brain/48abd88f-bf1c-422f-bce8-a32577a3f31d/idul_fitri_email.html');

// We expect the image to be named gambar_idul_fitri.jpg or png in the public dir
// Wait, I should instruct the user to upload it, or just use a placeholder path for now
$imagePath = __DIR__ . '/public/gambar_idul_fitri.png'; 

if (!file_exists($imagePath)) {
    // Fallback to the generated image if they haven't uploaded the new one yet
    $imagePath = __DIR__ . '/public/idul_fitri_greeting.png';
}

try {
    Mail::html($html, function ($message) use ($to, $subject) {
        $message->to($to)
            ->subject($subject);
    });
    echo "Email sent successfully to $to\n";
} catch (\Exception $e) {
    echo "Failed to send email: " . $e->getMessage() . "\n";
}
