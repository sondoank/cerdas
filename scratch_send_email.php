<?php
require __DIR__.'/vendor/autoload.php';
$app = require_once __DIR__.'/bootstrap/app.php';
$kernel = $app->make(Illuminate\Contracts\Console\Kernel::class);
$kernel->bootstrap();

use App\Models\User;
use Illuminate\Support\Facades\Mail;

$user = User::where('email', 'bchnilamongan@gmail.com')->first();
if ($user) {
    try {
        Mail::to($user->email)->send(new \App\Mail\AccountActivatedEmail($user, now()->addDays(365)->format('d M Y'), 12));
        echo "Email sent successfully.\n";
    } catch (\Exception $e) {
        echo "Failed to send email: " . $e->getMessage() . "\n";
    }
} else {
    echo "User not found.\n";
}
