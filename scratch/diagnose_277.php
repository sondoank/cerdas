<?php
require __DIR__.'/../vendor/autoload.php';
$app = require_once __DIR__.'/../bootstrap/app.php';
$kernel = $app->make(Illuminate\Contracts\Console\Kernel::class);
$kernel->bootstrap();
use Illuminate\Support\Facades\DB;

// 1. Device 277
$device = DB::table('devices')->where('id', 277)->first();
echo "=== DEVICE 277 ===\n";
echo json_encode($device, JSON_PRETTY_PRINT) . "\n\n";

// 2. User ID dari device 277
$userId = $device->user_id ?? null;
echo "User ID: $userId\n";

if ($userId) {
    $table = "zu{$userId}_antrians";
    echo "Table: $table\n";

    // 3. Count pending (status 1 or 9) for device 277
    $pending = DB::table($table)->where('device_id', 277)->where('status', 1)->count();
    $processing = DB::table($table)->where('device_id', 277)->where('status', 9)->count();
    echo "Pending (status=1): $pending\n";
    echo "Processing (status=9): $processing\n\n";

    // 4. Cek sample 3 baris antrian device 277
    echo "=== SAMPLE ANTRIAN ===\n";
    $rows = DB::table($table)->where('device_id', 277)->whereIn('status', [1,9])->limit(3)->get();
    foreach ($rows as $r) {
        echo "ID: {$r->id}, Phone: {$r->phone}, Status: {$r->status}, Meta_tpl: {$r->meta_template_id}, payload: " . substr($r->payload ?? '', 0, 200) . "\n";
    }
}
?>
