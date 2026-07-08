<?php

require dirname(__DIR__).'/vendor/autoload.php';
$app = require_once dirname(__DIR__).'/bootstrap/app.php';
$kernel = $app->make(Illuminate\Contracts\Console\Kernel::class);
$kernel->bootstrap();

use App\Models\User;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\Log;

$htmlContent = "
<div style='font-family: Arial, sans-serif; color: #333; line-height: 1.6; max-width: 600px; margin: auto; border: 1px solid #ddd; padding: 20px; border-radius: 10px;'>
    <div style='text-align: center; margin-bottom: 20px;'>
        <img src='https://aiwhat.in/assets/img/new-logo-aiwhat.png' alt='AiWhat Logo' style='width: 200px;'>
    </div>
    <h2 style='color: #2a5298;'>Halo Sahabat AiWhat, Persiapkan Bisnis Anda untuk Eskalasi!</h2>
    <p>Kami sangat antusias untuk mengumumkan bahwa mulai besok, kami akan merilis seri artikel eksklusif mengenai <strong>Ekosistem Pertumbuhan Digital AiWhat</strong> setiap paginya (pukul 08:00 WIB).</p>
    
    <p>Pastikan Anda tidak melewatkan seri edukasi berikut ini:</p>
    
    <div style='background-color: #f9f9f9; padding: 15px; border-radius: 10px; margin: 10px 0; border-left: 5px solid #f59e0b;'>
        <h4 style='margin: 0; color: #2a5298;'>Hari 1 (Besok):</h4>
        <p style='margin: 5px 0 0 0;'>Tinggalkan Cara Manual: Bagaimana AI Customer Service AiWhat Menghemat Waktu & Biaya Operasional Anda</p>
    </div>
    
    <div style='background-color: #f9f9f9; padding: 15px; border-radius: 10px; margin: 10px 0; border-left: 5px solid #10b981;'>
        <h4 style='margin: 0; color: #2a5298;'>Hari 2:</h4>
        <p style='margin: 5px 0 0 0;'>Satu Dashboard untuk Semua: Mengelola Penjualan, Kasir (POS), dan Follow-Up Pelanggan Tanpa Ribet</p>
    </div>
    
    <div style='background-color: #f9f9f9; padding: 15px; border-radius: 10px; margin: 10px 0; border-left: 5px solid #3b82f6;'>
        <h4 style='margin: 0; color: #2a5298;'>Hari 3:</h4>
        <p style='margin: 5px 0 0 0;'>Dari Pencarian Data Hingga Konversi: Rahasia Mendapatkan Ribuan Leads Tertarget dalam Hitungan Menit</p>
    </div>
    
    <div style='background-color: #f9f9f9; padding: 15px; border-radius: 10px; margin: 10px 0; border-left: 5px solid #8b5cf6;'>
        <h4 style='margin: 0; color: #2a5298;'>Hari 4:</h4>
        <p style='margin: 5px 0 0 0;'>Mengubah Pembeli Sesekali Menjadi Pelanggan Setia: Strategi CRM WhatsApp Modern untuk UMKM</p>
    </div>

    <div style='text-align: center; margin-top: 30px;'>
        <a href='https://aiwhat.in/blog' style='background: #2a5298; color: white; padding: 12px 25px; text-decoration: none; font-weight: bold; border-radius: 50px; display: inline-block;'>KUNJUNGI BLOG AIWHAT</a>
    </div>
    
    <p style='font-size: 14px; color: #666; margin-top: 30px;'>Nantikan artikel pertamanya besok pagi. Terima kasih telah menjadi bagian dari komunitas AiWhat!</p>
    <hr style='border: none; border-top: 1px solid #eee; margin: 20px 0;'>
    <p style='font-size: 12px; color: #999; text-align: center;'>&copy; 2026 AiWhat.in - All Rights Reserved.</p>
</div>
";

$count = 0;

User::whereNotNull('email')->chunk(50, function ($users) use ($htmlContent, &$count) {
    foreach ($users as $user) {
        if (!filter_var($user->email, FILTER_VALIDATE_EMAIL)) {
            continue;
        }
        
        try {
            Mail::html($htmlContent, function($message) use ($user) {
                $message->to($user->email)
                        ->subject('🚀 Seri Edukasi Terbaru: Ekosistem Pertumbuhan Digital AiWhat');
            });
            $count++;
            echo "Sent to: {$user->email}\n";
        } catch (\Exception $e) {
            echo "Failed for {$user->email}: " . $e->getMessage() . "\n";
            Log::error("Failed to send teaser to {$user->email}: " . $e->getMessage());
        }
    }
});

echo "Successfully sent teaser email to $count users.\n";
