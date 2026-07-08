<?php
$appId = "1148671596125677";
$appSecret = "1be44c821d9551ad043e2a2ae551c98f";
$callbackUrl = "https://aiwhat.in/api/v1/meta/webhook";
$verifyToken = "aiwhat";

$url = "https://graph.facebook.com/v21.0/$appId/subscriptions";
$data = [
    'object' => 'whatsapp_business_account',
    'callback_url' => $callbackUrl,
    'verify_token' => $verifyToken,
    'fields' => 'messages',
    'access_token' => "$appId|$appSecret"
];

$ch = curl_init($url);
curl_setopt($ch, CURLOPT_POST, 1);
curl_setopt($ch, CURLOPT_POSTFIELDS, http_build_query($data));
curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
$response = curl_exec($ch);
$httpCode = curl_getinfo($ch, CURLINFO_HTTP_CODE);
curl_close($ch);

echo "Status Code: $httpCode\n";
echo "Response:\n$response\n";
