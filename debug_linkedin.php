<?php

use App\Models\SystemSetting;
use Illuminate\Support\Facades\Route;

echo "Checking LinkedIn Configuration...\n";

$clientId = SystemSetting::where('key', 'linkedin_client_id')->value('value');
$clientSecret = SystemSetting::where('key', 'linkedin_client_secret')->value('value');
$routeUri = route('sm_panel.callback.linkedin');

echo "Client ID from DB: " . ($clientId ? $clientId : 'NOT FOUND') . "\n";
echo "Client Secret from DB: " . ($clientSecret ? substr($clientSecret, 0, 5) . '...' . substr($clientSecret, -5) : 'NOT FOUND') . "\n";
echo "Generated Redirect URI: " . $routeUri . "\n";

echo "Length of Client ID: " . strlen($clientId) . "\n";
echo "Length of Client Secret: " . strlen($clientSecret) . "\n";

// Check for hidden whitespace
if (trim($clientId) !== $clientId) {
    echo "WARNING: Client ID has leading/trailing whitespace!\n";
}
if (trim($clientSecret) !== $clientSecret) {
    echo "WARNING: Client Secret has leading/trailing whitespace!\n";
}
