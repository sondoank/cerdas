<?php
require __DIR__ . '/vendor/autoload.php';
$app = require_once __DIR__ . '/bootstrap/app.php';
$app->make(Illuminate\Contracts\Console\Kernel::class)->bootstrap();

use Illuminate\Support\Facades\DB;
use Modules\Device\Models\Device;

// Info device 212
$device = Device::where('id', 212)->with(['server', 'user'])->first();

echo "=== DEVICE 212 INFO ===" . PHP_EOL;
echo "ID: " . $device->id . PHP_EOL;
echo "Label: " . $device->label . PHP_EOL;
echo "Phone: " . $device->phone . PHP_EOL;
echo "Status: " . $device->status . PHP_EOL;
echo "Token (kolom): [" . $device->token . "]" . PHP_EOL;
echo "Provider: " . $device->provider . PHP_EOL;
echo "Server ID: " . $device->server_id . PHP_EOL;
echo "User ID: " . $device->user_id . PHP_EOL;

echo PHP_EOL . "=== SERVER INFO ===" . PHP_EOL;
if ($device->server) {
    echo "Server: " . $device->server->name . PHP_EOL;
    echo "IP: " . $device->server->ip . PHP_EOL;
    echo "Port: " . $device->server->port . PHP_EOL;
    echo "Apikey: " . $device->server->apikey . PHP_EOL;

    // Test koneksi ke server
    $url = $device->server->ip . ':' . $device->server->port . '/api/start';
    echo PHP_EOL . "=== TEST API (start) ke: $url ===" . PHP_EOL;

    $curl = curl_init();
    curl_setopt_array($curl, [
        CURLOPT_URL => $url,
        CURLOPT_RETURNTRANSFER => true,
        CURLOPT_TIMEOUT => 10,
        CURLOPT_CUSTOMREQUEST => 'POST',
        CURLOPT_POSTFIELDS => json_encode(['token' => 212]),
        CURLOPT_HTTPHEADER => [
            'Content-Type: application/json',
            'apikey: ' . $device->server->apikey,
        ],
    ]);
    $response = curl_exec($curl);
    $err = curl_error($curl);
    $httpCode = curl_getinfo($curl, CURLINFO_HTTP_CODE);
    curl_close($curl);

    echo "HTTP Code: $httpCode" . PHP_EOL;
    echo "Error: " . ($err ?: 'none') . PHP_EOL;
    echo "Response: " . $response . PHP_EOL;
} else {
    echo "TIDAK ADA SERVER! Device tidak punya server terhubung." . PHP_EOL;
}

echo PHP_EOL . "=== USER INFO ===" . PHP_EOL;
if ($device->user) {
    echo "Nama: " . $device->user->name . PHP_EOL;
    echo "Email: " . $device->user->email . PHP_EOL;
    echo "Produk: " . $device->user->produk . PHP_EOL;
    echo "Status: " . $device->user->status . PHP_EOL;
    echo "Expired: " . $device->user->expired_date . PHP_EOL;
}

// Cek antrian pending
echo PHP_EOL . "=== ANTRIAN PENDING device 212 ===" . PHP_EOL;
$antrians = DB::table('antrians')->where('device_id', 212)->where('status', 1)->limit(5)->get(['id','phone','status','report','created_at']);
echo "Count pending: " . $antrians->count() . PHP_EOL;
foreach ($antrians as $a) {
    echo "  ID:{$a->id} Phone:{$a->phone} Report:{$a->report}" . PHP_EOL;
}

// Cek failed
$failed = DB::table('antrians')->where('device_id', 212)->whereIn('status', [3,4])->orderBy('updated_at','desc')->limit(5)->get(['id','phone','status','report','updated_at']);
echo PHP_EOL . "=== ANTRIAN GAGAL (5 terakhir) ===" . PHP_EOL;
foreach ($failed as $a) {
    echo "  ID:{$a->id} Phone:{$a->phone} Status:{$a->status} Report:{$a->report} At:{$a->updated_at}" . PHP_EOL;
}
