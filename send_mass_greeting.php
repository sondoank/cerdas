<?php
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\DB;

define('LARAVEL_START', microtime(true));

// Bootstrap Laravel
require __DIR__ . '/vendor/autoload.php';
$app = require_once __DIR__ . '/bootstrap/app.php';
$kernel = $app->make(Illuminate\Contracts\Console\Kernel::class);
$kernel->bootstrap();

$subject = 'Selamat Hari Raya Idul Fitri 1447 H / 2026 M - CV Pairing Sarana Jaya';
$htmlFilePath = '/root/.gemini/antigravity/brain/48abd88f-bf1c-422f-bce8-a32577a3f31d/idul_fitri_email.html';

if (!file_exists($htmlFilePath)) {
    die("HTML payload file not found at: $htmlFilePath\n");
}

$html = file_get_contents($htmlFilePath);

// Fetch all users with valid emails
$users = DB::table('users')->whereNotNull('email')->where('email', '!=', '')->get();
$total = count($users);
echo "Found $total users with email addresses.\n";

$successCount = 0;
$failCount = 0;

foreach ($users as $index => $user) {
    if (!filter_var($user->email, FILTER_VALIDATE_EMAIL)) {
        echo "[".($index+1)."/$total] Skipping invalid email: {$user->email}\n";
        continue;
    }

    $to = $user->email;
    try {
        Mail::html($html, function ($message) use ($to, $subject) {
            $message->to($to)->subject($subject);
        });
        echo "[".($index+1)."/$total] Successfully sent email to $to\n";
        $successCount++;
    } catch (\Exception $e) {
        echo "[".($index+1)."/$total] Failed to send email to $to: " . $e->getMessage() . "\n";
        $failCount++;
    }

    // Optional: add a small delay to avoid rate limiting
    usleep(250000); // 0.25 seconds
}

echo "=====================================\n";
echo "Completed.\n";
echo "Successfully sent: $successCount\n";
echo "Failed: $failCount\n";
