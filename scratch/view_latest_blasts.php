<?php
require __DIR__ . '/../vendor/autoload.php';
$app = require_once __DIR__ . '/../bootstrap/app.php';
$kernel = $app->make(Illuminate\Contracts\Http\Kernel::class);
$kernel->handle(Illuminate\Http\Request::capture());

use Illuminate\Support\Facades\DB;

$data = DB::table('zu1_antrians')->where('status', 2)->orderBy('id', 'desc')->limit(5)->get(['id', 'phone', 'message', 'created_at']);
print_r($data->toArray());
