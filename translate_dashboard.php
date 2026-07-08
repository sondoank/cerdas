<?php
$file = "/www/wwwroot/aiwhat.in/aiweb/resources/js/Pages/Welcome.vue";
$content = file_get_contents($file);
preg_match_all("/__\(\s*'([^']+)'\s*\)/", $content, $matches1);
preg_match_all('/__\(\s*"([^"]+)"\s*\)/', $content, $matches2);

$keys = array_unique(array_merge($matches1[1], $matches2[1]));

$id_file = "/www/wwwroot/aiwhat.in/aiweb/lang/id.json";
$en_file = "/www/wwwroot/aiwhat.in/aiweb/lang/en.json";

$id_data = file_exists($id_file) ? json_decode(file_get_contents($id_file), true) : [];
$en_data = file_exists($en_file) ? json_decode(file_get_contents($en_file), true) : [];

foreach ($keys as $key) {
    if (!isset($id_data[$key])) {
        $id_data[$key] = $key;
    }
    if (!isset($en_data[$key])) {
        $en_data[$key] = $key; // Placeholder for English, I will run a translate on it later or just leave it for user to edit, wait I should give proper english translations
    }
}

// Translations for English
$translations_en = [
    "Beranda Overview" => "Home Overview",
    "Selamat Datang" => "Welcome",
    "PENGUMUMAN PENTING" => "IMPORTANT ANNOUNCEMENT",
    "Aiwhat sekarang bisa membaca foto dan video serta bisa menangkap suara. Upgrade bulan ini sampai tgl 20 akan otomatis jadi akun office. Untuk bisa menggunakan fitur baru AiWhat, Kamu bisa upgrade ke paket yang lebih tinggi sebelum tanggal" => "Aiwhat can now read photos, videos, and capture audio. Upgrades this month until the 20th will automatically become an office account. To use AiWhat's new features, you can upgrade to a higher package before",
    "untuk tetap menikmati layanan kami!" => "to continue enjoying our services!",
    "Perpanjang Sekarang" => "Renew Now",
    "Jumlah Device" => "Total Devices",
    "Jumlah User" => "Total Users",
    "Setting AI" => "AI Settings",
    "Jumlah Produk" => "Total Products",
    "Komisi" => "Commission",
    "Referral" => "Referral",
    "Device Active" => "Active Devices",
    "AI Configs" => "AI Configurations",
    "Data Catalog / KB" => "Data Catalog / KB",
    "Pesan Terlayani AI" => "Messages Served by AI",
    "Quick Actions Hub" => "Quick Actions Hub",
    "Hubungkan WA" => "Connect WhatsApp",
    "Scan QR untuk aktifkan chatbot." => "Scan QR to activate chatbot.",
    "Latih AI Baru" => "Train New AI",
    "Buat instruksi & kepribadian AI." => "Create AI instructions & persona.",
    "Kirim Blast Pesan" => "Send Message Blast",
    "Kirim massal ke ribuan kontak." => "Send mass messages to thousands of contacts.",
    "Buka Kasir POS" => "Open POS Cashier",
    "Catat transaksi penjualan offline." => "Record offline sales transactions.",
    "Kinerja AI & Interaksi Pesan (7 Hari Terakhir)" => "AI Performance & Message Interactions (Last 7 Days)",
    "Live Activity Feed" => "Live Activity Feed",
    "Real-time" => "Real-time",
    "AI berhasil membalas pesan prospek baru." => "AI successfully replied to a new prospect message.",
    "Baru saja" => "Just now",
    "Campaign Blast \"Promo Weekend\" selesai terkirim." => "Blast Campaign \"Weekend Promo\" has been sent.",
    "10 menit yang lalu" => "10 minutes ago",
    "Transaksi POS baru dicatat (Rp 150.000)." => "New POS transaction recorded (Rp 150,000).",
    "45 menit yang lalu" => "45 minutes ago",
    "50 kontak baru berhasil di-import dari Excel." => "50 new contacts successfully imported from Excel.",
    "2 jam yang lalu" => "2 hours ago",
    "Mengenal Dashboard Kamu" => "Getting to Know Your Dashboard",
    "Panduan singkat untuk memahami pusat kendali AiWhat" => "A quick guide to understanding AiWhat control center",
    "Ringkasan Statistik" => "Statistical Summary",
    "Di bagian atas, kamu bisa melihat jumlah HP yang aktif (Devices), konfigurasi AI yang sudah kamu buat, saldo yang kamu miliki, dan total komisi dari referral kamu." => "At the top, you can see the number of active smartphones (Devices), your AI configurations, your balance, and total commission from referrals.",
    "Tabel ini menunjukkan HP mana saja yang sedang terhubung. Jika ada tombol" => "This table shows which smartphones are connected. If there is a button",
    "Scan QR" => "Scan QR",
    "artinya HP kamu perlu disambungkan ulang ke sistem." => "it means your smartphone needs to be reconnected to the system.",
    "Daftar pengaturan AI yang kamu miliki. Di sini kamu bisa cek model AI apa yang sedang aktif digunakan untuk menjawab pesan pelanggan kamu secara otomatis." => "List of your AI settings. Here you can check which AI model is currently actively answering your customer messages automatically.",
    "Masa Aktif Layanan" => "Service Active Period",
    "Perhatikan teks berjalan di atas. Itu adalah pengingat masa aktif paket kamu. Jangan lupa perpanjang sebelum jatuh tempo agar asisten AI kamu tidak berhenti bekerja!" => "Pay attention to the marquee text above. It's a reminder of your package's active period. Don't forget to renew before it expires so your AI assistant doesn't stop working!",
    "Pilih Paket Perpanjangan" => "Select Renewal Package",
    "Promo Special Bulan Ini!" => "Special Promo This Month!",
    "Upgrade bulan ini sampai tgl 20 akan otomatis jadi akun office & dapat menggunakan fitur baru AiWhat." => "Upgrades this month until the 20th will automatically become an office account & can use AiWhat's new features."
];

foreach ($keys as $key) {
    if (isset($translations_en[$key])) {
        $en_data[$key] = $translations_en[$key];
    }
}

file_put_contents($id_file, json_encode($id_data, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES));
file_put_contents($en_file, json_encode($en_data, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES));
echo "Done";
?>
