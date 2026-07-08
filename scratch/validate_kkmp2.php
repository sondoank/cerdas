<?php
require __DIR__.'/../vendor/autoload.php';
$app = require_once __DIR__.'/../bootstrap/app.php';
$kernel = $app->make(Illuminate\Contracts\Console\Kernel::class);
$kernel->bootstrap();
use Illuminate\Support\Facades\DB;

$template = DB::table('meta_templates')->where('name','kkmp_2')->first();
if(!$template){ echo "Template not found\n"; exit; }
$components = $template->components;
$decoded = json_decode($components, true);
if(json_last_error()!==JSON_ERROR_NONE){
    echo "JSON decode error: ".json_last_error_msg()."\n";
    var_dump($components);
} else {
    echo "Components JSON is valid.\n";
    // Optionally pretty print a part
    echo json_encode($decoded, JSON_PRETTY_PRINT|JSON_UNESCAPED_UNICODE)."\n";
}
?>
