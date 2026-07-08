<?php
require __DIR__.'/vendor/autoload.php';
$app = require_once __DIR__.'/bootstrap/app.php';
$kernel = $app->make(Illuminate\Contracts\Console\Kernel::class);
$kernel->bootstrap();

use Illuminate\Support\Facades\Mail;

$html = "
<div style='font-family: Arial, sans-serif; color: #333; line-height: 1.6;'>
    <p>Yth. Pelanggan Setia,</p>

    <p>Kami ingin menginformasikan bahwa tim teknis kami baru saja melakukan pembaruan besar pada sistem inti (<em>Core API</em>) WhatsApp Gateway. Pembaruan ini secara khusus difokuskan untuk meningkatkan kestabilan koneksi secara signifikan dan mengatasi kendala \"logout otomatis\" atau koneksi terputus yang mungkin Anda alami belakangan ini.</p>

    <p>Dengan implementasi sistem terbaru ini, layanan WhatsApp Gateway akan menjadi jauh lebih stabil, responsif, dan dapat diandalkan untuk kebutuhan operasional Anda.</p>

    <p>Namun, untuk memastikan agar setiap akun dapat tersinkronisasi dengan sistem kami yang baru, seluruh sesi koneksi sebelumnya telah kami <em>reset</em> secara otomatis dari server.</p>

    <p><strong style='color: #d9534f;'>Tindakan yang Perlu Anda Lakukan:</strong><br>
    Agar layanan Auto-Reply, Gateway, maupun Blast Anda dapat kembali berjalan optimal, kami memohon kesediaan Anda untuk melakukan <strong>Tautkan Ulang (Re-scan QR Code)</strong> pada perangkat Anda.</p>

    <p><strong>Langkah-langkah Re-scan:</strong></p>
    <ol>
        <li>Silakan <em>login</em> ke dashboard Anda melalui situs web AIWhat.</li>
        <li>Buka menu <strong>Device / Perangkat</strong>.</li>
        <li>Jika status perangkat belum OFFLINE, klik ikon <strong>Restart/Putuskan Koneksi</strong> terlebih dahulu.</li>
        <li>Klik ikon <strong>Scan QR</strong> dan pindai (<em>scan</em>) QR code yang muncul menggunakan menu \"Perangkat Tertaut / Linked Devices\" pada aplikasi WhatsApp Anda.</li>
    </ol>

    <p>Setelah proses <em>scan</em> selesai, koneksi WhatsApp Anda akan sepenuhnya menggunakan sistem terbaru yang jauh lebih stabil.</p>

    <p>Kami memohon maaf atas ketidaknyamanan sinkronisasi ulang ini. Pembaruan ini kami lakukan semata-mata komitmen kami untuk terus memberikan kualitas layanan terbaik bagi bisnis Anda.</p>

    <p>Jika Anda mengalami kesulitan atau membutuhkan panduan lebih lanjut, jangan ragu untuk membalas email ini atau menghubungi tiket dukungan pelanggan kami.</p>

    <p>Terima kasih atas pengertian dan kepercayaan Anda menggunakan layanan kami.</p>

    <br>
    <p>Salam Hormat,</p>
    <p><strong>Tim Support / IT Division</strong><br>
    AIWhat</p>
</div>
";

try {
    Mail::html($html, function($message) {
        $message->to('lisonahmad@gmail.com')
                ->subject('[PENTING] Pembaruan Sistem Inti WhatsApp API & Tindakan yang Diperlukan');
    });
    echo "Email berhasil dikirim ke lisonahmad@gmail.com!\n";
} catch (\Exception $e) {
    echo "Gagal mengirim email: " . $e->getMessage() . "\n";
}
