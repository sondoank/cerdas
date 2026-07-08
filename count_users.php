<?php
// Script to count 12-month subscribers
require __DIR__ . '/vendor/autoload.php';
$app = require_once __DIR__ . '/bootstrap/app.php';
$kernel = $app->make(Illuminate\Contracts\Console\Kernel::class);
$kernel->bootstrap();

use Illuminate\Support\Facades\DB;

$users = DB::table('users')->whereNotNull('langganan')->limit(5)->get();
echo "Users sample:\n";
print_r($users);

$orders = DB::select("SHOW COLUMNS FROM orders");
echo "Orders columns:\n";
foreach($orders as $col) echo "{$col->Field}\n";

$orders_data = DB::table('orders')->limit(5)->get();
echo "Orders sample:\n";
print_r($orders_data);
