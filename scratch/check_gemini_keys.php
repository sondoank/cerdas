<?php
use Modules\SettingAi\Models\AiApiKey;
use App\Helpers\Gemini;
use Illuminate\Support\Facades\Log;

require __DIR__ . '/vendor/autoload.php';
$app = require_once __DIR__ . '/bootstrap/app.php';
$kernel = $app->make(Illuminate\Contracts\Console\Kernel::class);
$kernel->bootstrap();

$keys = AiApiKey::where('provider', 'gemini')->where('is_active', true)->get();
echo "Checking " . $keys->count() . " Gemini keys...\n";

foreach ($keys as $key) {
    try {
        echo "Testing Key ID {$key->id}... ";
        Gemini::generateContent('test-user', 'You are a tester.', 'Hi', null, 'Tester');
        echo "OK\n";
    } catch (\Exception $e) {
        echo "FAILED: " . $e->getMessage() . "\n";
        if (strpos($e->getMessage(), '403') !== false || strpos($e->getMessage(), 'denied') !== false) {
            echo "Deactivating Key ID {$key->id} due to 403 error.\n";
            $key->update(['is_active' => false, 'report' => $e->getMessage()]);
        }
    }
}
