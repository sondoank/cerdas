<?php

$formPath = '/www/wwwroot/aiwhat.in/aiweb/Modules/SmartCalculator/Pages/Form.vue';
$enPath = '/www/wwwroot/aiwhat.in/aiweb/lang/en.json';
$idPath = '/www/wwwroot/aiwhat.in/aiweb/lang/id.json';

$content = file_get_contents($formPath);

$replacements = [
    "'Edit Kalkulasi' : 'Buat Kalkulasi'" => "__('Edit Kalkulasi') : __('Buat Kalkulasi')",
    "'Edit' : 'Buat Baru'" => "__('Edit') : __('Buat Baru')",
    ">Kalkulator Pintar<" => ">{{ __('Kalkulator Pintar') }}<",
    ">Informasi Proyek<" => ">{{ __('Informasi Proyek') }}<",
    ">Nama Kalkulasi (Contoh: Nasi Goreng)<" => ">{{ __('Nama Kalkulasi (Contoh: Nasi Goreng)') }}<",
    ">Kategori Bisnis<" => ">{{ __('Kategori Bisnis') }}<",
    ">-- Pilih Kategori --<" => ">{{ __('-- Pilih Kategori --') }}<",
    ">Asisten AI (Auto-Template)<" => ">{{ __('Asisten AI (Auto-Template)') }}<",
    ">Ceritakan bisnis Anda kepada AI, dan AI akan meracikkan template kolom bahan baku beserta taksir harganya secara otomatis.<" => ">{{ __('Ceritakan bisnis Anda kepada AI, dan AI akan meracikkan template kolom bahan baku beserta taksir harganya secara otomatis.') }}<",
    'placeholder="Cth: Saya mau jualan ayam geprek pinggir jalan, target produksi 500 porsi per bulan..."' => ':placeholder="__(\'Cth: Saya mau jualan ayam geprek pinggir jalan, target produksi 500 porsi per bulan...\')"',
    ">AI Sedang Berpikir...<" => ">{{ __('AI Sedang Berpikir...') }}<",
    ">Tanya AI<" => ">{{ __('Tanya AI') }}<",
    ">Insight AI:<" => ">{{ __('Insight AI:') }}<",
    ">Biaya Variabel (Bahan Baku per Produk)<" => ">{{ __('Biaya Variabel (Bahan Baku per Produk)') }}<",
    ">Tambah Bahan<" => ">{{ __('Tambah Bahan') }}<",
    ">Biaya yang keluar *khusus* untuk membuat 1 produk (misal: Tepung, Kemasan).<" => ">{{ __('Biaya yang keluar *khusus* untuk membuat 1 produk (misal: Tepung, Kemasan).') }}<",
    ">Nama Bahan<" => ">{{ __('Nama Bahan') }}<",
    ">Satuan Beli<" => ">{{ __('Satuan Beli') }}<",
    ">Harga Beli Total (Rp)<" => ">{{ __('Harga Beli Total (Rp)') }}<",
    ">Pemakaian /Produk<" => ">{{ __('Pemakaian /Produk') }}<",
    'placeholder="Cth: Daging Ayam"' => ':placeholder="__(\'Cth: Daging Ayam\')"',
    'title="Misal beli 1 Kg harga 30.000, dipakai hanya 0.2 Kg (200gr) per porsi."' => ':title="__(\'Misal beli 1 Kg harga 30.000, dipakai hanya 0.2 Kg (200gr) per porsi.\')"',
    ">Biaya Tetap (Operasional per Bulan)<" => ">{{ __('Biaya Tetap (Operasional per Bulan)') }}<",
    ">Tambah Biaya<" => ">{{ __('Tambah Biaya') }}<",
    ">Biaya bulanan yang rutin keluar tanpa mempedulikan jumlah produksi (misal: Gaji, Sewa, Listrik).<" => ">{{ __('Biaya bulanan yang rutin keluar tanpa mempedulikan jumlah produksi (misal: Gaji, Sewa, Listrik).') }}<",
    ">Nama Biaya<" => ">{{ __('Nama Biaya') }}<",
    ">Harga / Bulan (Rp)<" => ">{{ __('Harga / Bulan (Rp)') }}<",
    'placeholder="Cth: Gaji Karyawan"' => ':placeholder="__(\'Cth: Gaji Karyawan\')"',
    ">Ringkasan Kalkulasi<" => ">{{ __('Ringkasan Kalkulasi') }}<",
    ">Target Produksi / Bulan<" => ">{{ __('Target Produksi / Bulan') }}<",
    ">Biaya tetap bulanan akan dibagi rata ke jumlah ini.<" => ">{{ __('Biaya tetap bulanan akan dibagi rata ke jumlah ini.') }}<",
    ">Biaya Variabel / Pcs:<" => ">{{ __('Biaya Variabel / Pcs:') }}<",
    ">Biaya Tetap / Pcs:<" => ">{{ __('Biaya Tetap / Pcs:') }}<",
    ">HPP Final:<" => ">{{ __('HPP Final:') }}<",
    ">Target Margin Profit (%)<" => ">{{ __('Target Margin Profit (%)') }}<",
    ">Rekomendasi Harga:<" => ">{{ __('Rekomendasi Harga:') }}<",
    ">Simpan Kalkulasi<" => ">{{ __('Simpan Kalkulasi') }}<",
    ">Batal<" => ">{{ __('Batal') }}<",
    ">Panduan Penggunaan Kalkulator<" => ">{{ __('Panduan Penggunaan Kalkulator') }}<",
    ">1. Apa itu Biaya Variabel & Biaya Tetap?<" => ">{{ __('1. Apa itu Biaya Variabel & Biaya Tetap?') }}<",
    ">2. Bagaimana Cara Mengisi 'Pemakaian per Produk'?<" => ">{{ __('2. Bagaimana Cara Mengisi \'Pemakaian per Produk\'?') }}<",
    ">3. Bagaimana Fitur AI (Auto-Template) Bekerja?<" => ">{{ __('3. Bagaimana Fitur AI (Auto-Template) Bekerja?') }}<",
    // Also javascript alerts
    "Swal.fire('Oops', 'Silakan ceritakan bisnis Anda terlebih dahulu di kolom AI Prompt.', 'warning')" => "Swal.fire(__('Oops'), __('Silakan ceritakan bisnis Anda terlebih dahulu di kolom AI Prompt.'), 'warning')",
    "Swal.fire('Berhasil', 'AI berhasil membuat template HPP untuk Anda.', 'success')" => "Swal.fire(__('Berhasil'), __('AI berhasil membuat template HPP untuk Anda.'), 'success')",
    "Swal.fire('Error', 'Gagal memanggil AI. Silakan coba lagi.', 'error')" => "Swal.fire(__('Error'), __('Gagal memanggil AI. Silakan coba lagi.'), 'error')",
];

foreach ($replacements as $search => $replace) {
    $content = str_replace($search, $replace, $content);
}

file_put_contents($formPath, $content);

// Now update en.json
$enTranslations = [
    "Edit Kalkulasi" => "Edit Calculation",
    "Buat Kalkulasi" => "Create Calculation",
    "Edit" => "Edit",
    "Buat Baru" => "Create New",
    "Kalkulator Pintar" => "Smart Calculator",
    "Informasi Proyek" => "Project Information",
    "Nama Kalkulasi (Contoh: Nasi Goreng)" => "Calculation Name (e.g., Fried Rice)",
    "Kategori Bisnis" => "Business Category",
    "-- Pilih Kategori --" => "-- Select Category --",
    "Asisten AI (Auto-Template)" => "AI Assistant (Auto-Template)",
    "Ceritakan bisnis Anda kepada AI, dan AI akan meracikkan template kolom bahan baku beserta taksir harganya secara otomatis." => "Tell AI about your business, and AI will automatically prepare a raw material template along with its estimated price.",
    "Cth: Saya mau jualan ayam geprek pinggir jalan, target produksi 500 porsi per bulan..." => "e.g.: I want to sell street food, target production 500 portions per month...",
    "AI Sedang Berpikir..." => "AI is Thinking...",
    "Tanya AI" => "Ask AI",
    "Insight AI:" => "AI Insight:",
    "Biaya Variabel (Bahan Baku per Produk)" => "Variable Costs (Raw Materials per Product)",
    "Tambah Bahan" => "Add Material",
    "Biaya yang keluar *khusus* untuk membuat 1 produk (misal: Tepung, Kemasan)." => "Costs specifically for making 1 product (e.g., Flour, Packaging).",
    "Nama Bahan" => "Material Name",
    "Satuan Beli" => "Purchase Unit",
    "Harga Beli Total (Rp)" => "Total Purchase Price",
    "Pemakaian /Produk" => "Usage /Product",
    "Cth: Daging Ayam" => "e.g., Chicken Meat",
    "Misal beli 1 Kg harga 30.000, dipakai hanya 0.2 Kg (200gr) per porsi." => "For example, buy 1 Kg for 30,000, use only 0.2 Kg (200g) per portion.",
    "Biaya Tetap (Operasional per Bulan)" => "Fixed Costs (Monthly Operations)",
    "Tambah Biaya" => "Add Cost",
    "Biaya bulanan yang rutin keluar tanpa mempedulikan jumlah produksi (misal: Gaji, Sewa, Listrik)." => "Monthly routine costs regardless of production volume (e.g., Salary, Rent, Electricity).",
    "Nama Biaya" => "Cost Name",
    "Harga / Bulan (Rp)" => "Price / Month",
    "Cth: Gaji Karyawan" => "e.g., Employee Salary",
    "Ringkasan Kalkulasi" => "Calculation Summary",
    "Target Produksi / Bulan" => "Target Production / Month",
    "Biaya tetap bulanan akan dibagi rata ke jumlah ini." => "Monthly fixed costs will be divided evenly by this number.",
    "Biaya Variabel / Pcs:" => "Variable Cost / Pcs:",
    "Biaya Tetap / Pcs:" => "Fixed Cost / Pcs:",
    "HPP Final:" => "Final COGS (HPP):",
    "Target Margin Profit (%)" => "Target Profit Margin (%)",
    "Rekomendasi Harga:" => "Suggested Price:",
    "Simpan Kalkulasi" => "Save Calculation",
    "Batal" => "Cancel",
    "Panduan Penggunaan Kalkulator" => "Calculator Usage Guide",
    "1. Apa itu Biaya Variabel & Biaya Tetap?" => "1. What are Variable & Fixed Costs?",
    "2. Bagaimana Cara Mengisi 'Pemakaian per Produk'?" => "2. How to Fill in 'Usage per Product'?",
    "3. Bagaimana Fitur AI (Auto-Template) Bekerja?" => "3. How Does the AI (Auto-Template) Feature Work?",
    "Oops" => "Oops",
    "Silakan ceritakan bisnis Anda terlebih dahulu di kolom AI Prompt." => "Please describe your business first in the AI Prompt field.",
    "Berhasil" => "Success",
    "AI berhasil membuat template HPP untuk Anda." => "AI successfully created a COGS template for you.",
    "Error" => "Error",
    "Gagal memanggil AI. Silakan coba lagi." => "Failed to call AI. Please try again."
];

$enData = file_exists($enPath) ? json_decode(file_get_contents($enPath), true) : [];
if (!is_array($enData)) $enData = [];
foreach ($enTranslations as $k => $v) {
    $enData[$k] = $v;
}
file_put_contents($enPath, json_encode($enData, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE));

echo "Script complete.\n";
