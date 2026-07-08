<?php
require 'vendor/autoload.php';
$app = require_once 'bootstrap/app.php';
$kernel = $app->make(Illuminate\Contracts\Console\Kernel::class);
$kernel->bootstrap();

$a = new App\Models\Antrian();
$a->setDynamicTable(1);
$updated = $a->newQuery()->where('status', 6)->update(['status' => 1]);
echo "Reset $updated stuck tasks.\n";
