<?php
require __DIR__.'/vendor/autoload.php';
$app = require_once __DIR__.'/bootstrap/app.php';
$kernel = $app->make(Illuminate\Contracts\Console\Kernel::class);
$kernel->bootstrap();

use App\Models\User;
use Modules\Device\Models\Device;
use App\Helpers\NewWa;

$user = User::where('email', 'bchnilamongan@gmail.com')->first();
$phone = '6286531396100';

$officialDeviceId = env('OFFICIAL_NOTIF_DEVICE_ID');
$setting = $officialDeviceId ? Device::find($officialDeviceId) : Device::where('id', 1)->first();
if (!$setting) $setting = Device::where('id', 1)->first();

$templateName = env('OFFICIAL_NOTIF_TEMPLATE_NAME', 'notifikasi_what25');
$templateLang = env('OFFICIAL_NOTIF_TEMPLATE_LANG', 'id');

$bodyParams = [
    ['type' => 'text', 'text' => 'Bapak/Ibu'],
    ['type' => 'text', 'text' => $user->name],
    ['type' => 'text', 'text' => 'Aktivasi Paket 12 Bulan'],
    ['type' => 'text', 'text' => $user->name],
    ['type' => 'text', 'text' => $phone],
    ['type' => 'text', 'text' => $user->email],
    ['type' => 'text', 'text' => 'Lamongan'],
    ['type' => 'text', 'text' => date('l')],
    ['type' => 'text', 'text' => now()->format('d F Y')],
    ['type' => 'text', 'text' => now()->format('H:i')],
    ['type' => 'text', 'text' => 'admin'],
];

$templateComponents = [
    [
        'type' => 'header',
        'parameters' => [
            [
                'type' => 'image',
                'image' => [
                    'link' => 'https://aiwhat.in/images/logo-aiwhat.png'
                ]
            ]
        ]
    ],
    [
        'type' => 'body',
        'parameters' => $bodyParams
    ]
];

$dataTemplate = [
    'device_id' => $setting->id,
    'token' => $setting->id,
    'phone' => $phone,
    'type' => 'template',
    'template' => [
        'name' => $templateName,
        'language' => ['code' => $templateLang],
        'components' => $templateComponents,
    ],
];

$json = NewWa::send($dataTemplate);
echo "Template WA Result: " . $json . "\n";

// Fallback to text message
$textMessage = "🎉 *Akun AiWhat Anda Telah Aktif!*\n\nHalo Bapak/Ibu {$user->name},\nSelamat datang di ekosistem AiWhat! Akun Anda untuk paket *12 Bulan* telah diaktifkan.\n\nDetail Akun:\nEmail: {$user->email}\nPassword: aiwhat1234\nKota: Lamongan\nBisnis: HNI\n\nSilakan login ke https://app.aiwhat.in\n\nTerima kasih!";

$dataText = [
    'device_id' => $setting->id,
    'token' => $setting->id,
    'phone' => $phone,
    'type' => 'text',
    'message' => $textMessage,
];
$json2 = NewWa::send($dataText);
echo "Text WA Result: " . $json2 . "\n";
