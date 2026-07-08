<?php
$user = \App\Models\User::where('email', 'fxacademyid@gmail.com')->first();
if (!$user) {
    echo "User not found\n";
    exit;
}
echo "User ID: " . $user->id . "\n";
echo "Name: " . $user->name . "\n";

echo "\n--- Devices ---\n";
$devices = \Modules\Device\Models\Device::where('user_id', $user->id)->get();
foreach ($devices as $d) {
    echo "ID: {$d->id}, Name: {$d->name}, Status: {$d->status}\n";
}

echo "\n--- Landingpages Pro ---\n";
$lps = \App\Models\LandingpagePro::where('user_id', $user->id)->get();
foreach ($lps as $lp) {
    echo "Title: {$lp->title}\n";
    echo "URL: {$lp->url}\n";
    echo "Device ID set: " . ($lp->device_id ?: 'NULL') . "\n";
    echo "Auto Reply Enabled: " . ($lp->enable_auto_reply ? 'Yes' : 'No') . "\n";
    echo "Auto Reply Message: {$lp->auto_reply_message}\n";
    echo "Components: \n";
    $components = is_string($lp->components) ? json_decode($lp->components, true) : $lp->components;
    if(is_array($components)){
        foreach($components as $comp) {
            if($comp['type'] == 'contact_form') {
                echo "  - Contact Form Fields: " . json_encode($comp['data']['fields'] ?? []) . "\n";
            }
        }
    }
    echo "----------------------\n";
}
