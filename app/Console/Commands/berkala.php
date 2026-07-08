<?php

namespace App\Console\Commands;

use App\Helpers\MyFunction;
use App\Jobs\ProsesJob;
use App\Jobs\ProsesPesan;
use App\Models\Antrian;
use App\Models\Contact;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Modules\Whatsapp\Models\Berkala as ModelsBerkala;
use Symfony\Component\Process\Process;

class berkala extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'berkala';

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
        $berkala = ModelsBerkala::where('status', 0)->where('tanggal', '<=', $today)->where('jam', '<=', date('H:i'))->whereNotNull('hari')->get();
        // dd($berkala);
        // Log::info('berkala', ['berkala' => $berkala]);

        foreach ($berkala as $b) {
            $user_id = $b->user_id;
            $table_k = 'zu' . $user_id . '_contacts';

            if ($b->category == 'all_category') {
                $kontak = DB::table($table_k);
            } else {
                $kontak = DB::table($table_k)->where('category', $b->category);
            }

            $filters = [
                'agama'        => $b->agama,
                'jenis_kelamin' => $b->jenis_kelamin,
                'pekerjaan'    => $b->pekerjaan,
                'provinsi'     => $b->provinsi,
                'kabupaten'    => $b->kabupaten,
                'kecamatan'    => $b->kecamatan,
            ];

            // loop dan apply filter hanya jika ada value
            foreach ($filters as $field => $value) {
                if (!empty($value)) {
                    $kontak->where($field, $value);
                }
            }

            // Log::info([$kontak]);
            $kontak =  $kontak->get();
            // Log::info([$kontak]);
            // dd($kontak);
            $queueName = 'que-aiwhat-' . $b->device_id;
            $queueCount = DB::table('zu' . $user_id . '_antrians')->where('device_id', $b->device_id)->where('status', 1)->count();
            
            // Pindah pengecekan proses ke luar loop kontak
            $processCheck = new Process(['pgrep', '-f', "artisan queue:work --queue=$queueName"]);
            $processCheck->run();
            $isRunning = $processCheck->isSuccessful();

            foreach ($kontak as $k) {
                $table_a = 'zu' . $user_id . '_antrians';
                $message = MyFunction::ReplaceArray([
                    'nama' => $k->name,
                    'sapaan' => $k->sapaan,
                    'panggilan' => $k->panggilan,
                    'alamat' => $k->alamat,
                ], $b->message);
                $message = MyFunction::spintax($message);

                $data = [
                    'user_id' => $b->user_id,
                    'device_id' => $b->device_id,
                    'phone' => $k->phone,
                    'message' => $message,
                    'status' => 1,
                    'file' => $b->file ?? null,
                    'sending_mode' => $b->sending_mode ?? 'cloud',
                ];

                DB::table($table_a)->insert($data);
            }

            // Jalankan worker JIKA ada antrian dan worker belum jalan
            if ($queueCount > 0 && !$isRunning) {
                $cmd = "nohup /usr/bin/php artisan queue:work --queue=$queueName --timeout=1000 --sleep=3 > " .
                    storage_path('logs/worker_out.log') . " 2>&1 &";
                exec($cmd);
            }

            // Selalu dispatch JIKA ada antrian (biar tidak stall jika worker idle)
            if ($queueCount > 0) {
                ProsesJob::dispatch($b->device_id)->onQueue($queueName);
            }

            $b->status = 1;
            $b->save();
        }
    }
}
