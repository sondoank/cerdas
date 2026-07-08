<?php
require 'vendor/autoload.php';
$app = require_once 'bootstrap/app.php';
$kernel = $app->make(Illuminate\Contracts\Console\Kernel::class);
$kernel->bootstrap();

use Illuminate\Support\Facades\DB;
$logs = DB::table('meta_webhook_logs')->orderBy('id', 'desc')->limit(10)->get();
echo json_encode($logs);
