<?php
require __DIR__ . '/vendor/autoload.php';
$app = require_once __DIR__ . '/bootstrap/app.php';
$kernel = $app->make(Illuminate\Contracts\Console\Kernel::class);
$kernel->bootstrap();

$user = \App\Models\User::where('email', 'fxacademyid@gmail.com')->first();
if ($user) {
    $user->produk = 'Personal';
    $user->credit_balance = 0.00;
    // I will keep media_active and ads_active as they were likely 0 before. Wait, I'll set them to 1 if needed, but Data Jelajah is controlled by MenuHelpers now.
    // I'll revert them to 0 as well.
    $user->media_active = 0;
    $user->ads_active = 0;
    $user->save();
    echo "User reverted: produk=Personal, credit_balance=0.00\n";
} else {
    echo "User not found\n";
}
