<?php
require 'vendor/autoload.php';
$app = require_once 'bootstrap/app.php';
$kernel = $app->make(Illuminate\Contracts\Console\Kernel::class);
$kernel->bootstrap();

$id = 277;
$setting = Modules\Device\Models\Device::where('id', $id)->with('server')->first();
$data = [
    'token' => $setting->id,
    'message' => 'test pesan',
    'phone' => '0812345678',
    'delay' => 1
];
$json = App\Helpers\NewWa::send($data);
echo "NewWa::send Output:\n";
var_dump($json);
