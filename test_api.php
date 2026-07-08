<?php
require __DIR__.'/vendor/autoload.php';
$app = require_once __DIR__.'/bootstrap/app.php';
$kernel = $app->make(Illuminate\Contracts\Console\Kernel::class);
$kernel->bootstrap();

$user = \App\Models\User::where('id', 242)->first();
if ($user) {
    if (!$user->api_key) {
        $user->api_key = \Illuminate\Support\Str::random(32);
        $user->save();
    }
    
    echo "API_KEY: {$user->api_key}\n";
    
    $data = [
        'name' => 'API Tester',
        'phone' => '081234567890',
        'email' => 'test@api.com',
        'source' => 'Curl Test',
        'send_reply' => false,
        'notify_admin' => false
    ];
    
    $ch = curl_init('http://localhost/api/v1/incoming-lead');
    curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
    curl_setopt($ch, CURLOPT_HTTPHEADER, [
        'Content-Type: application/json',
        'Authorization: Bearer ' . $user->api_key
    ]);
    curl_setopt($ch, CURLOPT_POST, true);
    curl_setopt($ch, CURLOPT_POSTFIELDS, json_encode($data));
    
    $response = curl_exec($ch);
    $httpCode = curl_getinfo($ch, CURLINFO_HTTP_CODE);
    curl_close($ch);
    
    echo "HTTP Code: $httpCode\n";
    echo "Response: $response\n";
}
