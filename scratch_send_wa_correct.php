<?php
require __DIR__.'/vendor/autoload.php';
$app = require_once __DIR__.'/bootstrap/app.php';
$kernel = $app->make(Illuminate\Contracts\Console\Kernel::class);
$kernel->bootstrap();

use App\Models\User;
use Modules\Device\Models\Device;
use App\Helpers\NewWa;

$user = User::where('email', 'bchnilamongan@gmail.com')->first();
$phone = '6285231396100';

if ($user) {
    $user->update(['phone' => $phone]);
    echo "Phone updated to $phone.\n";
}

// Explicitly use Device ID 1
$setting = Device::where('id', 1)->first();

if (!$setting) {
    echo "Device 1 not found.\n";
    exit;
}

$textMessage = "🎉 *Akun AiWhat Anda Telah Aktif!*\n\nHalo Bapak/Ibu {$user->name},\nSelamat datang di ekosistem AiWhat! Akun Anda untuk paket *12 Bulan* telah diaktifkan.\n\nDetail Akun:\nEmail: {$user->email}\nPassword: aiwhat1234\nKota: Lamongan\nBisnis: HNI\n\nSilakan login ke https://app.aiwhat.in\n\nTerima kasih!";

$dataText = [
    'device_id' => $setting->id,
    'token' => $setting->id,
    'phone' => $phone,
    'type' => 'text',
    'message' => $textMessage,
];

$json2 = NewWa::send($dataText);
echo "Text WA Result via Device 1: " . $json2 . "\n";
