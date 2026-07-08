<?php
require __DIR__ . '/../vendor/autoload.php';
$app = require_once __DIR__ . '/../bootstrap/app.php';
$kernel = $app->make(Illuminate\Contracts\Console\Kernel::class);
$kernel->bootstrap();

use Illuminate\Support\Facades\DB;
use App\Models\User;
use Carbon\Carbon;

// Get all users
$users = User::select('id', 'name', 'phone', 'email', 'exp_date')->get();

$userPhones = [];
$userEmails = [];
$userMap = [];

foreach ($users as $user) {
    $isActive = 'Tidak Aktif';
    if (!empty($user->exp_date) && Carbon::parse($user->exp_date)->isFuture()) {
        $isActive = 'Aktif';
    }
    $user->is_active_status = $isActive;
    
    $userMap[$user->id] = $user;
    
    if (!empty($user->phone)) {
        // Normalize phone number (strip non-digits, ensure starts with 62 or similar if needed, or just keep as is since system uses 62 usually)
        $cleanPhone = preg_replace('/[^0-9]/', '', $user->phone);
        $userPhones[$cleanPhone] = $user->id;
    }
    if (!empty($user->email)) {
        $userEmails[strtolower($user->email)] = $user->id;
    }
}

// Get all contact tables
$tables = DB::select("SHOW TABLES LIKE 'zu%_contacts'");
$matchedContacts = [];

foreach ($tables as $tableObj) {
    $tableName = array_values((array)$tableObj)[0];
    
    // Extract owner user id from table name (e.g. zu1_contacts -> 1)
    preg_match('/zu(\d+)_contacts/', $tableName, $matches);
    $ownerId = $matches[1] ?? null;
    $ownerName = $ownerId && isset($userMap[$ownerId]) ? $userMap[$ownerId]->name : "Unknown (ID: $ownerId)";

    $contacts = DB::table($tableName)->select('id', 'name', 'phone', 'email', 'category')->get();

    foreach ($contacts as $contact) {
        $cleanPhone = preg_replace('/[^0-9]/', '', $contact->phone ?? '');
        $email = strtolower($contact->email ?? '');

        $matchedUserId = null;
        if (!empty($cleanPhone) && isset($userPhones[$cleanPhone])) {
            $matchedUserId = $userPhones[$cleanPhone];
        } elseif (!empty($email) && isset($userEmails[$email])) {
            $matchedUserId = $userEmails[$email];
        }

        if ($matchedUserId) {
            $matchedAccount = $userMap[$matchedUserId];
            $matchedContacts[] = [
                'owner' => $ownerName,
                'contact_name' => $contact->name,
                'contact_phone' => $contact->phone,
                'contact_category' => $contact->category,
                'aiwhat_account_name' => $matchedAccount->name,
                'aiwhat_account_phone' => $matchedAccount->phone,
                'aiwhat_account_status' => $matchedAccount->is_active_status,
                'aiwhat_account_exp_date' => $matchedAccount->exp_date,
            ];
        }
    }
}

echo json_encode($matchedContacts, JSON_PRETTY_PRINT);
