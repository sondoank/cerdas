<?php
use App\Helpers\NewWa;
use Modules\Device\Models\Device;

require __DIR__.'/vendor/autoload.php';
$app = require_once __DIR__.'/bootstrap/app.php';
$kernel = $app->make(Illuminate\Contracts\Console\Kernel::class);
$kernel->bootstrap();

$token = 1; // Assuming device ID 1
$phone = '62895361034833'; // Target phone number (User's number or a test number)

echo "Testing Typing Indicator for Token: $token, Phone: $phone\n";

$response = NewWa::typing(['token' => $token, 'phone' => $phone, 'presence' => 'composing']);

echo "Response: " . $response . "\n";
