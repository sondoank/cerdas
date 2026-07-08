<?php
$url = "https://aiwhat.in/api/v1/send-template";
$data = [
    'token' => 273,
    'to' => '081234567890', // Just testing, doesn't matter if it fails to send to Meta
    'template' => 'notifikasi_what25',
    'url' => 'https://aiwhat.in/images/logo-aiwhat.png',
    'data' => ['Bapak', 'Pak', 'AIWhat', 'Budi', '08123', 'a@b.com', 'Jakarta', 'Senin', '1 Jan', '10:00', 'Admin']
];

$ch = curl_init();
curl_setopt($ch, CURLOPT_URL, $url);
curl_setopt($ch, CURLOPT_POST, 1);
curl_setopt($ch, CURLOPT_POSTFIELDS, json_encode($data));
curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
curl_setopt($ch, CURLOPT_HTTPHEADER, ["Content-Type: application/json"]);
$res = curl_exec($ch);
curl_close($ch);
echo "Result: " . $res . "\n";
