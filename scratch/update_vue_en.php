<?php
$file = '/www/wwwroot/aiwhat.in/aiweb/lang/en.json';
$data = json_decode(file_get_contents($file), true);
$data['Pesan Masuk Total'] = 'Total Incoming Messages';
$data['Pesan Gagal'] = 'Failed Messages';
file_put_contents($file, json_encode($data, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE));
echo "Done";
