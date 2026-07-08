<?php
$file = '/www/wwwroot/aiwhat.in/aiweb/lang/en.json';
$json = json_decode(file_get_contents($file), true);

$translations = [
    'Beranda' => 'Home',
    'Daftar Artikel' => 'Articles',
    'Percakapan' => 'Conversations',
    'Toko Pintar' => 'Smart Store',
    'Kalkulator Pintar' => 'Smart Calculator',
    'Riwayat Transaksi' => 'Billing History'
];

foreach ($translations as $id => $en) {
    if (!isset($json[$id])) {
        $json[$id] = $en;
    }
}

// Pretty print and write back
file_put_contents($file, json_encode($json, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE));
echo "Translations added to en.json\n";
