<?php
$appId = "1207659938175901";
$appSecret = "1be44c821d9551ad043e2a2ae551c98f";
$token = "EAAQUtfJzXe0BO0SsZCQ3bEAQr5mFE0lSAuqTtugpYaO2UyNMfG1jFaNacWjf5q1MHdtf9XS5lfn8BktmMtTaZB2iZAiRt0ZC1f5UZBBSREjpvhOZCXmcGxFrRgPNSVHmxTBj5HJzzqQCqJUUBqpkgcTXFNB5wbgHToQVbGu3dkri2L1hYeeKo2At5fY1g3bI9x4AZDZD";

$url = "https://graph.facebook.com/debug_token?input_token=$token&access_token=$appId|$appSecret";
$ch = curl_init($url);
curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
$response = curl_exec($ch);
curl_close($ch);
echo "Debug Token:\n$response\n\n";

$data = json_decode($response, true);
$wabaId = null;
if (isset($data['data']['granular_scopes'])) {
    foreach ($data['data']['granular_scopes'] as $scope) {
        if ($scope['scope'] === 'whatsapp_business_messaging') {
            $wabaId = $scope['target_ids'][0] ?? null;
        }
    }
}

if ($wabaId) {
    echo "WABA ID found: $wabaId\n";
    
    // Now subscribe WABA to the app
    $subscribeUrl = "https://graph.facebook.com/v21.0/$wabaId/subscribed_apps";
    $ch = curl_init($subscribeUrl);
    curl_setopt($ch, CURLOPT_POST, 1);
    curl_setopt($ch, CURLOPT_POSTFIELDS, "access_token=$token");
    curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
    $subResponse = curl_exec($ch);
    echo "Subscription Response:\n$subResponse\n";
} else {
    echo "WABA ID NOT found in granular_scopes.\n";
}
