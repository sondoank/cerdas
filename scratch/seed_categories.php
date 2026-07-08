<?php

require '/www/wwwroot/aiwhat.in/aiweb/vendor/autoload.php';
$app = require_once '/www/wwwroot/aiwhat.in/aiweb/bootstrap/app.php';
$kernel = $app->make(Illuminate\Contracts\Console\Kernel::class);
$kernel->bootstrap();

$categories = [
    ['name' => '🏢 Perusahaan / Bisnis / Dagang'],
    ['name' => '🍔 F&B / Kuliner / Restoran'],
    ['name' => '🏫 Pendidikan / Sekolah / Akademi'],
    ['name' => '🏥 Jasa Kesehatan / Klinik / Apotek'],
    ['name' => '👥 Komunitas / Sosial / Yayasan'],
    ['name' => '🏨 Perhotelan & Kos-Kosan'],
    ['name' => '🚗 Otomotif & Bengkel Jasa Servis'],
    ['name' => '🏋️ Kebugaran, Salon & Kecantikan']
];

foreach ($categories as $cat) {
    if (!App\Models\IndustryCategory::where('name', $cat['name'])->exists()) {
        $model = new App\Models\IndustryCategory();
        $model->name = $cat['name'];
        $model->save();
    }
}

echo "Inserted categories successfully.\n";
