<?php
require __DIR__.'/../vendor/autoload.php';
$app = require_once __DIR__.'/../bootstrap/app.php';
$app->make(Illuminate\Contracts\Console\Kernel::class)->bootstrap();

$items = \DB::table('zu242_antrians')->where('status', '5')->get();
$bad = [];
foreach($items as $item) {
    $response = \App\Helpers\NewWa::send(['token' => 217, 'phone' => $item->phone, 'message' => 'Tes invalid']);
    if (strpos($response, 'Connection Closed') !== false) {
        $bad[] = $item->id;
        \DB::table('zu242_antrians')->where('id', $item->id)->update(['status' => 4, 'report' => 'Gagal / Invalid Number (Connection Closed)']);
        echo "Marked {$item->phone} as invalid\n";
    }
}
\DB::table('zu242_antrians')->where('status', '5')->update(['status' => 1, 'pause' => 1, 'report' => 'Retrying Valid']);
echo "Resumed the rest of the queue.\n";
