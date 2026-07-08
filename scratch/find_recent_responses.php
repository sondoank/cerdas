<?php
require __DIR__ . '/../vendor/autoload.php';
$app = require_once __DIR__ . '/../bootstrap/app.php';
$kernel = $app->make(Illuminate\Contracts\Http\Kernel::class);
$kernel->handle(Illuminate\Http\Request::capture());

use Illuminate\Support\Facades\DB;

$tables = DB::select('SHOW TABLES LIKE "zu%_responses"');
foreach ($tables as $table) {
    $vars = get_object_vars($table);
    $name = reset($vars);
    try {
        $count = DB::table($name)->where('created_at', '>=', '2026-05-12')->count();
        if ($count > 0) {
            echo "$name: $count\n";
        }
    } catch (\Exception $e) {}
}
