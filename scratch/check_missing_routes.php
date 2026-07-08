<?php

$ziggyContent = file_get_contents('/www/wwwroot/aiwhat.in/aiweb/resources/js/ziggy.js');
// ziggyContent is like: const Ziggy = {"url":"https:\/\/aiwhat.in",...,"routes":{"name":...}}
preg_match('/"routes":(\{.*?\})\s*$/s', $ziggyContent, $matches);
if (!$matches) {
    die("Could not parse ziggy.js\n");
}
$ziggyRoutes = json_decode($matches[1], true);
if (!$ziggyRoutes) {
    die("Could not json_decode routes\n");
}

exec('cd /www/wwwroot/aiwhat.in/aiweb && php artisan route:list --json', $output);
$currentRoutes = json_decode(implode("\n", $output), true);

$currentRouteNames = [];
foreach ($currentRoutes as $route) {
    if (!empty($route['name'])) {
        $currentRouteNames[] = $route['name'];
    }
}

echo "Missing Routes:\n";
$missingCount = 0;
foreach ($ziggyRoutes as $name => $details) {
    // Ignore some default Laravel routes that might change or ziggy specific things
    if (!in_array($name, $currentRouteNames)) {
        echo "- " . $name . " (" . $details['uri'] . ")\n";
        $missingCount++;
    }
}

if ($missingCount == 0) {
    echo "No missing routes found.\n";
} else {
    echo "\nTotal missing: $missingCount\n";
}

