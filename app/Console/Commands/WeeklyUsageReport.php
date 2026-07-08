<?php

namespace App\Console\Commands;

use App\Mail\DynamicNotificationEmail;
use App\Models\User;
use Carbon\Carbon;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Mail;

class WeeklyUsageReport extends Command
{
    protected $signature = 'report:weekly';
    protected $description = 'Send weekly AI usage report to all active users';

    public function handle()
    {
        $users = User::where('status', 1)->get();
        $startOfWeek = Carbon::now()->subWeek()->startOfWeek();
        $endOfWeek = Carbon::now()->subWeek()->endOfWeek();

        foreach ($users as $user) {
            $usage = DB::table('ai_usage_logs')
                ->where('user_id', $user->id)
                ->whereBetween('created_at', [$startOfWeek, $endOfWeek])
                ->count();

            // ID 9: Notifikasi Laporan Mingguan
            try {
                Mail::to($user->email)->send(new DynamicNotificationEmail(9, [
                    'nama' => $user->name,
                    'panggilan' => $user->panggilan ?? $user->name,
                    'usage' => $usage,
                    'balance' => number_format($user->credit_balance, 0, ',', '.'),
                    'start_date' => $startOfWeek->format('d M'),
                    'end_date' => $endOfWeek->format('d M Y'),
                ]));
            } catch (\Exception $e) {
                Log::error("Failed to send Weekly Report to {$user->email}: " . $e->getMessage());
            }
        }
    }
}
