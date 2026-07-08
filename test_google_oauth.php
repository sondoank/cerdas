<?php
// Test script to verify Google OAuth configuration
require __DIR__.'/vendor/autoload.php';

$app = require_once __DIR__.'/bootstrap/app.php';
$app->make('Illuminate\Contracts\Console\Kernel')->bootstrap();

$clientId = \App\Models\SystemSetting::where('key', 'google_client_id')->value('value');
$clientSecret = \App\Models\SystemSetting::where('key', 'google_client_secret')->value('value');
$redirectUri = route('sm_panel.callback.google');

echo "=== Google OAuth Configuration ===\n\n";
echo "Client ID: " . $clientId . "\n";
echo "Client ID Length: " . strlen($clientId) . "\n\n";
echo "Client Secret: " . substr($clientSecret, 0, 10) . "..." . substr($clientSecret, -5) . "\n";
echo "Client Secret Length: " . strlen($clientSecret) . "\n\n";
echo "Redirect URI: " . $redirectUri . "\n\n";

echo "=== Testing Token Exchange (simulated) ===\n";
echo "This would send a POST request to: https://oauth2.googleapis.com/token\n";
echo "With parameters:\n";
echo "  - client_id: " . $clientId . "\n";
echo "  - client_secret: [HIDDEN]\n";
echo "  - redirect_uri: " . $redirectUri . "\n";
echo "  - grant_type: authorization_code\n";
echo "  - code: [FROM_GOOGLE]\n\n";

echo "=== IMPORTANT ===\n";
echo "Make sure the Redirect URI above EXACTLY matches what you entered in Google Cloud Console!\n";
echo "Even a trailing slash difference will cause 'invalid_client' error.\n";
