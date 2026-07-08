<?php

namespace App\Console\Commands;

use App\Helpers\MyFunction;
use App\Jobs\ProsesJob;
use App\Jobs\ProsesPesan;
use App\Models\User;
use Carbon\Carbon;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Mail;
use App\Mail\DynamicNotificationEmail;
use Modules\Order\Models\Order;
use Symfony\Component\Process\Process;

class tagihan extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'tagihan';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Command description';

    /**
     * Execute the console command.
     */
    public function handle()
    {
        $today = Carbon::now();
        $notif = DB::table('notifications')->where('id', 4)->first();
        $targetDate = $today->addDays($notif->hari); // Tambah hari dari notif
        // dd($targetDate->toDateString());

        // log::info('Target Date: ' . $targetDate->toDateTimeString());

        $users = User::whereDate('exp_date', $targetDate->toDateString())->get();
        foreach ($users as $user) {
            $order = Order::where('email', $user->email)->first();

            $message = MyFunction::ReplaceArray([
                'nama' => $user->name,
                'bayar' => $order->bayar,
                'paket' => $order->paket,
                'produk' => $order->produk,
                'sewa' => $order->sewa,
                'sapaan' => $user->sapaan,
                'panggilan' => $user->panggilan,
                'alamat' => $user->alamat,
                'phone' => $user->phone,
                'email' => $user->email,
                'exp_date' => $user->exp_date,
            ], $notif->content);

            DB::table('zu1_antrians')->insert([
                'user_id' => 1,
                'device_id' => 1,
                'phone' => $user->phone,
                'message' => $message,
            ]);

            // Send Manual Billing Email (ID 4: Notifikasi Tagihan)
            if ($order) {
                try {
                    Mail::to($user->email)->send(new DynamicNotificationEmail(4, [
                        'nama' => $user->name,
                        'panggilan' => $user->panggilan ?? $user->name,
                        'produk' => $order->produk,
                        'sewa' => $order->sewa,
                        'amount' => number_format($order->bayar, 0, ',', '.'),
                        'billing_url' => route('order.status', $order->id),
                    ]));
                } catch (\Exception $e) {
                    \Illuminate\Support\Facades\Log::error("Failed to send Manual Billing email to {$user->email}: " . $e->getMessage());
                }
            }

            // ProsesPesan::dispatch(1);
            $queueName = 'que-aiwhat-' . 1;

            // Mengecek apakah ada antrian aktif
            $queueCount = DB::table('zu' . 1 . '_antrians')->where('status', 1)->count();

            // Mengecek apakah proses dengan queue ini sudah berjalan
            $processCheck = new Process(['pgrep', '-f', "artisan queue:work --queue=$queueName"]);
            $processCheck->run();
            $isRunning = $processCheck->isSuccessful();

            if ($queueCount > 0 && !$isRunning) {
                // Jika ada antrian dan proses belum berjalan, jalankan queue baru
                $process = Process::fromShellCommandline(
                    "/usr/bin/php artisan queue:work --queue=$queueName --timeout=1000 --sleep=3 > " .
                        storage_path('logs/worker_out.log') . ' 2>&1'
                );

                $process->setWorkingDirectory(base_path());
                $process->start();
            }

            if ($queueCount > 0) {
                ProsesJob::dispatch(1)->onQueue($queueName);
            }
        }
    }
}
