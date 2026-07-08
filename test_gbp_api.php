<?php
// Test Google Business Profile API
require __DIR__.'/vendor/autoload.php';

$app = require_once __DIR__.'/bootstrap/app.php';
$app->make('Illuminate\Contracts\Console\Kernel')->bootstrap();

echo "=== Testing Google Business Profile API ===\n\n";

// Get the latest connected account
$account = \App\Models\SocialMediaAccount::where('platform', 'google')
    ->where('user_id', 1)
    ->orderBy('created_at', 'desc')
    ->first();

if (!$account) {
    echo "No Google account found in database.\n";
    echo "This means the OAuth flow completed but no accounts were saved.\n";
    exit;
}

echo "Found Google account:\n";
echo "- Account ID: " . $account->account_id . "\n";
echo "- Account Name: " . $account->account_name . "\n";
echo "- Created: " . $account->created_at . "\n\n";

echo "Access Token (first 20 chars): " . substr($account->access_token, 0, 20) . "...\n\n";

// Test API call
echo "Testing API call to get accounts...\n";
$response = \Illuminate\Support\Facades\Http::withToken($account->access_token)
    ->get('https://mybusinessaccountmanagement.googleapis.com/v1/accounts');

echo "Status: " . $response->status() . "\n";
echo "Response:\n";
echo json_encode($response->json(), JSON_PRETTY_PRINT) . "\n";
