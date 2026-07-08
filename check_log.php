<?php
require __DIR__.'/vendor/autoload.php';
$app = require_once __DIR__.'/bootstrap/app.php';
$kernel = $app->make(Illuminate\Contracts\Console\Kernel::class);
$kernel->bootstrap();

// 1. Find LP EraBaru
$lp = \App\Models\LandingpagePro::where('url', 'EraBaru')->first();
if (!$lp) { echo "LP EraBaru NOT FOUND\n"; exit; }

echo "=== LP EraBaru ===\n";
echo "ID: {$lp->id}\n";
echo "Title: {$lp->title}\n";
echo "User ID: {$lp->user_id}\n";
echo "Device ID: {$lp->device_id}\n";
echo "Enable Auto Reply: " . ($lp->enable_auto_reply ? 'YES' : 'NO') . "\n";
echo "Auto Reply Message: " . ($lp->auto_reply_message ?? 'EMPTY') . "\n";
echo "Webhook URL: " . ($lp->webhook_url ?? 'EMPTY') . "\n";
echo "Berkala ID: " . ($lp->berkala_id ?? 'EMPTY') . "\n";
echo "Enable Lead Rotator: " . ($lp->enable_lead_rotator ? 'YES' : 'NO') . "\n";
echo "Rotator Numbers: " . json_encode($lp->rotator_numbers) . "\n";

// 2. Check Device
if ($lp->device_id) {
    $device = \Modules\Device\Models\Device::find($lp->device_id);
    if ($device) {
        echo "\n=== Device ===\n";
        echo "ID: {$device->id}\n";
        echo "Status: {$device->status}\n";
        echo "Phone: " . ($device->phone ?? $device->nomor ?? 'N/A') . "\n";
        echo "Type: " . ($device->type ?? 'N/A') . "\n";
    } else {
        echo "\nDevice ID {$lp->device_id} NOT FOUND in DB!\n";
    }
} else {
    echo "\nNo device_id configured on this LP!\n";
}

// 3. Check User
$user = \App\Models\User::find($lp->user_id);
if ($user) {
    echo "\n=== User ===\n";
    echo "Name: {$user->name}\n";
    echo "Username: " . ($user->username ?? 'N/A') . "\n";
    echo "Phone: " . ($user->phone ?? 'N/A') . "\n";
}

// 4. Check recent antrian logs
$table = 'zu' . $lp->user_id . '_antrians';
if (\Illuminate\Support\Facades\Schema::hasTable($table)) {
    echo "\n=== Recent Antrian (last 10) ===\n";
    $logs = \Illuminate\Support\Facades\DB::table($table)->orderBy('id', 'desc')->limit(10)->get();
    foreach ($logs as $log) {
        echo "Phone: {$log->phone} | Status: {$log->status} | Report: " . ($log->report ?? '-') . " | Judul: " . ($log->judul ?? '-') . " | Created: {$log->created_at}\n";
    }
} else {
    echo "\nTable {$table} does not exist\n";
}

// 5. Check contacts
echo "\n=== Recent Contacts (LP Pro: {$lp->title}) ===\n";
\Illuminate\Support\Facades\Auth::onceUsingId($lp->user_id);
$contacts = \App\Models\Contact::where('category', 'LP Pro: ' . $lp->title)->orderBy('id', 'desc')->limit(10)->get();
foreach ($contacts as $c) {
    echo "ID: {$c->id} | Name: " . ($c->name ?? '-') . " | Phone: " . ($c->phone ?? 'EMPTY') . " | Created: {$c->created_at}\n";
}

// 6. Check Laravel log for errors
echo "\n=== Recent Laravel Errors (Landing Page) ===\n";
$logFile = storage_path('logs/laravel.log');
if (file_exists($logFile)) {
    $lines = file($logFile);
    $total = count($lines);
    $start = max(0, $total - 200);
    for ($i = $start; $i < $total; $i++) {
        if (stripos($lines[$i], 'Landing Page') !== false || stripos($lines[$i], 'WhatsApp notification') !== false || stripos($lines[$i], 'Auto-Reply') !== false) {
            echo trim($lines[$i]) . "\n";
        }
    }
}
