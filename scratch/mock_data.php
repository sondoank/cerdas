<?php
require __DIR__.'/vendor/autoload.php';
$app = require_once __DIR__.'/bootstrap/app.php';
$kernel = $app->make(Illuminate\Contracts\Console\Kernel::class);
$kernel->bootstrap();

$user = \App\Models\User::find(28);
if ($user) {
    $tableName = "zu{$user->id}_responses";
    if (\Illuminate\Support\Facades\Schema::hasTable($tableName)) {
        // Clear old mock
        \Illuminate\Support\Facades\DB::table($tableName)->truncate();
        
        $inserts = [];
        $now = now();
        for ($i = 0; $i < 300; $i++) {
            // Random date in last 30 days
            $date = $now->copy()->subDays(rand(0, 30))->subHours(rand(0, 23))->subMinutes(rand(0, 59));
            $isAi = rand(1, 100) > 30 ? 1 : 0; // 70% chance AI replied
            $fromMe = $isAi ? 1 : 0; // If AI, it's from me. If not, it's incoming.
            
            $inserts[] = [
                'phone' => '628' . rand(100000000, 999999999),
                'name' => 'Mock User ' . $i,
                'message' => 'Ini adalah pesan dummy ke-' . $i,
                'from_me' => $fromMe,
                'ai' => $isAi,
                'status' => 'read',
                'created_at' => $date,
                'updated_at' => $date
            ];
        }
        
        foreach(array_chunk($inserts, 50) as $chunk) {
            \Illuminate\Support\Facades\DB::table($tableName)->insert($chunk);
        }
        echo "Successfully inserted 300 mock records.\n";
    } else {
        echo "Table does not exist.\n";
    }
} else {
    echo "User 28 not found.\n";
}
