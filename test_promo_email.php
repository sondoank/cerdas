<?php
require __DIR__.'/vendor/autoload.php';
$app = require_once __DIR__.'/bootstrap/app.php';
$kernel = $app->make(Illuminate\Contracts\Console\Kernel::class);
$kernel->bootstrap();

use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\DB;

// Ambil user spesifik untuk TEST
$expiredUsers = DB::table('users')
    ->where('email', 'lisonahmad@gmail.com')
    ->select('id', 'email', 'name')
    ->groupBy('id', 'email', 'name')
    ->get();

$total = $expiredUsers->count();
if ($total === 0) {
    // Jika tidak ada di database, kita buat object manual untuk test
    $expiredUsers = [
        (object) [
            'id' => 9999,
            'email' => 'lisonahmad@gmail.com',
            'name' => 'Lison Ahmad (TEST)'
        ]
    ];
}

echo "Memulai pengiriman TEST Promo Pelanggan Setia ke lisonahmad@gmail.com...\n";

$htmlTemplate = "
<div style='font-family: Arial, sans-serif; color: #333; line-height: 1.6; max-width: 600px; margin: auto; border: 1px solid #ddd; padding: 20px; border-radius: 10px;'>
    
    <div style='text-align: center; margin-bottom: 20px;'>
        <img src='https://aiwhat.in/assets/img/promo_flyer_aiwhat.png' alt='Promo Pelanggan Setia' style='width: 100%%; max-width: 560px; height: auto; border-radius: 10px; box-shadow: 0 4px 10px rgba(0,0,0,0.1);'>
    </div>

    <h2 style='color: #2a5298; text-align: center; margin-top: 0;'>Halo Teruntuk %s, Pelanggan Setia AIWhat!</h2>

    <p style='font-size: 16px; text-align: justify;'>Kami menyadari bahwa masa aktif langganan Anda telah berakhir. Oleh karena itu, sebagai bentuk apresiasi kami atas kepercayaan Anda sebelumnya, kami memberikan penawaran eksklusif <strong>PROMO PELANGGAN SETIA</strong> khusus untuk Anda!</p>

    <div style='background-color: #fce4ec; padding: 15px; border-left: 5px solid #d81b60; border-radius: 5px; text-align: center; margin: 20px 0;'>
        <h1 style='margin: 0; color: #d81b60;'>HANYA Rp 900.000</h1>
        <h3 style='margin: 5px 0 0; font-weight: bold;'>Akses PENUH 1 Tahun (12 Bulan)</h3>
    </div>

    <p style='font-size: 16px; text-align: center;'>Penawaran ini <strong>sangat terbatas</strong> dan hanya berlaku hingga tanggal <strong>30 Maret 2026</strong>.</p>

    <div style='text-align: center; margin: 30px 0;'>
        <a href='https://aiwhat.in/promo-pelanggan-setia' style='background: linear-gradient(135deg, #1e3c72 0%%, #2a5298 100%%); color: white; padding: 15px 30px; text-decoration: none; font-size: 18px; font-weight: bold; border-radius: 50px; display: inline-block; box-shadow: 0 4px 10px rgba(0,0,0,0.2);'>📢 KLAIM PROMO SEKARANG</a>
    </div>

    <p style='font-size: 14px; color: #666; text-align: justify;'>Cukup klik tombol di atas, masukkan email terdaftar Anda, dan selesaikan pembayaran. Akun Anda akan langsung <strong>aktif otomatis</strong> tanpa perlu konfirmasi manual!</p>

    <br>
    <p style='font-size: 15px;'>Salam hangat,<br>
    <strong>Tim AIWhat</strong></p>
</div>
";

$successCount = 0;
$failCount = 0;

foreach ($expiredUsers as $user) {
    if (!filter_var($user->email, FILTER_VALIDATE_EMAIL)) {
        echo "Email tidak valid: {$user->email}\n";
        continue;
    }

    $htmlContent = sprintf($htmlTemplate, $user->name ?: 'Pelanggan');

    try {
        Mail::html($htmlContent, function($message) use ($user) {
            $message->to($user->email)
                    ->subject('[TESTING] Spesial Untuk Anda: Promo Re-Aktivasi Pelanggan Setia AIWhat! 🚀');
        });
        echo "Terkirim ke: {$user->email}\n";
        $successCount++;
    } catch (\Exception $e) {
        echo "Gagal mengirim ke {$user->email}: " . $e->getMessage() . "\n";
        $failCount++;
    }
}

echo "\nPengiriman TEST Promo selesai!\n";
