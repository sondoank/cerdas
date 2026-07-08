<?php
/**
 * Script Email Notifikasi Artikel Baru - 8 Fitur AiWhat
 * Kirim ke: semua user (aktif + tidak aktif) + email manual
 *
 * Cara pakai: php send_email_artikel_fitur.php
 */

require __DIR__ . '/vendor/autoload.php';
$app    = require_once __DIR__ . '/bootstrap/app.php';
$kernel = $app->make(Illuminate\Contracts\Console\Kernel::class);
$kernel->bootstrap();

use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\DB;

// =============================================
// KONFIGURASI EMAIL TAMBAHAN (Manual)
// =============================================
$extraEmails = [
    ['email' => 'tdwresource@gmail.com',  'name' => 'Tim TDW Resource'],
    ['email' => 'ardansdahlan@gmail.com', 'name' => 'Ardans Dahlan'],
];

// =============================================
// AMBIL SEMUA USER (aktif + tidak aktif)
// =============================================
$allUsers = DB::table('users')
    ->whereNotNull('email')
    ->where('email', '!=', '')
    ->select('id', 'email', 'name')
    ->groupBy('id', 'email', 'name')
    ->get();

echo "📧 Total user di database : {$allUsers->count()} pengguna\n";
echo "📧 Email tambahan manual  : " . count($extraEmails) . " email\n\n";

// =============================================
// JADWAL 8 ARTIKEL (sesuai insert_artikel_fitur.php)
// =============================================
$articles = [
    [
        'judul'    => 'Buat Landing Page Profesional Tanpa Coding dalam Hitungan Menit dengan AiWhat Builder',
        'link'     => 'https://aiwhat.in/blog/aiwhat-builder-landing-page-tanpa-coding',
        'fitur'    => 'AiWhat Builder Landing Page',
        'tanggal'  => '7 Juli 2026',
        'icon'     => '🌐',
    ],
    [
        'judul'    => 'AiWhat Data Prospek: Cara Cerdas Kelola Database Calon Pelanggan Agar Tidak Ada yang Terlewat',
        'link'     => 'https://aiwhat.in/blog/aiwhat-data-prospek-kelola-database-calon-pelanggan',
        'fitur'    => 'AiWhat Data Prospek',
        'tanggal'  => '8 Juli 2026',
        'icon'     => '📊',
    ],
    [
        'judul'    => 'Stok Barang Tidak Pernah Lagi Minus atau Kelebihan: Kenali AiWhat Inventory',
        'link'     => 'https://aiwhat.in/blog/aiwhat-inventory-manajemen-stok-barang',
        'fitur'    => 'AiWhat Inventory',
        'tanggal'  => '9 Juli 2026',
        'icon'     => '📦',
    ],
    [
        'judul'    => 'AiWhat POS Kasir: Aplikasi Kasir Modern untuk UMKM yang Mudah Digunakan Siapa Saja',
        'link'     => 'https://aiwhat.in/blog/aiwhat-pos-kasir-aplikasi-kasir-umkm',
        'fitur'    => 'AiWhat POS Kasir',
        'tanggal'  => '10 Juli 2026',
        'icon'     => '🧾',
    ],
    [
        'judul'    => 'Bukan Hanya Catat Pemasukan: AiWhat Akuntansi untuk Laporan Keuangan Otomatis Bisnis Anda',
        'link'     => 'https://aiwhat.in/blog/aiwhat-akuntansi-laporan-keuangan-otomatis',
        'fitur'    => 'AiWhat Akuntansi',
        'tanggal'  => '11 Juli 2026',
        'icon'     => '💰',
    ],
    [
        'judul'    => 'Absensi Karyawan yang Akurat, Mudah, dan Anti-Kecurangan: Inilah AiWhat Absensi',
        'link'     => 'https://aiwhat.in/blog/aiwhat-absensi-karyawan-digital-anti-kecurangan',
        'fitur'    => 'AiWhat Absensi',
        'tanggal'  => '12 Juli 2026',
        'icon'     => '📍',
    ],
    [
        'judul'    => 'AiWhat HRD: Revolusi Pengelolaan SDM dari Rekrutmen hingga Penggajian dalam Satu Platform',
        'link'     => 'https://aiwhat.in/blog/aiwhat-hrd-pengelolaan-sdm-rekrutmen-penggajian',
        'fitur'    => 'AiWhat HRD',
        'tanggal'  => '13 Juli 2026',
        'icon'     => '👥',
    ],
    [
        'judul'    => 'AiWhat Toko Pintar: Buka Toko Online Profesional dan Terima Pesanan WhatsApp Otomatis',
        'link'     => 'https://aiwhat.in/blog/aiwhat-toko-pintar-toko-online-whatsapp-otomatis',
        'fitur'    => 'AiWhat Toko Pintar',
        'tanggal'  => '14 Juli 2026',
        'icon'     => '🛒',
    ],
];

// Buat daftar artikel untuk ditampilkan di email
$articleListHtml = '';
foreach ($articles as $a) {
    $articleListHtml .= "
    <tr>
        <td style='padding: 12px 16px; border-bottom: 1px solid #f0f0f0;'>
            <span style='font-size: 22px;'>{$a['icon']}</span>
        </td>
        <td style='padding: 12px 16px; border-bottom: 1px solid #f0f0f0;'>
            <strong style='color: #1a1a2e;'>{$a['fitur']}</strong><br>
            <a href='{$a['link']}' style='color: #4f46e5; text-decoration: none; font-size: 14px;'>{$a['judul']}</a><br>
            <small style='color: #888;'>🗓️ Terbit: {$a['tanggal']}</small>
        </td>
    </tr>";
}

// =============================================
// TEMPLATE EMAIL HTML
// =============================================
$htmlTemplate = "
<!DOCTYPE html>
<html lang='id'>
<head>
<meta charset='UTF-8'>
<meta name='viewport' content='width=device-width, initial-scale=1.0'>
</head>
<body style='margin:0; padding:0; background-color:#f5f7ff; font-family: Arial, sans-serif;'>

<div style='max-width: 620px; margin: 30px auto; background: #ffffff; border-radius: 16px; overflow: hidden; box-shadow: 0 4px 20px rgba(0,0,0,0.08);'>

    <!-- HEADER -->
    <div style='background: linear-gradient(135deg, #1a1a2e 0%%, #4f46e5 100%%); padding: 40px 30px; text-align: center;'>
        <img src='https://aiwhat.in/assets/img/logo-aiwhat-white.png' alt='AiWhat Logo' style='height: 50px; margin-bottom: 20px;' onerror=\"this.style.display='none'\">
        <h1 style='color: #ffffff; font-size: 26px; margin: 0 0 10px 0; font-weight: bold; line-height: 1.3;'>
            🚀 8 Artikel Baru AiWhat<br>Hadir Setiap Hari!
        </h1>
        <p style='color: rgba(255,255,255,0.85); font-size: 15px; margin: 0;'>
            Panduan lengkap semua fitur AiWhat — mudah dipahami siapa pun
        </p>
    </div>

    <!-- BODY -->
    <div style='padding: 32px 30px;'>

        <p style='font-size: 16px; color: #444; margin: 0 0 8px;'>Halo <strong>%s</strong>,</p>

        <p style='font-size: 15px; color: #555; line-height: 1.7; margin: 0 0 24px;'>
            Kami punya kabar seru! Tim AiWhat telah menyiapkan <strong>8 artikel informatif</strong>
            yang akan terbit secara rutin setiap hari mulai <strong>7 Juli 2026, jam 09:00</strong>.
            Artikel-artikel ini ditulis secara lengkap dan detail, dirancang khusus agar
            mudah dipahami oleh siapa saja—termasuk yang baru pertama kali mengenal AiWhat.
        </p>

        <div style='background: #f8f7ff; border-left: 4px solid #4f46e5; padding: 16px 20px; border-radius: 0 8px 8px 0; margin-bottom: 28px;'>
            <p style='margin: 0; font-size: 15px; color: #444;'>
                💡 <strong>Apa yang akan Anda pelajari?</strong> Setiap artikel membahas secara mendalam satu fitur
                unggulan AiWhat—mulai dari cara kerja, manfaat nyata, hingga panduan langkah demi langkah
                untuk memulai menggunakannya.
            </p>
        </div>

        <!-- JADWAL ARTIKEL -->
        <h2 style='font-size: 18px; color: #1a1a2e; margin: 0 0 16px; font-weight: bold;'>
            📅 Jadwal Terbit 8 Artikel:
        </h2>

        <table style='width: 100%%; border-collapse: collapse; border: 1px solid #e8e8e8; border-radius: 8px; overflow: hidden; margin-bottom: 28px;'>
            <thead>
                <tr style='background: #f0efff;'>
                    <th style='padding: 10px 16px; text-align: left; font-size: 13px; color: #4f46e5; font-weight: bold; width: 40px;'></th>
                    <th style='padding: 10px 16px; text-align: left; font-size: 13px; color: #4f46e5; font-weight: bold;'>Fitur & Judul Artikel</th>
                </tr>
            </thead>
            <tbody>
                {$articleListHtml}
            </tbody>
        </table>

        <!-- CTA BUTTON -->
        <div style='text-align: center; margin: 32px 0;'>
            <a href='https://aiwhat.in/blog'
               style='display: inline-block; background: linear-gradient(135deg, #4f46e5, #7c3aed);
                      color: #fff; padding: 16px 36px; border-radius: 50px;
                      text-decoration: none; font-size: 17px; font-weight: bold;
                      box-shadow: 0 4px 15px rgba(79,70,229,0.4); letter-spacing: 0.3px;'>
                📖 Baca Semua Artikel AiWhat
            </a>
        </div>

        <!-- INFO TAMBAHAN -->
        <div style='background: #fff8e1; border: 1px solid #ffe082; border-radius: 10px; padding: 18px 20px; margin-bottom: 24px;'>
            <p style='margin: 0 0 8px; font-size: 15px; color: #7a5c00; font-weight: bold;'>
                🎯 Kenapa Harus Baca Artikel-Artikel Ini?
            </p>
            <ul style='margin: 0; padding-left: 20px; color: #555; font-size: 14px; line-height: 1.8;'>
                <li>Pahami potensi penuh semua fitur yang sudah ada di akun Anda</li>
                <li>Hemat waktu dengan memanfaatkan fitur yang belum Anda gunakan</li>
                <li>Tingkatkan efisiensi operasional bisnis secara signifikan</li>
                <li>Cocok dibaca oleh pemula sekalipun—tidak perlu latar belakang teknis!</li>
            </ul>
        </div>

        <p style='font-size: 14px; color: #777; line-height: 1.6; margin: 0 0 6px;'>
            Salam hangat,<br>
            <strong style='color: #1a1a2e;'>Tim AiWhat</strong>
        </p>
        <p style='font-size: 13px; color: #999; margin: 0;'>
            🌐 <a href='https://aiwhat.in' style='color: #4f46e5;'>aiwhat.in</a>
        </p>

    </div>

    <!-- FOOTER -->
    <div style='background: #f8f8ff; border-top: 1px solid #e8e8f0; padding: 20px 30px; text-align: center;'>
        <p style='font-size: 12px; color: #aaa; margin: 0 0 6px;'>
            Email ini dikirimkan kepada seluruh pengguna AiWhat sebagai informasi pembaruan konten.
        </p>
        <p style='font-size: 12px; color: #aaa; margin: 0;'>
            &copy; 2026 AiWhat.in &mdash; Platform Bisnis Digital Indonesia
        </p>
    </div>

</div>

</body>
</html>
";

// =============================================
// GABUNGKAN: USER DATABASE + EMAIL MANUAL
// =============================================

// Konversi extra emails ke format yang sama
$extraCollection = collect($extraEmails)->map(function($e) {
    return (object) ['email' => $e['email'], 'name' => $e['name']];
});

// Merge semua penerima, hindari duplikat berdasarkan email
$allRecipients = $allUsers->merge($extraCollection)->unique('email')->values();

$total        = $allRecipients->count();
$successCount = 0;
$failCount    = 0;
$skipCount    = 0;

echo "📨 Total penerima : {$total} email\n";
echo "════════════════════════════════════════\n";
echo "Memulai pengiriman...\n\n";

foreach ($allRecipients as $user) {
    $email = trim($user->email);

    if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        echo "❌ Email tidak valid, skip: {$email}\n";
        $skipCount++;
        continue;
    }

    $name        = $user->name ?: 'Pengguna AiWhat';
    $htmlContent = sprintf($htmlTemplate, htmlspecialchars($name));

    try {
        Mail::html($htmlContent, function ($message) use ($email, $name) {
            $message->to($email, $name)
                    ->subject('🚀 8 Artikel Baru AiWhat: Panduan Lengkap Semua Fitur — Terbit Setiap Hari!');
        });

        echo "✅ Terkirim → {$email}\n";
        $successCount++;
    } catch (\Exception $e) {
        echo "❌ Gagal    → {$email}: " . $e->getMessage() . "\n";
        $failCount++;
    }

    // Delay 1 detik agar tidak terkena rate-limit SMTP
    sleep(1);
}

echo "\n════════════════════════════════════════\n";
echo "🎉 PENGIRIMAN SELESAI!\n";
echo "✅ Berhasil : {$successCount} email\n";
echo "❌ Gagal    : {$failCount} email\n";
echo "⚠️  Di-skip  : {$skipCount} email (format tidak valid)\n";
echo "════════════════════════════════════════\n";
