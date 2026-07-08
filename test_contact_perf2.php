<?php
require __DIR__.'/vendor/autoload.php';
$app = require_once __DIR__.'/bootstrap/app.php';
$kernel = $app->make(Illuminate\Contracts\Console\Kernel::class);
$kernel->bootstrap();

\Auth::loginUsingId(1);
$start = microtime(true);
$contacts = \App\Models\Contact::limit(100)->get();
echo "Time taken for 100 records: " . (microtime(true) - $start) . " seconds\n";
