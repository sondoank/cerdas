<?php

namespace App\Console\Commands;

use App\Helpers\MyFunction;
use App\Jobs\ProsesJob;
use App\Jobs\ProsesPesan;
use App\Models\Antrian;
use App\Models\User;
use Carbon\Carbon;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Modules\Device\Models\Device;
use Symfony\Component\Process\Process;

class terjadwal_ultah extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'ultah';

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
        // Skip jika hari ini adalah 1 Januari
        // if (date('m-d') == '01-01') {
        //     return;
        // }

        $sql = "SELECT * FROM schedules 
            WHERE status = 0 
              AND type = 'Ulang Tahun' 
              AND (DATE_FORMAT(last_run, '%m-%d') <> DATE_FORMAT(NOW(), '%m-%d') OR ISNULL(last_run)) 
              AND NOW() >= CONCAT(DATE_FORMAT(NOW(), '%Y-%m-%d '), jam)";
        $schedules = DB::select($sql);

        foreach ($schedules as $jadwal) {

            DB::table('schedules')->where('id', $jadwal->id)->update(["last_run" => Carbon::now()]);

            // Nonaktifkan jika hanya dikirim sekali
            if ($jadwal->interval == 'Sekali') {
                DB::table('schedules')->where('id', $jadwal->id)->update([
                    'status' => 1
                ]);
            }

            $user = User::find($jadwal->user_id);
            if (!$user) {
                continue;
            }
            // Log::info([$jadwal->file, 'atas']);
            $contactsTable = "zu" . $user->id . "_contacts";
            $contacts = MyFunction::helper_schedule($contactsTable, $jadwal);

            foreach ($contacts as $contact) {
                $phone = $contact->phone;
                $message = str_replace('[nama]', '[name]', $jadwal->message);
                $message = MyFunction::ReplaceArray((array)$contact, $message);
                $message = MyFunction::spintax($message);


                $this->info($phone . ' - ' . $message);

                $device = Device::find($jadwal->device_id);
                if (!$device) {
                    continue;
                }

                // dd($device);

                $queueTable = "zu" . $device->user_id . "_antrians";

                // Cek apakah pesan sudah pernah dikirim hari ini
                // $alreadyQueued = DB::table($queueTable)
                //     ->where('phone', $phone)
                //     ->where('message', $message)
                //     ->where('status', 1)
                //     ->first();

                // dd($alreadyQueued);

                // if ($alreadyQueued == null) {
                Antrian::init($queueTable);

                // dd($queueTable);

                // Hitung jeda pengiriman
                $pause = 0;
                if ($jadwal->delay) {
                    [$min, $max] = explode(',', $jadwal->delay);
                    $pause = rand((int)$min, (int)$max);
                } else {
                    $pause = rand(0, 10);
                }
                // Log::info([$jadwal->file]);
                // Tambahkan ke antrian pengiriman
                $antid = DB::table($queueTable)->insertGetId([
                    'phone' => $phone,
                    'user_id' => $jadwal->user_id,
                    'device_id' => $device->id ?? null,
                    'message' => $message,
                    'file' => $jadwal->file,
                    'type' => 'wa',
                    'status' => 1,
                    'pause' => $pause,
                    'created_at' => Carbon::now(),
                    'sending_mode' => $jadwal->sending_mode ?? 'cloud',
                ]);
                // ProsesPesan::dispatch($user->id);
                $queueName = 'que-aiwhat-' . $device->id;

                // Mengecek apakah ada antrian aktif
                $queueCount = DB::table('zu' . $user->id . '_antrians')->where('status', 1)->count();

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
                    ProsesJob::dispatch($device->id)->onQueue($queueName);
                }

                // dd($antid);

                // Log::info("Ultah Terjadwal - Antrian ID: {$antid} | Phone: {$phone}");
                // }
            }
        }
    }
}
