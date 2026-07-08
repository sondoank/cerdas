<?php
require __DIR__.'/../vendor/autoload.php';
$app = require_once __DIR__.'/../bootstrap/app.php';
$kernel = $app->make(Illuminate\Contracts\Console\Kernel::class);
$kernel->bootstrap();

use Modules\Device\Models\Device;
use App\Jobs\ProsesJob;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

$devices = Device::all();
foreach ($devices as $device) {
    $userId = $device->user_id;
    $table = "zu{$userId}_antrians";
    if (Schema::hasTable($table)) {
        $pending = DB::table($table)
            ->where('status', 1)
            ->where('device_id', $device->id)
            ->exists();
        if ($pending) {
            // Run job synchronously
            ProsesJob::dispatchSync($device->id);
            echo "Processed pending for device {$device->id}\n";
        }
    }
}
?>
