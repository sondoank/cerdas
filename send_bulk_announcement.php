<?php

include 'vendor/autoload.php';
$app = include_once 'bootstrap/app.php';
$app->make(Illuminate\Contracts\Console\Kernel::class)->bootstrap();

use Illuminate\Support\Facades\Mail;
use App\Models\User;

$users = User::where('exp_date', '>', now())->get();

$htmlContent = "
Halo Sobat <b>AiWhat</b>,<br><br>
Kami punya kabar baik untuk kelancaran bisnis Anda!<br><br>
Di <b>AiWhat</b>, tujuan utama kami adalah memastikan asisten AI dan sistem pengiriman pesan Anda selalu siap melayani pelanggan tanpa gangguan. Untuk itu, kami baru saja melakukan <b>Peningkatan Sistem Besar-Besaran</b> pada koneksi WhatsApp kami.<br><br>
<b>Apa yang baru dan apa keuntungannya bagi Anda?</b><br><br>
1. <b>Koneksi \"Penyembuhan Mandiri\"</b>: Sekarang, jika koneksi internet di HP Anda sedang tidak stabil, sistem kami akan secara otomatis mencoba menyambung ulang di latar belakang. Anda tidak perlu lagi sering-sering melakukan scan ulang QR code.<br><br>
2. <b>Pengiriman Pesan Lebih Handal</b>: Jika pengiriman pesan sempat gagal karena gangguan sinyal sesaat, sistem kami akan mencoba mengirim ulang secara otomatis agar pesan tetap sampai ke pelanggan Anda.<br><br>
3. <b>Bebas Pemutusan \"Misterius\"</b>: Kami telah menghilangkan kendala sistem yang sebelumnya sering menyebabkan akun terputus sendiri secara mendadak. Kini, akun Anda akan tetap <i>online</i> selama HP Anda aktif.<br><br>
<b>Apa yang perlu Anda lakukan?</b><br>
Tidak ada langkah khusus yang perlu Anda lakukan. Update ini sudah aktif secara otomatis di akun Anda.<br><br>
Cukup pastikan WhatsApp di HP Anda tetap memiliki akses internet yang stabil agar performa asisten AI Anda tetap maksimal.<br><br>
Terima kasih telah mempercayakan layanan WhatsApp Marketing & AI Anda kepada kami. Kami akan terus berinovasi untuk mendukung kesuksesan bisnis Anda!<br><br>
Salam hangat,<br><br>
<b>Admin AiWhat.in</b><br>
<i>Selalu Terhubung, Selalu Melayani.</i>
";

echo "Starting bulk send to " . $users->count() . " users...\n";

foreach ($users as $user) {
    if (empty($user->email) || !filter_var($user->email, FILTER_VALIDATE_EMAIL)) {
        echo "Skipping invalid email: " . ($user->email ?? 'empty') . "\n";
        continue;
    }
    
    try {
        Mail::send('mail.dynamic', ['htmlContent' => $htmlContent], function($m) use ($user) {
            $m->to($user->email)->subject('[Kabar Gembira] Koneksi WhatsApp Anda Kini Lebih Stabil & Anti-Putus! 🚀');
        });
        echo "Sent successfully to: {$user->email}\n";
        // Small delay (0.5s) to be gentle on the SMTP server
        usleep(500000);
    } catch (\Exception $e) {
        echo "Failed to send to: {$user->email} | Error: " . $e->getMessage() . "\n";
    }
}

echo "Bulk sending complete.\n";
