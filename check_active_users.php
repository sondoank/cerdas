<?php
require __DIR__.'/vendor/autoload.php';
$app = require_once __DIR__.'/bootstrap/app.php';
$kernel = $app->make(Illuminate\Contracts\Console\Kernel::class);
$kernel->bootstrap();

use Illuminate\Support\Facades\DB;
use App\Models\User;

// Find users who have active devices. 
// Usually indicated by exp_status = 1 or exp_date > now() in devices table.
$activeUsers = DB::table('users')
    ->join('devices', 'users.id', '=', 'devices.user_id')
    ->where('devices.exp_date', '>', now())
    ->select('users.id', 'users.email', 'users.name')
    ->groupBy('users.id', 'users.email', 'users.name')
    ->get();

echo "Memeriksa jumlah pelanggan aktif dengan perangkat yang belum kedaluwarsa:\n";
echo "Total pengguna aktif: " . $activeUsers->count() . "\n";
foreach($activeUsers->take(5) as $user) {
    echo "- " . $user->email . " (" . $user->name . ")\n";
}
if ($activeUsers->count() > 5) {
    echo "...\n";
}

// Fallback: Check setting_ais table if device exp_date is not primarily used
$activeUsersBySetting = DB::table('users')
    ->join('setting_ais', 'users.id', '=', 'setting_ais.user_id')
    ->where('setting_ais.exp_date', '>', now())
    ->select('users.id', 'users.email', 'users.name')
    ->groupBy('users.id', 'users.email', 'users.name')
    ->get();

echo "\nTotal pengguna aktif (berdasarkan setting_ais exp_date): " . $activeUsersBySetting->count() . "\n";
