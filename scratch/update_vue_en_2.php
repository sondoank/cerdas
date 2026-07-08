<?php
$file = '/www/wwwroot/aiwhat.in/aiweb/lang/en.json';
$data = json_decode(file_get_contents($file), true);
$data['Kinerja AI & Interaksi Pesan'] = 'AI Performance & Message Interactions';
$data['Hari Ini'] = 'Today';
file_put_contents($file, json_encode($data, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE));
echo "Done";
