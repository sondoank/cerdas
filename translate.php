<?php
$file = __DIR__.'/lang/en.json';
$data = json_decode(file_get_contents($file), true);

$newTranslations = [
    "Pengaturan Tema Cepat" => "Quick Theme Settings",
    "Rancang etalase toko online Anda secara otomatis dalam beberapa klik." => "Design your online store storefront automatically in a few clicks.",
    "Kembali ke Dasbor" => "Back to Dashboard",
    "Mode Cepat & Otomatis" => "Quick & Automatic Mode",
    "Sistem akan menyusun ulang tata letak toko Anda menggunakan template standar e-commerce kami yang terbukti meningkatkan penjualan." => "The system will rearrange your store layout using our standard e-commerce template proven to increase sales.",
    "Catatan:" => "Note:",
    "Jika sebelumnya Anda menggunakan Custom Builder, desain tersebut akan ditimpa." => "If you previously used Custom Builder, that design will be overwritten.",
    "1. Pilih Warna Identitas Toko" => "1. Choose Store Identity Color",
    "Warna Lainnya:" => "Other Colors:",
    "2. Teks Sambutan" => "2. Welcome Text",
    "Kalimat utama yang akan dilihat pelanggan pertama kali" => "The main sentence customers will see first",
    "Contoh: Selamat Datang di Toko Resmi Kami" => "Example: Welcome to Our Official Store",
    "3. Gambar Banner Header" => "3. Header Banner Image",
    "Upload gambar banner promosi utama toko Anda." => "Upload your store's main promotional banner image.",
    "Rekomendasi: 1200x600 px (Rasio 2:1)" => "Recommendation: 1200x600 px (2:1 Ratio)",
    "Klik untuk mengganti gambar" => "Click to change image",
    "Mengkompres Gambar..." => "Compressing Image...",
    "Mohon tunggu sebentar, kami sedang mengecilkan ukuran gambar Anda." => "Please wait a moment, we are reducing your image size.",
    "Upload Gambar Banner" => "Upload Banner Image",
    "Tarik gambar ke sini atau klik untuk memilih file dari komputer Anda.<br>Otomatis dikompres jika lebih dari 2MB (Format: JPG, PNG, WEBP)." => "Drag image here or click to select a file from your computer.<br>Automatically compressed if over 2MB (Format: JPG, PNG, WEBP).",
    "Pratinjau" => "Preview",
    "Batal" => "Cancel",
    "Simpan" => "Save",
    "Simpan & Terapkan Tema" => "Save & Apply Theme",
    "Pratinjau Langsung" => "Live Preview",
    "Memuat pratinjau..." => "Loading preview...",
    "Gagal memuat URL pratinjau." => "Failed to load preview URL.",
    "Gagal memuat pratinjau" => "Failed to load preview"
];

foreach ($newTranslations as $key => $val) {
    if (!isset($data[$key])) {
        $data[$key] = $val;
    }
}

file_put_contents($file, json_encode($data, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE));
echo "Translations added successfully.\n";
