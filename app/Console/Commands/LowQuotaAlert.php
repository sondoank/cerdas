<?php

namespace App\Console\Commands;

use App\Mail\DynamicNotificationEmail;
use App\Models\User;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Mail;

class LowQuotaAlert extends Command
{
    protected $signature = 'alert:low-quota';
    protected $description = 'Alert non-personal users when their AI balance is low';

    public function handle()
    {
        // Threshold for notification (e.g., Rp 10.000)
        $threshold = 10000;

        $users = User::where('status', 1)
            ->whereIn('produk', ['Office', 'Corporate'])
            ->where('credit_balance', '<', $threshold)
            ->get();

        foreach ($users as $user) {
            // ID 12: Notifikasi Saldo/Kuota Hampir Habis
            try {
                Mail::to($user->email)->send(new DynamicNotificationEmail(12, [
                    'nama' => $user->name,
                    'panggilan' => $user->panggilan ?? $user->name,
                    'balance' => number_format($user->credit_balance, 0, ',', '.'),
                    'threshold' => number_format($threshold, 0, ',', '.'),
                ]));
            } catch (\Exception $e) {
                Log::error("Failed to send Low Quota Alert to {$user->email}: " . $e->getMessage());
            }
        }
    }
}
