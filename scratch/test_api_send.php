<?php
$url = "127.0.0.1:8081/api/send"; // or 9001 etc
$ch = curl_init();
$data = [
    'token' => '6', // a06-turbo
    'message' => 'test',
    'phone' => '081234567890'
];
curl_setopt($ch, CURLOPT_URL, $url);
curl_setopt($ch, CURLOPT_POST, 1);
curl_setopt($ch, CURLOPT_POSTFIELDS, json_encode($data));
curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
curl_setopt($ch, CURLOPT_HTTPHEADER, ["Content-Type: application/json", "apikey: api-aiwhat-2025"]);
$res = curl_exec($ch);
$err = curl_error($ch);
curl_close($ch);
echo "Result: " . $res . "\n";
echo "Error: " . $err . "\n";
