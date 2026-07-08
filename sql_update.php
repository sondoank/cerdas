<?php
require __DIR__.'/vendor/autoload.php';
$app = require_once __DIR__.'/bootstrap/app.php';
$app->make('Illuminate\Contracts\Console\Kernel')->bootstrap();

use Illuminate\Support\Facades\DB;

try {
    DB::statement("ALTER TABLE devices ADD COLUMN shared_user_id BIGINT UNSIGNED NULL AFTER user_id");
} catch (\Exception $e) {
    echo "Column might already exist: " . $e->getMessage() . "\n";
}
DB::table('devices')->where('id', 287)->update(['shared_user_id' => 327]);
echo "SUCCESS_SQL_UPDATE\n";
