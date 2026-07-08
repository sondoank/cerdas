<?php
require __DIR__.'/../vendor/autoload.php';
$app = require_once __DIR__.'/../bootstrap/app.php';
$kernel = $app->make(Illuminate\Contracts\Http\Kernel::class);

$request = Illuminate\Http\Request::create('/dashboard?chart_filter=today', 'GET');
// We need to bypass auth or authenticate as user 1
\Illuminate\Support\Facades\Auth::loginUsingId(1);
$response = $kernel->handle($request);

echo $response->getContent();
