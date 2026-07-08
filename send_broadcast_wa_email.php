<?php
require __DIR__.'/vendor/autoload.php';
$app = require_once __DIR__.'/bootstrap/app.php';
$kernel = $app->make(Illuminate\Contracts\Console\Kernel::class);
$kernel->bootstrap();

use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\DB;

// Ambil semua email unik dari user yang punya device aktif (exp_date > now)
$activeUsers = DB::table('users')
    ->join('devices', 'users.id', '=', 'devices.user_id')
    ->where('devices.exp_date', '>', now())
    ->whereNotNull('users.email')
    ->select('users.id', 'users.email', 'users.name')
    ->groupBy('users.id', 'users.email', 'users.name')
    ->get();

$total = $activeUsers->count();
echo "Memulai pengiriman ke $total pengguna aktif...\n";

$htmlTemplate = "
<div style='font-family: Arial, sans-serif; color: #333; line-height: 1.6;'>
    <p>Yth. %s,</p>

    <p>Kami ingin menginformasikan bahwa tim teknis kami baru saja melakukan pembaruan besar pada sistem inti (<em>Core API</em>) WhatsApp Gateway. Pembaruan ini secara khusus difokuskan untuk meningkatkan kestabilan koneksi secara signifikan dan mengatasi kendala \"logout otomatis\" atau koneksi terputus yang mungkin Anda alami belakangan ini.</p>

    <p>Dengan implementasi sistem terbaru ini, layanan WhatsApp Gateway akan menjadi jauh lebih stabil, responsif, dan dapat diandalkan untuk kebutuhan operasional Anda.</p>

    <p>Namun, untuk memastikan agar setiap akun dapat tersinkronisasi dengan sistem kami yang baru, seluruh sesi koneksi sebelumnya telah kami <em>reset</em> secara otomatis dari server.</p>

    <p><strong style='color: #d9534f;'>Tindakan yang Perlu Anda Lakukan:</strong><br>
    Agar layanan Auto-Reply, Gateway, maupun Blast Anda dapat kembali berjalan optimal, kami memohon kesediaan Anda untuk melakukan <strong>Tautkan Ulang (Re-scan QR Code)</strong> pada perangkat Anda.</p>

    <p><strong>Langkah-langkah Re-scan:</strong></p>
    <ol>
        <li>Silakan login ke dashboard Anda melalui situs web AIWhat.</li>
        <li>Buka menu <strong>Device / Perangkat</strong>.</li>
        <li>Jika status perangkat belum OFFLINE, klik ikon <strong>Restart/Putuskan Koneksi</strong> terlebih dahulu.</li>
        <li>Klik ikon <strong>Scan QR</strong> dan pindai (scan) QR code yang muncul menggunakan menu \"Perangkat Tertaut / Linked Devices\" pada aplikasi WhatsApp Anda.</li>
    </ol>

    <p>Setelah proses scan selesai, koneksi WhatsApp Anda akan sepenuhnya menggunakan sistem terbaru yang jauh lebih stabil.</p>

    <p>Kami memohon maaf atas ketidaknyamanan sinkronisasi ulang ini. Pembaruan ini kami lakukan semata-mata komitmen kami untuk terus memberikan kualitas layanan terbaik bagi bisnis Anda.</p>

    <p>Jika Anda mengalami kesulitan atau membutuhkan panduan lebih lanjut, jangan ragu untuk membalas email ini atau menghubungi tiket dukungan pelanggan kami.</p>

    <p>Terima kasih atas pengertian dan kepercayaan Anda menggunakan layanan kami.</p>

    <br>
    <p>Salam Hormat,</p>
    <p><strong>Tim Support / IT Division</strong><br>
    AIWhat</p>
</div>
";

$successCount = 0;
$failCount = 0;

foreach ($activeUsers as $user) {
    if (!filter_var($user->email, FILTER_VALIDATE_EMAIL)) {
        echo "Email tidak valid: {$user->email}\n";
        continue;
    }

    $htmlContent = sprintf($htmlTemplate, $user->name ?: 'Pelanggan Setia');

    try {
        Mail::html($htmlContent, function($message) use ($user) {
            $message->to($user->email)
                    ->subject('[PENTING] Pembaruan Sistem Inti WhatsApp API & Tindakan yang Diperlukan');
        });
        echo "Terkirim ke: {$user->email}\n";
        $successCount++;
    } catch (\Exception $e) {
        echo "Gagal mengirim ke {$user->email}: " . $e->getMessage() . "\n";
        $failCount++;
    }
    
    // Memberikan delay 1 detik untuk menghindari limit pengiriman
    sleep(1);
}

echo "\nPengiriman selesai!\n";
echo "Sukses: $successCount\n";
echo "Gagal: $failCount\n";
