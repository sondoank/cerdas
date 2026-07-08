<?php
$id_file = "/www/wwwroot/aiwhat.in/aiweb/lang/id.json";
$en_file = "/www/wwwroot/aiwhat.in/aiweb/lang/en.json";

$id_data = file_exists($id_file) ? json_decode(file_get_contents($id_file), true) : [];
$en_data = file_exists($en_file) ? json_decode(file_get_contents($en_file), true) : [];

$keys = [
    "CRM & WhatsApp Automation",
    "Pusat Kendali & Aksi Cepat",
    "Kirim Blast Pesan",
    "Kirim broadcast massal aman ke ribuan kontak.",
    "Jadwal Pengiriman",
    "Atur otomatisasi pesan di waktu spesifik.",
    "Kampanye Berkala",
    "Buat pengiriman pesan berantai teratur.",
    "Kelola Kontak & Leads",
    "Import database Excel & kelompokkan label.",
    "Device WhatsApp",
    "Konfigurasi AI",
    "Total Kontak CRM",
    "Antrian Blast Outbox",
    "Device Active",
    "Live Status",
    "Server ID",
    "Default Label",
    "Menunggu...",
    "Scan QR Code",
    "Expired",
    "Konfigurasi & Efisiensi AI",
    "Konfigurasi Tanpa Nama",
    "Respon otomatis asisten AI aktif.",
    "Belum ada AI yang dikonfigurasi",
    "Efisiensi",
    "Respon Otomatis AI",
    "AI berhasil membalas secara instan tanpa delay.",
    "Mengenal CRM Kamu",
    "Panduan singkat untuk memahami pusat kendali CRM & WhatsApp Automation",
    "Pesan & Broadcast",
    "Kirim pesan masal (broadcast/blast) ke ribuan kontak sekaligus dengan cepat dan aman langsung dari tab Pesan.",
    "Penjadwalan Otomatis",
    "Jadwalkan pesan penting Anda agar terkirim otomatis di waktu tertentu atau berulang secara berkala menggunakan tab Terjadwal dan Berkala.",
    "Template & Log",
    "Buat template pesan siap pakai untuk membalas cepat, serta pantau seluruh riwayat pengiriman secara transparan pada tab Log Aktivitas.",
    "Manajemen Kontak",
    "Kelompokkan leads, import database pelanggan, dan kelola seluruh nomor kontak CRM Anda dengan rapi di tab Kontak.",
    "Pusat Kendali",
    "Overview",
    "Perangkat",
    "Kontak",
    "Pesan",
    "Terjadwal",
    "Berkala",
    "Templates",
    "Log Aktivitas",
    "No",
    "Device Info",
    "Connected To",
    "Action",
    "Configuration Detail"
];

$en_translations = [
    "CRM & WhatsApp Automation" => "CRM & WhatsApp Automation",
    "Pusat Kendali & Aksi Cepat" => "Control Center & Quick Actions",
    "Kirim Blast Pesan" => "Send Broadcast Messages",
    "Kirim broadcast massal aman ke ribuan kontak." => "Send secure mass broadcasts to thousands of contacts.",
    "Jadwal Pengiriman" => "Delivery Schedule",
    "Atur otomatisasi pesan di waktu spesifik." => "Set message automation at specific times.",
    "Kampanye Berkala" => "Periodic Campaigns",
    "Buat pengiriman pesan berantai teratur." => "Create scheduled sequential message deliveries.",
    "Kelola Kontak & Leads" => "Manage Contacts & Leads",
    "Import database Excel & kelompokkan label." => "Import Excel databases & group by labels.",
    "Device WhatsApp" => "WhatsApp Devices",
    "Konfigurasi AI" => "AI Configurations",
    "Total Kontak CRM" => "Total CRM Contacts",
    "Antrian Blast Outbox" => "Outbox Blast Queue",
    "Device Active" => "Active Devices",
    "Live Status" => "Live Status",
    "Server ID" => "Server ID",
    "Default Label" => "Default Label",
    "Menunggu..." => "Waiting...",
    "Scan QR Code" => "Scan QR Code",
    "Expired" => "Expired",
    "Konfigurasi & Efisiensi AI" => "AI Configuration & Efficiency",
    "Konfigurasi Tanpa Nama" => "Unnamed Configuration",
    "Respon otomatis asisten AI aktif." => "Active AI assistant auto-response.",
    "Belum ada AI yang dikonfigurasi" => "No AI configured yet",
    "Efisiensi" => "Efficiency",
    "Respon Otomatis AI" => "AI Auto Response",
    "AI berhasil membalas secara instan tanpa delay." => "AI successfully replied instantly without delay.",
    "Mengenal CRM Kamu" => "Getting to Know Your CRM",
    "Panduan singkat untuk memahami pusat kendali CRM & WhatsApp Automation" => "A brief guide to understanding the CRM & WhatsApp Automation control center",
    "Pesan & Broadcast" => "Messaging & Broadcasts",
    "Kirim pesan masal (broadcast/blast) ke ribuan kontak sekaligus dengan cepat dan aman langsung dari tab Pesan." => "Send mass messages (broadcast/blast) to thousands of contacts at once quickly and securely right from the Messages tab.",
    "Penjadwalan Otomatis" => "Automated Scheduling",
    "Jadwalkan pesan penting Anda agar terkirim otomatis di waktu tertentu atau berulang secara berkala menggunakan tab Terjadwal dan Berkala." => "Schedule your important messages to be sent automatically at a specific time or periodically using the Scheduled and Periodic tabs.",
    "Template & Log" => "Templates & Logs",
    "Buat template pesan siap pakai untuk membalas cepat, serta pantau seluruh riwayat pengiriman secara transparan pada tab Log Aktivitas." => "Create ready-to-use message templates for quick replies, and monitor all delivery history transparently in the Activity Log tab.",
    "Manajemen Kontak" => "Contact Management",
    "Kelompokkan leads, import database pelanggan, dan kelola seluruh nomor kontak CRM Anda dengan rapi di tab Kontak." => "Group leads, import customer databases, and neatly manage all your CRM contact numbers in the Contacts tab.",
    "Pusat Kendali" => "Control Center",
    "Overview" => "Overview",
    "Perangkat" => "Devices",
    "Kontak" => "Contacts",
    "Pesan" => "Messages",
    "Terjadwal" => "Scheduled",
    "Berkala" => "Periodic",
    "Templates" => "Templates",
    "Log Aktivitas" => "Activity Logs",
    "No" => "No",
    "Device Info" => "Device Info",
    "Connected To" => "Connected To",
    "Action" => "Action",
    "Configuration Detail" => "Configuration Detail"
];

foreach ($keys as $key) {
    if (!isset($id_data[$key])) {
        $id_data[$key] = $key;
    }
    if (!isset($en_data[$key])) {
        $en_data[$key] = $en_translations[$key] ?? $key;
    }
}

file_put_contents($id_file, json_encode($id_data, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE));
file_put_contents($en_file, json_encode($en_data, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE));

echo "JSON updated.\n";
