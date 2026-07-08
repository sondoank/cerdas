<?php
require __DIR__.'/../vendor/autoload.php';
$app = require_once __DIR__.'/../bootstrap/app.php';
$kernel = $app->make(Illuminate\Contracts\Console\Kernel::class);
$kernel->bootstrap();

$collection = (new \Rap2hpoutre\FastExcel\FastExcel())->import(storage_path('app/public/imports/uid174__6a203cd1b2509.xlsx'));
$firstRow = $collection->first();
echo "Headers in Excel:\n";
print_r(array_keys($firstRow));
