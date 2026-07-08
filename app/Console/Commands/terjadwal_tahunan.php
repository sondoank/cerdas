<?php

namespace App\Console\Commands;

use App\Helpers\MyFunction;
use App\Jobs\ProsesJob;
use App\Jobs\ProsesPesan;
use App\Models\User;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Modules\Device\Models\Device;
use App\Models\Schedule;
use Symfony\Component\Process\Process;

class terjadwal_tahunan extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'tahunan';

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
        $months = [
            '01' => 'Januari',
            '02' => 'Februari',
            '03' => 'Maret',
            '04' => 'April',
            '05' => 'Mei',
            '06' => 'Juni',
            '07' => 'Juli',
            '08' => 'Agustus',
            '09' => 'September',
            '10' => 'Oktober',
            '11' => 'November',
            '12' => 'Desember',
        ];
        $today = date('m-d');
        list($month, $day) = explode('-', $today);

        $monthInIndonesian = $months[$month];
        $date = date('d');
        // dd($monthInIndonesian, $date);

        $jam = date('H:i');

        $berulang = Schedule::where('interval', 'Berulang')->exists();
        if ($berulang) {

            $data1 = DB::table('schedules')
                ->where('status', 0)
                ->where('interval', 'Berulang')
                ->whereIn('type', ['Tahunan', 'Hari Besar'])
                ->where('run_at', $monthInIndonesian . '-' . $day)
                ->where(function ($q) {
                    $q->whereRaw("DATE_FORMAT(last_run, '%m-%d') <> DATE_FORMAT(NOW(), '%m-%d')")
                        ->orWhereNull('last_run');
                })
                ->whereRaw("NOW() >= CONCAT(DATE_FORMAT(NOW(),'%Y-%m-%d '), jam)")
                ->get();
            // dd($data1);
            foreach ($data1 as $sch) {
                $user = User::find($sch->user_id);
                if ($user) {
                    $tb = "zu" . $user->id . "_contacts";
                    $tableAntrian = "zu" . $user->id . "_antrians";

                    if ($sch->target == 'all_categori') {
                        $contacts = DB::table($tb);
                    } else {
                        $contacts = DB::table($tb)->where('category', $sch->target);
                    }

                    $filters = [
                        'agama'        => $sch->agama,
                        'jenis_kelamin' => $sch->jenis_kelamin,
                        'pekerjaan'    => $sch->pekerjaan,
                        'provinsi'     => $sch->provinsi,
                        'kabupaten'    => $sch->kabupaten,
                        'kecamatan'    => $sch->kecamatan,
                    ];

                    // loop dan apply filter hanya jika ada value
                    foreach ($filters as $field => $value) {
                        if (!empty($value)) {
                            $contacts->where($field, $value);
                        }
                    }

                    $contacts = $contacts->get();


                    // $contacts = DB::table($tb)->where('category', $sch->target)->get();
                    // dd($contacts);
                    $device = Device::where('user_id', $user->id)->first();
                    if ($device) {
                        foreach ($contacts as $kontak) {
                            $message = str_replace('[nama]', '[name]', $sch->message);
                            $message = MyFunction::ReplaceArray($kontak, $message);
                            $message = MyFunction::spintax($message);
                            // $message = str_replace('[salam]', MyFunction::salam('salam'), $message);
                            // Log::info($message);
                            list($min, $max) = explode(',', $sch->delay);
                            $randomDelay = rand((int)$min, (int)$max);
                            $data = [
                                'user_id' => $user->id,
                                'device_id' => $sch->device_id,
                                'message' => $message,
                                'phone' => $kontak->phone,
                                'file' => $sch->file ?? null,
                                'status' => 1,
                                'pause' => $randomDelay,
                                'processed_at' => now(),
                                'created_at' => now(),
                                'updated_at' => now(),
                                'sending_mode' => $sch->sending_mode ?? 'cloud',
                            ];
                            DB::table($tableAntrian)->insert($data);
                            // ProsesPesan::dispatch($user->id);
                            $queueName = 'que-aiwhat-' . $sch->device_id;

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
                                ProsesJob::dispatch($sch->device_id)->onQueue($queueName);
                            }
                        }
                    }
                }
                DB::table('schedules')->where('id', $sch->id)->update(['last_run' => now()]);
            }
        }

        // Jalankan Sekali
        $sekali = Schedule::where('interval', 'Sekali')->where('status', 0)->exists();
        if ($sekali) {
            $data2 =  Schedule::where('status', 0)
                ->whereIn('type', ['Tahunan', 'Hari Besar'])
                ->where('run_at', $monthInIndonesian . '-' . $day)->where('jam', '<=', $jam)
                ->where('interval', 'Sekali')
                ->get();

            foreach ($data2 as $schedule) {

                $user = User::find($schedule->user_id);
                if ($user) {
                    $tb = "zu" . $user->id . "_contacts";
                    $tableAntrian = "zu" . $user->id . "_antrians";

                    if ($schedule->target == 'all_categori') {
                        $contacts = DB::table($tb);
                    } else {
                        $contacts = DB::table($tb)->where('category', $schedule->target);
                    }

                    $filters = [
                        'agama'        => $schedule->agama,
                        'jenis_kelamin' => $schedule->jenis_kelamin,
                        'pekerjaan'    => $schedule->pekerjaan,
                        'provinsi'     => $schedule->provinsi,
                        'kabupaten'    => $schedule->kabupaten,
                        'kecamatan'    => $schedule->kecamatan,
                    ];

                    // loop dan apply filter hanya jika ada value
                    foreach ($filters as $field => $value) {
                        if (!empty($value)) {
                            $contacts->where($field, $value);
                        }
                    }

                    $contacts = $contacts->get();


                    $device = Device::where('user_id', $user->id)->first();


                    if ($device) {
                        foreach ($contacts as $kontak) {
                            $message = str_replace('[nama]', '[name]', $schedule->message);
                            $message = MyFunction::ReplaceArray($kontak, $message);
                            $message = MyFunction::spintax($message);
                            // $message = str_replace('[salam]', MyFunction::salam('salam'), $message);
                            // dd($message);
                            list($min, $max) = explode(',', $schedule->delay);
                            $randomDelay = rand((int)$min, (int)$max);
                            $data = [
                                'user_id' => $user->id,
                                'device_id' => $schedule->device_id,
                                'message' => $message,
                                'phone' => $kontak->phone,
                                'file' => $schedule->file ?? null,
                                'status' => 1,
                                'pause' => $randomDelay,
                                'processed_at' => now(),
                                'created_at' => now(),
                                'updated_at' => now(),
                                'sending_mode' => $schedule->sending_mode ?? 'cloud',
                            ];
                            DB::table($tableAntrian)->insert($data);
                            // ProsesPesan::dispatch($user->id);
                            $queueName = 'que-aiwhat-' . $schedule->device_id;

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
                                ProsesJob::dispatch($schedule->device_id)->onQueue($queueName);
                            }
                        }
                    }
                }
                $schedule->update(['status' => 1]);
            }
        }
        // Log::info('Berhasil schedule tahunan');
    }
}
