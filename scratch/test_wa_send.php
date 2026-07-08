<?php
$device = \Modules\Device\Models\Device::where('id', 217)->first();
$host = $device->server->host ?? ($device->server->ip . ':' . $device->server->port);
$url = $device->server->ip . ':' . $device->server->port . '/api/send';
$data = [
    'token' => 217,
    'number' => '6287885072323',
    'type' => 'chat',
    'message' => 'Testing from AI with api/send',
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
