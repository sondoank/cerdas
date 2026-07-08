<?php
require __DIR__.'/vendor/autoload.php';
$app = require_once __DIR__.'/bootstrap/app.php';
$kernel = $app->make(Illuminate\Contracts\Console\Kernel::class);
$kernel->bootstrap();

$registers = \Modules\Pos\Models\PosRegister::get(['user_id', 'token', 'name']);
echo "Available tokens in PosRegister:\n";
foreach($registers as $s) {
    echo $s->token . " (User ID: " . $s->user_id . ", Name: " . $s->name . ")\n";
}
