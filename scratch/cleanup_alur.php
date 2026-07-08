<?php
$file = '/www/wwwroot/aiwhat.in/aiweb/resources/views/alur-ekosistem.blade.php';
$lines = file($file);
// Remove lines 822-1089 (0-indexed: 821-1088)
$before = array_slice($lines, 0, 821);
$after = array_slice($lines, 1089);
$result = array_merge($before, $after);
file_put_contents($file, implode('', $result));
echo "Removed old duplicate section. New total lines: " . count($result) . "\n";
