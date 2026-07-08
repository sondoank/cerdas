<?php
require '/www/wwwroot/aiwhat.in/aiweb/vendor/autoload.php';
$app = require_once '/www/wwwroot/aiwhat.in/aiweb/bootstrap/app.php';
$kernel = $app->make(Illuminate\Contracts\Console\Kernel::class);
$kernel->bootstrap();

$columns = Illuminate\Support\Facades\Schema::getColumnListing('artikels');
echo json_encode($columns);
