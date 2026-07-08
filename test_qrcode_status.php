<?php
define('LARAVEL_START', microtime(true));
require '/www/wwwroot/aiwhat.in/aiweb/vendor/autoload.php';
$app = require_once '/www/wwwroot/aiwhat.in/aiweb/bootstrap/app.php';
$app->make(Illuminate\Contracts\Console\Kernel::class)->bootstrap();

use App\Helpers\NewWa;
use Modules\Device\Models\Device;

$id = 212;
$json = NewWa::qrcode(['token' => $id]);
echo "QRCODE response: " . $json . "\n";

$res = json_decode($json);
if ($res && isset($res->qrcode) && strpos($res->qrcode, 'data:image') === 0) {
    echo "QRCODE FOUND (Base64)\n";
} else {
    echo "QRCODE NOT FOUND or NOT BASE64\n";
}
