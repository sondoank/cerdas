<?php
require __DIR__ . '/../vendor/autoload.php';
$app = require_once __DIR__ . '/../bootstrap/app.php';
$kernel = $app->make(Illuminate\Contracts\Console\Kernel::class);
$kernel->bootstrap();

use Illuminate\Support\Facades\DB;
use App\Models\User;
use Carbon\Carbon;

// 1. Get the admin user
$adminUser = User::where('email', 'admin@aiwhat.in')->first();
if (!$adminUser) {
    echo "Admin user not found.\n";
    exit;
}

$adminId = $adminUser->id;
$tableName = "zu{$adminId}_contacts";

// Ensure table exists
$tables = DB::select("SHOW TABLES LIKE '$tableName'");
if (empty($tables)) {
    echo "Contacts table for admin ($tableName) does not exist.\n";
    exit;
}

// 2. Fetch all users to map their phones and emails
$allUsers = User::select('id', 'phone', 'email', 'exp_date', 'produk')->get();
$userPhones = [];
$userEmails = [];

foreach ($allUsers as $u) {
    if (!empty($u->phone)) {
        $cleanPhone = preg_replace('/[^0-9]/', '', $u->phone);
        $userPhones[$cleanPhone] = clone $u; // save the object to check exp_date and produk
    }
    if (!empty($u->email)) {
        $userEmails[strtolower($u->email)] = clone $u;
    }
}

// 3. Process all contacts in the admin's contact table
$contacts = DB::table($tableName)->get();

$updatedAktif = 0;
$updatedNonAktif = 0;
$updatedTrialAktif = 0;
$updatedTrialNonAktif = 0;

foreach ($contacts as $contact) {
    $cleanPhone = preg_replace('/[^0-9]/', '', $contact->phone ?? '');
    $email = strtolower($contact->email ?? '');

    $matchedUser = null;
    if (!empty($cleanPhone) && isset($userPhones[$cleanPhone])) {
        $matchedUser = $userPhones[$cleanPhone];
    } elseif (!empty($email) && isset($userEmails[$email])) {
        $matchedUser = $userEmails[$email];
    }

    if ($matchedUser) {
        $isActive = false;
        if (!empty($matchedUser->exp_date) && Carbon::parse($matchedUser->exp_date)->isFuture()) {
            $isActive = true;
        }

        $isTrial = false;
        if (stripos($matchedUser->produk ?? '', 'Trial') !== false) {
            $isTrial = true;
        }

        if ($isTrial) {
            $newCategory = $isActive ? 'AiWhat Trial Aktif' : 'AiWhat Trial Non Aktif';
        } else {
            $newCategory = $isActive ? 'AiWhat Aktif' : 'AiWhat Non Aktif';
        }

        // Update the category if it's different
        if ($contact->category !== $newCategory) {
            DB::table($tableName)
                ->where('id', $contact->id)
                ->update(['category' => $newCategory]);
            
            if ($isTrial) {
                if ($isActive) {
                    $updatedTrialAktif++;
                } else {
                    $updatedTrialNonAktif++;
                }
            } else {
                if ($isActive) {
                    $updatedAktif++;
                } else {
                    $updatedNonAktif++;
                }
            }
        }
    }
}

echo "Successfully updated contacts for {$adminUser->email}:\n";
echo "- $updatedAktif kontak diubah menjadi 'AiWhat Aktif'\n";
echo "- $updatedNonAktif kontak diubah menjadi 'AiWhat Non Aktif'\n";
echo "- $updatedTrialAktif kontak diubah menjadi 'AiWhat Trial Aktif'\n";
echo "- $updatedTrialNonAktif kontak diubah menjadi 'AiWhat Trial Non Aktif'\n";
