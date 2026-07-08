<?php
$device = \Modules\Device\Models\Device::where('id', 217)->first();
echo "Host: " . $device->server->host . "\n";
