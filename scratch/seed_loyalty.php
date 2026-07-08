<?php
require __DIR__.'/../vendor/autoload.php';
$app = require_once __DIR__.'/../bootstrap/app.php';
$app->make(Illuminate\Contracts\Console\Kernel::class)->bootstrap();

$user = \App\Models\User::find(26); // SonyCRM
if (!$user) {
    $user = \App\Models\User::first();
}
$userId = $user->id;

$phones = ['081234567890', '085612345678', '081398765432', '089600001111', '082155556666'];
$points = [2500, 1850, 920, 410, 150];

foreach ($phones as $index => $phone) {
    \Modules\Loyalty\Models\LoyaltyBalance::updateOrCreate(
        ['user_id' => $userId, 'customer_phone' => $phone],
        ['total_points' => $points[$index]]
    );
    
    \Modules\Loyalty\Models\LoyaltyTransaction::create([
        'user_id' => $userId,
        'customer_phone' => $phone,
        'points_earned' => $points[$index],
        'points_redeemed' => 0,
        'description' => 'Dummy Transaksi Kasir'
    ]);
}
echo "Dummy loyalty data created for User ID: " . $userId . "\n";
