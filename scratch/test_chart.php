<?php
$currentFilter = 'today';
$chartData = [];

// 1. Initialize Chart Data Template
if ($currentFilter == 'today') {
    for ($i = 0; $i <= 23; $i++) {
        $hourKey = str_pad($i, 2, '0', STR_PAD_LEFT) . ':00';
        $chartData[$i] = [
            'date' => $hourKey,
            'total_masuk' => 0,
            'total_ai' => 0
        ];
    }
}

// 2. Populate Chart Data and Stats if Table Exists
$responses = [
    (object)['hour' => 10, 'count' => 5, 'from_me' => 0, 'ai' => 1],
    (object)['hour' => 10, 'count' => 2, 'from_me' => 0, 'ai' => 0],
    (object)['hour' => 15, 'count' => 8, 'from_me' => 0, 'ai' => 1],
];

if ($currentFilter == 'today') {
    foreach($responses as $res) {
        $hourIndex = $res->hour;
        if (isset($chartData[$hourIndex])) {
            if ($res->from_me == 0) {
                $chartData[$hourIndex]['total_masuk'] += $res->count;
            }
            if ($res->ai == 1) {
                $chartData[$hourIndex]['total_ai'] += $res->count;
            }
        }
    }
}

$chartData = array_values($chartData);
print_r($chartData);
