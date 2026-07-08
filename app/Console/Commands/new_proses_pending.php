<?php

namespace App\Console\Commands;

use App\Jobs\ProsesJob;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Modules\Device\Models\Device;
use Symfony\Component\Process\Process;
// use DB;

class new_proses_pending extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'new_proses_pending';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Command description';

    /**
     * Execute the console command.
     */
    // public function handle()
    // {
    //     $devices = Device::where('status', 'ONLINE')->get();
    //     // Log::info('Proses Pending');

    //     foreach ($devices as $device) {
    //         $process = Process::fromShellCommandline(
    //             '/usr/bin/php artisan queue:work --queue=did' . $device->id . ' --timeout=300 --sleep=3 > ' .
    //                 storage_path('logs/worker_out.log') . ' 2>&1'
    //         );

    //         $process->setWorkingDirectory(base_path());

    //         $process->start();
    //         $device_id = $device->id;

    //         ProsesJob::dispatch(1)->onQueue('did1');

    //         // ProsesJob::dispatch($device_id)->onQueue('did' . $device_id);
    //     }
    // }

    // public function handle1()
    // {
    //     $devices = Device::where('status', 'ONLINE')->get();

    //     foreach ($devices as $device) {
    //         $queueName = 'did' . $device->id;

    //         // Mengecek apakah queue sudah berjalan
    //         $processCheck = new Process(['pgrep', '-f', "artisan queue:work --queue=$queueName"]);
    //         $processCheck->run();

    //         if ($processCheck->isSuccessful()) {
    //             // Jika proses sudah berjalan, lewati iterasi ini
    //             continue;
    //         }

    //         // Jika belum berjalan, jalankan proses baru
    //         $process = Process::fromShellCommandline(
    //             "/usr/bin/php artisan queue:work --queue=$queueName --timeout=300 --sleep=3 > " .
    //             storage_path('logs/worker_out.log') . ' 2>&1'
    //         );

    //         $process->setWorkingDirectory(base_path());
    //         $process->start();

    //         ProsesJob::dispatch($device->id)->onQueue($queueName);
    //     }
    // }

    public function handle()
    {
        $devices = Device::where(function($q) {
                $q->whereIn('status', ['ONLINE', 'connected'])
                  ->orWhere('provider', 'official');
            })
            ->where('exp_date', '>', now())
            ->get();

        // Log::info($devices);
        foreach ($devices as $device) {
            $queueName = 'que-aiwhat-' . $device->id;
            // Log::info([$device->id, 'device']);
            // Mengecek apakah ada antrian aktif (baik status 1: pending maupun 9: processing)
            $queueCount = 0;
            try {
                $queueCount = DB::table('zu' . $device->user_id . '_antrians')
                    ->where('device_id', $device->id)
                    ->whereIn('status', [1, 9])
                    ->count();
            } catch (\Exception $e) {
                $this->error("Tabel antrian untuk user ID: {$device->user_id} tidak ditemukan. Skip.");
                continue;
            }

            // Log::info([$queueCount, 'dev ' . $device->id, ' antrian ' . 'zu' . $device->user_id . '_antrians']);

            // Mengecek apakah proses dengan queue ini sudah berjalan
            $processCheck = new Process(['pgrep', '-f', "artisan queue:work --queue=$queueName"]);
            $processCheck->run();
            $isRunning = $processCheck->isSuccessful();

            if ($queueCount > 0 && !$isRunning) {
                // Log::info("Starting process for device ID: {$device->id}, Queue: $queueName");
                // Jika ada antrian dan proses belum berjalan, jalankan queue baru
                $this->info("Mulai Proses device ID: {$device->id}, Queue: $queueName");
                $cmd = "nohup /usr/bin/php artisan queue:work --queue=$queueName --timeout=1000 --sleep=3 > " .
                    storage_path('logs/worker_out.log') . " 2>&1 &";
                exec($cmd);
            }

            if ($queueCount > 0) {
                ProsesJob::dispatch($device->id)->onQueue($queueName);
            } elseif ($queueCount == 0 && $isRunning) {
                // Jika tidak ada antrian tetapi proses masih berjalan, hentikan proses
                $killProcess = new Process(['pkill', '-f', "artisan queue:work --queue=$queueName"]);
                $killProcess->run();
                $this->info("Kill device ID: {$device->id}, Queue: $queueName");
            } else {
                $this->info("No action needed for device ID: {$device->id}, Queue: $queueName");
            }
        }
    }
}
