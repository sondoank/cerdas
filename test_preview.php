<?php
require __DIR__.'/vendor/autoload.php';
$app = require_once __DIR__.'/bootstrap/app.php';
$kernel = $app->make(Illuminate\Contracts\Http\Kernel::class);
$request = Illuminate\Http\Request::create('/shop/official?preview_id=test1234', 'GET');
\Illuminate\Support\Facades\Cache::put('test1234', [
    'theme_color' => '#ff0000',
    'welcome_text' => 'Testing',
    'banner_image' => 'data:image/png;base64,1234'
], 10);
$response = $kernel->handle($request);
echo $response->getContent();
