<?php
require __DIR__.'/../vendor/autoload.php';
$app = require_once __DIR__.'/../bootstrap/app.php';
$kernel = $app->make(Illuminate\Contracts\Http\Kernel::class);

$request = Illuminate\Http\Request::create('/dashboard', 'GET');
$request->setLaravelSession($app['session']->driver());
$request->session()->put('locale', 'en');
app()->setLocale('en');

// Get HandleInertiaRequests
$middleware = new \App\Http\Middleware\HandleInertiaRequests();
$props = $middleware->share($request);

echo "Locale: " . $props['locale'] . "\n";
echo "Translations:\n";
$trans = $props['translations']();
echo "Kinerja: " . ($trans['Kinerja AI & Interaksi Pesan'] ?? 'MISSING') . "\n";
echo "Total: " . ($trans['Pesan Masuk Total'] ?? 'MISSING') . "\n";
echo "Gagal: " . ($trans['Pesan Gagal'] ?? 'MISSING') . "\n";
echo "Hari Ini: " . ($trans['Hari Ini'] ?? 'MISSING') . "\n";
