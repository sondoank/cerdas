<?php
require __DIR__ . '/../vendor/autoload.php';
$app = require_once __DIR__ . '/../bootstrap/app.php';
$kernel = $app->make(Illuminate\Contracts\Http\Kernel::class);
$kernel->handle(Illuminate\Http\Request::capture());

use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

$userId = 1;
$antrianTable = "zu{$userId}_antrians";
$responseTable = "zu{$userId}_responses";

if (!Schema::hasTable($antrianTable) || !Schema::hasTable($responseTable)) {
    die("Tables not found.\n");
}

echo "Syncing $antrianTable to $responseTable...\n";

// Get successful blasts that are not in responses
$blasts = DB::table($antrianTable)
    ->where('status', 2)
    ->whereNotNull('messageid')
    ->get();

$count = 0;
foreach ($blasts as $item) {
    // Check if already exists in responses
    $exists = DB::table($responseTable)->where('message_id', $item->messageid)->exists();
    
    if (!$exists) {
        DB::table($responseTable)->insert([
            'token' => $item->device_id,
            'phone' => $item->phone,
            'name' => 'Official Broadcast',
            'message' => $item->message,
            'from_me' => 'Y',
            'message_id' => $item->messageid,
            'status' => 'sent',
            'created_at' => $item->sent_at ?? $item->updated_at ?? $item->created_at,
            'updated_at' => $item->updated_at ?? now(),
        ]);
        $count++;
    }
}

echo "Sync completed. $count messages added to chat history.\n";
