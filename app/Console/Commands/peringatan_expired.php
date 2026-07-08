<?php

namespace App\Console\Commands;

use App\Helpers\MyFunction;
use App\Jobs\ProsesJob;
use App\Jobs\ProsesPesan;
use App\Models\User;
use Carbon\Carbon;
use Illuminate\Console\Command;
use App\Mail\DynamicNotificationEmail;
use Symfony\Component\Process\Process;
use Illuminate\Support\Facades\DB;
use Modules\Order\Models\Order;
use Modules\Order\Models\Paket;

class peringatan_expired extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'before_expired';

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
        $notif = DB::table('notifications')->where('id', 5)->first();
        $targetDate = $today->addDays($notif->hari); // Tambah hari dari notif

        // log::info('Target Date: ' . $targetDate->toDateTimeString());

        $expireds = User::whereDate('exp_date', $targetDate->toDateString())
            ->whereRaw("HOUR(exp_date) = ?", [$targetDate->hour])
            ->get();



        foreach ($expireds as $user) {

            $message = MyFunction::ReplaceArray([
                'nama' => $user->name,
                'sapaan' => $user->sapaan,
                'panggilan' => $user->panggilan,
                'alamat' => $user->alamat,
                'phone' => $user->phone,
                'email' => $user->email
            ], $notif->content);

            DB::table('zu1_antrians')->insert([
                'user_id' => 1,
                'device_id' => 1,
                'phone' => $user->phone,
                'message' => $message,
            ]);

            // Pre-generate Renewal Order for Public Checkout
            $paket = Paket::where('name', $user->produk)->first();
            $renewalOrder = null;
            
            if ($paket) {
                $renewalOrder = Order::where('email', $user->email)
                    ->where('produk', $user->produk)
                    ->where('status', 0)
                    ->where('status_bayar', 0)
                    ->first();

                if (!$renewalOrder) {
                    $renewalOrder = Order::create([
                        'sapaan'        => $user->sapaan ?? 'Bapak/Ibu',
                        'panggilan'     => $user->panggilan ?? $user->name,
                        'name'          => $user->name,
                        'email'         => $user->email,
                        'phone'         => $user->phone,
                        'jenis_kelamin' => $user->jenis_kelamin ?? 'L',
                        'alamat'        => $user->alamat ?? '',
                        'status'        => 0,
                        'approve'       => null,
                        'sewa'          => $user->langganan ?? 1,
                        'paket'         => 'Pro',
                        'produk'        => $user->produk,
                        'bayar'         => $paket->perbulan * ($user->langganan ?? 1),
                        'status_bayar'  => 0,
                        'new'           => 0,
                        'created_at'    => now(),
                    ]);
                }
            }

            // Send Expiration Warning Email (ID 5: Notifikasi Peringatan Expired)
            try {
                $renewalUrl = $renewalOrder ? route('order.status', $renewalOrder->id) : url('/dashboard');
                Mail::to($user->email)->send(new DynamicNotificationEmail(5, [
                    'nama' => $user->name,
                    'panggilan' => $user->panggilan ?? $user->name,
                    'renewal_url' => $renewalUrl,
                ]));
            } catch (\Exception $e) {
                \Illuminate\Support\Facades\Log::error("Failed to send Expiration Warning email to {$user->email}: " . $e->getMessage());
            }

            // ProsesPesan::dispatch(1);
            $queueName = 'did' . 1;

            // Mengecek apakah ada antrian aktif
            $queueCount = DB::table('zu' . 1 . '_antrians')->where('status', 1)->count();

            // Mengecek apakah proses dengan queue ini sudah berjalan
            $processCheck = new Process(['pgrep', '-f', "artisan queue:work --queue=$queueName"]);
            $processCheck->run();
            $isRunning = $processCheck->isSuccessful();

            if ($queueCount > 0 && !$isRunning) {
                // Jika ada antrian dan proses belum berjalan, jalankan queue baru
                $process = Process::fromShellCommandline(
                    "/usr/bin/php artisan queue:work --queue=$queueName --timeout=300 --sleep=3 > " .
                        storage_path('logs/worker_out.log') . ' 2>&1'
                );

                $process->setWorkingDirectory(base_path());
                $process->start();

                ProsesJob::dispatch(1)->onQueue($queueName);
            }
        }
    }
}
