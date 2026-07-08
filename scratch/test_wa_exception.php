<?php
$device = \Modules\Device\Models\Device::where('id', 217)->first();
$host = $device->server->host;
$url = $host . '/message';
$data = [
    'token' => 217,
    'phone' => '6287885072323',
    'data' => [
        'text' => 'Testing',
    ]
];
try {
    $response = \Illuminate\Support\Facades\Http::withHeaders([
        'apikey' => $device->server->apikey
    ])->post($url, $data);
    echo "Status: " . $response->status() . "\n";
    echo "Body: " . $response->body() . "\n";
} catch (\Exception $e) {
    echo "Exception Class: " . get_class($e) . "\n";
    echo "Exception Message: " . $e->getMessage() . "\n";
}
