<?php

use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

require __DIR__ . '/vendor/autoload.php';
$app = require_once __DIR__ . '/bootstrap/app.php';
$app->make(Illuminate\Contracts\Console\Kernel::class)->bootstrap();

$tables = DB::select('SHOW TABLES LIKE "zu%_responses"');
$tables[] = (object) ['Tables_in_' . env('DB_DATABASE') => 'responses'];

foreach ($tables as $tableInfo) {
    $tableName = array_values((array)$tableInfo)[0];
    echo "Processing table: $tableName\n";
    
    try {
        $indexes = Schema::getIndexes($tableName);
        $indexNames = array_column($indexes, 'name');
        
        Schema::table($tableName, function ($table) use ($tableName, $indexNames) {
            $tokenPhoneIndex = $tableName . '_token_phone_index';
            if (!in_array($tokenPhoneIndex, $indexNames)) {
                $table->index(['token', 'phone'], $tokenPhoneIndex);
                echo " - Added index (token, phone)\n";
            } else {
                echo " - Index (token, phone) already exists\n";
            }
            
            $createdAtIndex = $tableName . '_created_at_index';
            if (!in_array($createdAtIndex, $indexNames)) {
                $table->index('created_at', $createdAtIndex);
                echo " - Added index created_at\n";
            } else {
                echo " - Index created_at already exists\n";
            }
        });
    } catch (\Exception $e) {
        echo " - Error: " . $e->getMessage() . "\n";
    }
}
