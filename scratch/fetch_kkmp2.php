<?php
require __DIR__.'/../vendor/autoload.php';
$app = require_once __DIR__.'/../bootstrap/app.php';
$kernel = $app->make(Illuminate\Contracts\Console\Kernel::class);
$kernel->bootstrap();
use Illuminate\Support\Facades\DB;

$templates = DB::table('meta_templates')->where('name', 'kkmp_2')->first();
if ($templates) {
    echo json_encode($templates, JSON_PRETTY_PRINT);
} else {
    echo "Template kkmp_2 not found";
}
?>
