<?php
require __DIR__ . '/vendor/autoload.php';
$app = require_once __DIR__ . '/bootstrap/app.php';
$kernel = $app->make(Illuminate\Contracts\Console\Kernel::class);
$kernel->bootstrap();

$data = \App\Models\User::whereNotNull('exp_date')->where('exp_date', '<', now())->select('id', 'name', 'phone', 'email', 'exp_date')->get()->toArray();
file_put_contents('/tmp/expired_accounts.json', json_encode($data, JSON_PRETTY_PRINT));

echo "Saved " . count($data) . " accounts to /tmp/expired_accounts.json\n";
