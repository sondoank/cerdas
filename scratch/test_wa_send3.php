<?php
$device = \Modules\Device\Models\Device::where('id', 217)->first();
$url = $device->server->host . '/api/send';
$data = [
    'token' => 217,
    'phone' => '6287885072323',
    'type' => 'chat',
    'message' => 'Testing from AI with phone',
];
try {
    $response = \Illuminate\Support\Facades\Http::withHeaders([
        'apikey' => $device->server->apikey
    ])->post($url, $data);
    echo "Body: " . $response->body() . "\n";
} catch (\Exception $e) {
    echo "Exception: " . $e->getMessage() . "\n";
}
