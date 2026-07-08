<?php
require 'vendor/autoload.php';
$app = require_once 'bootstrap/app.php';
$kernel = $app->make(Illuminate\Contracts\Console\Kernel::class);
$kernel->bootstrap();

$a = new App\Models\Antrian();
$a->setDynamicTable(1);
echo "Processing: " . $a->newQuery()->where('status', 6)->count() . "\n";
echo "Pending: " . $a->newQuery()->where('status', 1)->count() . "\n";
echo "Sent today: " . $a->newQuery()->where('status', 2)->whereDate('created_at', today())->count() . "\n";
echo "Failed today: " . $a->newQuery()->where('status', 3)->whereDate('created_at', today())->count() . "\n";
