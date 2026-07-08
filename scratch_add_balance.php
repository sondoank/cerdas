<?php
require __DIR__.'/vendor/autoload.php';
$app = require_once __DIR__.'/bootstrap/app.php';
$kernel = $app->make(Illuminate\Contracts\Console\Kernel::class);
$kernel->bootstrap();

use App\Models\User;

$user = User::where('email', 'bchnilamongan@gmail.com')->first();
if ($user) {
    $user->credit_balance += 50000;
    $user->save();
    echo "Balance added successfully. New balance: " . $user->credit_balance . "\n";
} else {
    echo "User not found.\n";
}
