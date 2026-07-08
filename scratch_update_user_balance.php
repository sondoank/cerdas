<?php
require __DIR__.'/vendor/autoload.php';
$app = require_once __DIR__.'/bootstrap/app.php';
$kernel = $app->make(Illuminate\Contracts\Console\Kernel::class);
$kernel->bootstrap();

$email = 'lisonahmad@gmail.com';
$user = \App\Models\User::where('email', $email)->first();
if ($user) {
    $user->increment('credit_balance', 50000);
    $user->refresh();
    echo "Berhasil! Saldo sekarang: Rp " . number_format($user->credit_balance, 0, ',', '.') . "\n";
} else {
    $users = \App\Models\User::where('email', 'LIKE', '%lisonahmad%')->get();
    if ($users->count() > 0) {
        echo "User tidak ditemukan persis, tapi ada kemiripan:\n";
        foreach ($users as $u) {
            echo "- " . $u->email . "\n";
        }
    } else {
        echo "User dengan email tersebut tidak ditemukan.\n";
    }
}
