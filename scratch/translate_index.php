<?php

$indexPath = '/www/wwwroot/aiwhat.in/aiweb/Modules/SmartCalculator/Pages/Index.vue';
$enPath = '/www/wwwroot/aiwhat.in/aiweb/lang/en.json';

$content = file_get_contents($indexPath);

$replacements = [
    'title="Kalkulator Pintar"' => ':title="__(\'Kalkulator Pintar\')"',
    ">Kalkulator Pintar HPP & Laba<" => ">{{ __('Kalkulator Pintar HPP & Laba') }}<",
    ">Kalkulator Pintar<" => ">{{ __('Kalkulator Pintar') }}<",
    ">Daftar Proyek HPP<" => ">{{ __('Daftar Proyek HPP') }}<",
    ">Buat Kalkulasi Baru<" => ">{{ __('Buat Kalkulasi Baru') }}<",
    ">Proyek<" => ">{{ __('Proyek') }}<",
    ">Kategori<" => ">{{ __('Kategori') }}<",
    ">Target Produksi<" => ">{{ __('Target Produksi') }}<",
    ">Total HPP<" => ">{{ __('Total HPP') }}<",
    ">Margin Target<" => ">{{ __('Margin Target') }}<",
    ">Aksi<" => ">{{ __('Aksi') }}<",
    ">Edit<" => ">{{ __('Edit') }}<",
    ">Hapus<" => ">{{ __('Hapus') }}<",
    ">Belum Ada Proyek HPP<" => ">{{ __('Belum Ada Proyek HPP') }}<",
    ">Mulai hitung Harga Pokok Produksi dan margin bisnis Anda dengan bantuan AI.<" => ">{{ __('Mulai hitung Harga Pokok Produksi dan margin bisnis Anda dengan bantuan AI.') }}<",
    ">Buat Kalkulasi Sekarang<" => ">{{ __('Buat Kalkulasi Sekarang') }}<",
];

foreach ($replacements as $search => $replace) {
    $content = str_replace($search, $replace, $content);
}

file_put_contents($indexPath, $content);

$enTranslations = [
    "Kalkulator Pintar HPP & Laba" => "Smart Calculator COGS & Profit",
    "Daftar Proyek HPP" => "COGS Project List",
    "Proyek" => "Project",
    "Kategori" => "Category",
    "Target Produksi" => "Production Target",
    "Total HPP" => "Total COGS",
    "Margin Target" => "Target Margin",
    "Aksi" => "Action",
    "Hapus" => "Delete",
    "Belum Ada Proyek HPP" => "No COGS Projects Yet",
    "Mulai hitung Harga Pokok Produksi dan margin bisnis Anda dengan bantuan AI." => "Start calculating the Cost of Goods Sold and your business margin with AI assistance.",
    "Buat Kalkulasi Sekarang" => "Create Calculation Now"
];

$enData = file_exists($enPath) ? json_decode(file_get_contents($enPath), true) : [];
if (!is_array($enData)) $enData = [];
foreach ($enTranslations as $k => $v) {
    $enData[$k] = $v;
}
file_put_contents($enPath, json_encode($enData, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE));

echo "Index translation complete.\n";
