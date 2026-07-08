<?php

namespace App\Console\Commands;

use App\Jobs\ProsesJob;
use App\Jobs\ProsesPesan;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Modules\Whatsapp\Models\Berkala as ModelsBerkala;
use Symfony\Component\Process\Process;

class berkala_lp extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'berkala-l';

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
        $today = date('Y-m-d');
        $berkala = ModelsBerkala::where('status', 0)->where('tanggal', '<=', $today)->where('jam', '<=', date('H:i'))->get();
        // Log::info('berka', ['berkala' => $berkala]);
        foreach ($berkala as $b) {
            $user_id = $b->user_id;
            $table_k = 'zu' . $user_id . '_contacts';
            $kontak = DB::table($table_k)->where('phone', $b->category)->first();
            if (!$kontak) {
                $b->status = 2; // Error or Skip
                $b->save();
                continue;
            }
            $table_a = 'zu' . $user_id . '_antrians';
            $data = [
                'user_id' => $b->user_id,
                'device_id' => $b->device_id,
                'phone' => $kontak->phone,
                'message' => $b->message,
                'status' => 1,
                'file' => $b->file ?? null,
                    'sending_mode' => $b->sending_mode ?? 'cloud',
            ];
            // Log::info('data', ['data' => $data]);
            DB::table($table_a)->insert($data);
            // ProsesPesan::dispatch($user_id);
            $queueName = 'did' . $b->device_id;

            // Mengecek apakah ada antrian aktif
            $queueCount = DB::table('zu' . $b->user_id . '_antrians')->where('status', 1)->count();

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

                ProsesJob::dispatch($b->device_id)->onQueue($queueName);
            }
            $b->status = 1;
            $b->save();
        }
    }
}
