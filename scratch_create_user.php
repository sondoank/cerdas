<?php
require __DIR__.'/vendor/autoload.php';
$app = require_once __DIR__.'/bootstrap/app.php';
$kernel = $app->make(Illuminate\Contracts\Console\Kernel::class);
$kernel->bootstrap();

use App\Models\User;
use Modules\Device\Models\Device;
use Modules\SettingAi\Models\SettingAi;
use Modules\Produk\Models\Produk;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;

$email = 'bchnilamongan@gmail.com';
$name = 'Misbahul Munir';
$password = 'aiwhat1234';

$user = User::where('email', $email)->first();
if (!$user) {
    $user = User::create([
        'name' => $name,
        'email' => $email,
        'password' => Hash::make($password),
        'username' => 'misbahul' . rand(100, 999),
        'role_id' => 2,
        'exp_date' => now()->addDays(365),
        'produk' => 'Promo 12 Bulan',
        'saldo' => 0,
    ]);
    
    $set_default = SettingAi::where('id', 1)->first();
    $set_ai = SettingAi::create([
        'title' => 'Set AI ' . $user->name,
        'user_id' => $user->id,
        'prompt_ai' => $set_default->prompt_ai ?? '',
    ]);

    $device = Device::create([
        'label' => $user->name,
        'user_id' => $user->id,
        'server_id' => '1',
        'setting_ai_id' => $set_ai->id,
        'status' => 'OFFLINE',
        'exp_date' => $user->exp_date,
        'exp_status' => '1',
        'ai' => 0,
    ]);

    Produk::create([
        'user_id' => $user->id,
        'device_id' => $device->id,
        'limitation' => 100000, 
        'wa_type' => 'unofficial',
    ]);
    
    echo "User created successfully. ID: {$user->id}\n";
} else {
    // Update existing user
    $user->update([
        'exp_date' => now()->addDays(365),
        'produk' => 'Promo 12 Bulan'
    ]);
    echo "User updated successfully. ID: {$user->id}\n";
}
