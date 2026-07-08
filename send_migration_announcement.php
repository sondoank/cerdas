<?php

include 'vendor/autoload.php';
$app = include_once 'bootstrap/app.php';
$app->make(Illuminate\Contracts\Console\Kernel::class)->bootstrap();

use Illuminate\Support\Facades\Mail;
use App\Models\User;

// Ambil user yang masih aktif masa berlakunya
$users = User::where('exp_date', '>', now())->get();

$htmlContent = "
Halo Pengguna Setia <b>AIWhat.in</b>,<br><br>
Kami memiliki kabar gembira untuk Anda!<br><br>
Dalam upaya kami untuk terus memberikan layanan terbaik, saat ini tim teknis AIWhat.in sedang melakukan <b>upgrade infrastruktur besar-besaran</b> pada sistem inti WhatsApp Gateway kami.<br><br>
<b>Apa yang berubah?</b><br>
Kami melakukan pembaruan pada \"mesin\" utama sistem kami untuk memastikan Anda mendapatkan pengalaman yang jauh lebih baik, di antaranya:<br>
<ul>
    <li><b>Stabilitas Maksimal</b>: Koneksi yang jauh lebih stabil dan jarang terputus.</li>
    <li><b>Kecepatan Pengiriman</b>: Proses pengiriman pesan (Teks & Media) yang jauh lebih instan.</li>
    <li><b>Performa Handal</b>: Sistem kini sanggap menangani trafik pesan massal dengan lebih lancar tanpa kendala.</li>
</ul>
<br>
<b>Apa yang perlu Anda lakukan?</b><br>
Proses migrasi ini akan dilakukan secara bertahap. Selama proses ini berlangsung, mungkin akan ada sedikit penyesuaian pada dashboard Anda. Kami akan memberikan informasi lebih lanjut jika diperlukan tindakan seperti penyambungan ulang (Scan QR) nantinya.<br><br>
Upgrade ini adalah bentuk komitmen kami agar bisnis Anda tetap berjalan lancar dengan dukungan teknologi terbaru yang paling handal saat ini.<br><br>
Terima kasih atas kepercayaan Anda menggunakan AIWhat.in. Tunggu kejutan fitur-fitur baru setelah upgrade ini selesai!<br><br>
Salam hangat,<br><br>
<b>Manajemen AIWhat.in</b><br>
<i>Upgrade for Better Connection</i>
";

echo "Memulai pengiriman pengumuman ke " . $users->count() . " user aktif...\n";

foreach ($users as $user) {
    if (empty($user->email) || !filter_var($user->email, FILTER_VALIDATE_EMAIL)) {
        echo "Melewati email tidak valid: " . ($user->email ?? 'kosong') . "\n";
        continue;
    }
    
    try {
        Mail::send('mail.dynamic', ['htmlContent' => $htmlContent], function($m) use ($user) {
            $m->to($user->email)->subject('[PENTING] Peningkatan Infrastruktur & Upgrade Besar-besaran AIWhat.in 🚀');
        });
        echo "Berhasil dikirim ke: {$user->email}\n";
        
        // Jeda 0.5 detik agar tidak dianggap spam oleh mail server
        usleep(500000);
    } catch (\Exception $e) {
        echo "Gagal mengirim ke: {$user->email} | Error: " . $e->getMessage() . "\n";
    }
}

echo "\nPengiriman massal selesai!\n";
