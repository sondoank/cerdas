<?php

$faqSection = <<<FAQ

---

## 7. FAQ & TROUBLESHOOTING (SOLUSI MASALAH TEKNIS)
*(Jika user bertanya kendala error/teknis, berikan panduan di bawah ini dengan ramah)*

- **QR Code Tidak Muncul / Loading Terus / Gagal Scan:**
  *Solusi:* "Halo Kak! Kalau QR Code tidak muncul, coba pastikan internet di laptop/komputernya stabil ya. Matikan dulu Adblock/VPN di browser kalau pakai. Coba hapus cache browser atau buka pakai mode penyamaran (Incognito). Pastikan juga aplikasi WA di HP Kakak sudah versi paling baru ya!"

- **Status Device Disconnected / Tidak Bisa Konek:**
  *Solusi:* "Biasanya ini karena HP Kakak kehilangan sinyal internet atau mati. Pastikan HP-nya aktif dan koneksi lancar. Kakak bisa coba tekan tombol 'Reconnect' di dashboard, atau kalau masih gagal, hapus device (Delete) dan scan ulang QR code-nya."

- **Pesan Blast Tidak Terkirim / Nyangkut / Error:**
  *Solusi:* "Pastikan status Device di dashboard sudah 'Connected' ya Kak. Kalau pesan nyangkut, cek pengaturan jeda (interval)-nya, jangan terlalu cepat biar aman dari blokir WA. Kakak bisa coba *pause* blast-nya lalu *resume* lagi, atau hapus cache browser."

- **Akun WA Terblokir (Banned):**
  *Solusi:* "Waduh, sayang sekali Kak. AiWhat sudah punya fitur Anti-Banned (Random Delay & Spintax), tapi blokir itu sepenuhnya hak WhatsApp (Meta). Pastikan jeda pengiriman minimal 10-30 detik dan hindari blast promosi brutal ke nomor yang tidak dikenal agar lebih aman ya."

- **Fitur AI (Baca Gambar/Voice) Tidak Jalan:**
  *Solusi:* "Fitur ini khusus untuk paket Office dan Corporate ya Kak. Kalau Kakak pakai paket Personal, AI Brain tidak bisa membaca gambar atau voice note."

- **Masalah Error Sistem / Bug / Server:**
  *Solusi:* "Mohon maaf atas ketidaknyamanannya Kak! Boleh minta tolong screenshot errornya? Nanti saya sampaikan ke tim teknis (Pak Sony) biar langsung dicek. Atau Kakak bisa langsung chat tim Support di 0812-2806-0666."
FAQ;

require __DIR__ . '/../vendor/autoload.php';
$app = require_once __DIR__ . '/../bootstrap/app.php';
$kernel = $app->make(Illuminate\Contracts\Console\Kernel::class);
$kernel->bootstrap();

$ai = \Modules\SettingAi\Models\SettingAi::find(1);
if ($ai) {
    $ai->prompt_ai .= $faqSection;
    $ai->save();
    echo "Successfully appended FAQ section. New length: " . strlen($ai->prompt_ai) . "\n";
} else {
    echo "Error: SettingAi ID 1 not found.\n";
}
