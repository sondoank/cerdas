<?php
require __DIR__ . '/../vendor/autoload.php';
$app = require_once __DIR__ . '/../bootstrap/app.php';
$kernel = $app->make(Illuminate\Contracts\Http\Kernel::class);
$kernel->handle(Illuminate\Http\Request::capture());

use Illuminate\Support\Facades\Artisan;

echo "Clearing route cache...<br>";
Artisan::call('route:clear');
echo Artisan::output() . "<br>";

echo "Clearing config cache...<br>";
Artisan::call('config:clear');
echo Artisan::output() . "<br>";

echo "Clearing cache...<br>";
Artisan::call('cache:clear');

