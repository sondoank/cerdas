<?php

require __DIR__ . '/vendor/autoload.php';
$app = require_once __DIR__ . '/bootstrap/app.php';
$kernel = $app->make(Illuminate\Contracts\Console\Kernel::class);
$kernel->bootstrap();

use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

$tables = DB::select("SHOW TABLES LIKE 'zu%_antrians'");
$columnName = 'sending_mode';

foreach ($tables as $table) {
    $tableName = array_values((array)$table)[0];
    
    if (!Schema::hasColumn($tableName, $columnName)) {
        echo "Updating table: $tableName\n";
        Schema::table($tableName, function ($table) use ($columnName) {
            $table->string($columnName)->default('cloud')->after('status')->comment('cloud: Server, mobile: APK');
        });
    } else {
        echo "Table $tableName already has the column.\n";
    }
}

echo "Finished updating " . count($tables) . " tables.\n";
