<?php
$res = \App\Helpers\NewWa::send([
    'token' => 217,
    'phone' => '6287885072323',
    'message' => 'Testing from AI with NewWa'
]);
echo "Result: " . $res . "\n";
