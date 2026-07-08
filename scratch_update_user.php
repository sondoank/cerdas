<?php
require __DIR__.'/vendor/autoload.php';
$app = require_once __DIR__.'/bootstrap/app.php';
$kernel = $app->make(Illuminate\Contracts\Console\Kernel::class);
$kernel->bootstrap();

use App\Models\User;

$user = User::where('email', 'bchnilamongan@gmail.com')->first();
if ($user) {
    $user->update(['phone' => '6286531396100']);
    echo "Phone updated.\n";
}
