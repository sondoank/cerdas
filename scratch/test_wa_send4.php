<?php
$device = \Modules\Device\Models\Device::where('id', 217)->first();
$url = $device->server->host . '/api/send';
$data = [
    'token' => 217,
    'phone' => '6287885072323',
    'data' => [
        'text' => 'Testing from AI with nested data.text',
    ]
];
try {
    $response = \Illuminate\Support\Facades\Http::withHeaders([
        'apikey' => $device->server->apikey
    ])->post($url, $data);
    echo "Status: " . $response->status() . "\n";
    echo "Body: " . $response->body() . "\n";
} catch (\Exception $e) {
    echo "Exception: " . $e->getMessage() . "\n";
}
