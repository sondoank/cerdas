<?php

namespace App\Console\Commands;

use App\Helpers\WhatsappHelper;
use App\Models\User;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Schema;
use Modules\Device\Models\Device;

class test extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'test';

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
        // cek apakah ada nomor sama
        // $duplicates =   DB::table('zu266_contacts')
        //     ->select('phone', DB::raw('COUNT(*) as total'))
        //     ->groupBy('phone')
        //     ->havingRaw('COUNT(*) > 1')
        //     ->get();
        // $keepIds = DB::table('zu266_contacts')
        //     ->select(DB::raw('MAX(id) as id'))
        //     ->groupBy('phone')
        //     ->pluck('id');

        // Log::info($keepIds);
        // DB::table('zu266_contacts')
        //     ->whereNotIn('id', $keepIds)
        //     ->delete();
        //     // $device_id = $this->option('device');
        //     // if (!$device_id) {
        //     //     $this->error('Device ID is required.');
        //     //     return;
        //     // }
        //     // self::queue($device_id);
        //     $device = Device::where('status', 'OFFLINE')->get();
        //     // ubah server random dari 1 - 5

        //     foreach ($device as $device) {
        //         $server = rand(1, 5);
        //         echo 'Device ' . $device->id . ' updated to server ';
        //         $device->server_id = $server;
        //         $device->save();
        //         echo $server;
        //     }
        //     $this->info('All devices updated to server ' . $server);

        // ubah gender kontak
        // $database = DB::getDatabaseName();

        // // Ambil semua tabel dengan pola "zu%_contacts"
        // $tables = DB::table('information_schema.tables')
        //     ->where('table_schema', $database)
        //     ->where('table_name', 'LIKE', 'zu%_contacts')
        //     ->pluck('table_name');

        // if ($tables->isEmpty()) {
        //     $this->info('Tidak ada tabel yang cocok dengan pola zu*_contacts.');
        //     return;
        // }

        // foreach ($tables as $table) {
        //     $this->info("Memproses tabel: {$table}");

        //     // Cek apakah kolom jenis_kelamin ada
        //     $hasColumn = DB::table('information_schema.columns')
        //         ->where('table_schema', $database)
        //         ->where('table_name', $table)
        //         ->where('column_name', 'jenis_kelamin')
        //         ->exists();

        //     if (! $hasColumn) {
        //         $this->warn("- Kolom jenis_kelamin tidak ditemukan, dilewati.");
        //         continue;
        //     }

        //     // Update L → Laki-laki
        //     DB::table($table)
        //         ->where('jenis_kelamin', 'L')
        //         ->update(['jenis_kelamin' => 'Laki-laki']);

        //     // Update P → Perempuan
        //     DB::table($table)
        //         ->where('jenis_kelamin', 'P')
        //         ->update(['jenis_kelamin' => 'Perempuan']);

        //     $this->info("- Update selesai.");
        // }

        // $this->info('Semua tabel selesai diproses.');
    }

    // public function queue($device_id)
    // {
    //     // $lockKey = 'startque_running_' . $device_id;
    //     // if (cache()->has($lockKey)) {
    //     //     $this->info('Job already running for device ID: ' . $device_id);
    //     //     return;
    //     // }
    //     // cache()->put($lockKey, true, 60); // lock 1 menit

    //     try {
    //         //code...
    //         $this->info('Queueing job...');
    //         // Logic to queue the job can be added here
    //         $this->info('Starting job for device ID: ' . $device_id);
    //         $device = \App\Models\Device::where('id', $device_id)->first();

    //         if (!$device) {
    //             $this->error('Device not found.');
    //             return;
    //         }

    //         $m = Notification::where('device_id', $device->id)
    //             ->where('status', 1)
    //             ->orderBy('created_at', 'asc')
    //             ->first();

    //         if (!$m) {
    //             $this->info('No notifications found for device ID: ' . $device_id);
    //             // release the lock
    //             // cache()->forget($lockKey); // Release the lock
    //             $this->info('Lock released queue empty for device ID: ' . $device_id);
    //             return;
    //         }

    //         $this->info('Processing notification ID: ' . $m->id);
    //         if ($m->file != null) {
    //             $file = url('/') . $m->file;
    //         } else {
    //             $file = null;
    //         }

    //         // kirim pesan
    //         $resp = Whatsapp::send([
    //             'token'     => $m->device_id,
    //             'phone'     => $m->phone,
    //             'message'   => $m->message,
    //             'file_url'  => $file,
    //         ]);

    //         // buat respon dalam bentuk array
    //         $resp = json_decode($resp, true);

    //         // update status
    //         if ($resp['status'] == true) {
    //             DB::table('notifications')->where('id', $m->id)->update([
    //                 'status'        => 2,
    //                 'messageid'     => $resp['data']['messageid'],
    //                 'report'        => $resp['message'],
    //                 'sent_at'       => now(),
    //                 'updated_at'    => now(),
    //             ]);
    //             $this->info('Pesan ke ' . $m->phone . ' berhasil dikirim');
    //         } else if ($resp['status'] == false) {
    //             if ($resp['message'] == 'device offline') {
    //                 DB::table('devices')->where('id', $device_id)->update([
    //                     'status' => 'NOT AUTHENTICATED',
    //                     'updated_at' => now(),
    //                 ]);
    //                 // STOP PROSES KILL
    //                 return;
    //             }
    //             DB::table('notifications')->where('id', $m->id)->update([
    //                 'status'        => 3,
    //                 'report'        => $resp['message'],
    //                 'sent_at'       => now(),
    //                 'updated_at'    => now(),
    //             ]);
    //             $this->info('Pesan ke ' . $m->phone . ' gagal dikirim');
    //         } else {
    //             Log::info('Error: ' . $resp['message']);
    //         }

    //         sleep(1); // Jeda
    //         $this->info('Job completed for device ID: ' . $device_id);
    //         // ulangi proses antrian
    //         $this->queue($device_id); // Recursively call to continue processing the queue

    //     } catch (\Throwable $th) {
    //         //throw $th;
    //         $this->error('An error occurred: ' . $th->getMessage());
    //         Log::error('Error processing job for device ID ' . $device_id . ': ' . $th->getMessage());
    //         // Optionally, you can log the error or take other actions
    //         // You might want to release the lock here if an error occurs
    //         // cache()->forget($lockKey); // Release the lock
    //     }
    //     $this->info('Job finished for device ID: ' . $device_id);
    //     // cache()->forget($lockKey); // Release the lock
    //     // $this->info('Lock released for device ID: ' . $device_id);
    // }


    // public function handle()
    // {
    //     // $table = DB::table('zu242_antrians')->where('status', 1)->get();
    //     // foreach ($table as $row) {
    //     //     $cleanPhone = preg_replace('/\D/', '', $row->phone); // buang semua non-digit
    //     //     echo $cleanPhone . "\n";
    //     //     DB::table('zu242_antrians')
    //     //         ->where('id', $row->id)
    //     //         ->update(['phone' => $cleanPhone]);
    //     // }
    //     dd('oke');
    //     // $tables = DB::select("SHOW TABLES LIKE 'zu%_antrians'");
    //     // // dd($tables);

    //     // foreach ($tables as $tableObj) {
    //     //     // Ambil nama kolom dari objek, bergantung pada nama database
    //     //     $tableName = array_values((array) $tableObj)[0];
    //     //     // dd($tableName);

    //     //     // Cek apakah tabel memiliki kolom `message`
    //     //     $columns = Schema::getColumnListing($tableName);
    //     //     if (!in_array('message', $columns)) {
    //     //         continue;
    //     //     }

    //     //     // Cek apakah ada data dengan message mengandung "Redox"
    //     //     $result = DB::table($tableName)->where('message', 'LIKE', '%REDOX%')->get();

    //     //     if ($result->count() > 0) {
    //     //         echo "Tabel $tableName memiliki data Redox\n";
    //     //     }
    //     // }
    //     dd('dd');
    //     // user_id sama
    //     // $device = DB::table('devices')
    //     //     ->select('user_id', DB::raw('COUNT(*) as total'))
    //     //     ->groupBy('user_id')
    //     //     ->having('total', '>', 1)
    //     //     ->get();
    //     // dd($device);

    //     // $order = DB::table('orders')->select('email', 'sewa')->get();
    //     // foreach ($order as $ord) {
    //     //     $user = User::where('email', $ord->email)
    //     //         ->update(['langganan' => $ord->sewa]);
    //     //     echo $ord->email;
    //     // }

    //     // $tables = DB::select("SHOW TABLES LIKE '%response%'");
    //     // foreach ($tables as $table) {
    //     //     $tableName = collect((array) $table)->first(); // Mengambil nama tabel dari hasil query
    //     //     // truncate table
    //     //     DB::table($tableName)->truncate();
    //     //     echo $tableName . ' truncated' . PHP_EOL;
    //     // }

    //     // $tables = DB::select("SHOW TABLES LIKE 'zu_%_contacts'");
    //     // foreach ($tables as $table) {

    //     //     $tableName = reset($table);

    //     //     // DB::table($tableName)
    //     //     //     ->where('category', 'LIKE', 'response%')  // Mencari yang mengandung 'response '
    //     //     //     ->update(['category' => 'response']);  // Mengganti 'response ' menjadi 'response']);

    //     //     Schema::table($tableName, function ($table) {
    //     //         $table->string('parameter_1')->nullable();
    //     //         $table->string('parameter_2')->nullable();
    //     //         $table->string('parameter_3')->nullable();
    //     //         $table->string('parameter_4')->nullable();
    //     //         $table->string('parameter_5')->nullable();
    //     //     });


    //     //     echo $tableName . ' updated' . PHP_EOL;
    //     // }
    // }

    // public function handle()
    // {
    //     $item       = DB::table('zu1_antrians')->where('id', 606)->first();
    //     $response   = WhatsappHelper::send($item->device_id, $item->phone, $item->message, $item->file);

    //     dd($response->json());
    // }

    // another code
    // public function handle()
    // {
    //     // Log::info('command');
    //     // ProsesPesan::dispatchSync();

    //     //  send-image
    //     // $device = Device::where('id', 8)->first();
    //     // $host = $device->server->host;

    //     // $url = $host . '/send-image';
    //     // // $data = [
    //     // //     'token' => 8,
    //     // //     'phone' => '6285649073770',
    //     // //     // 'data'  => [
    //     // //     // 'image' => 'https://aiwhat.in/build/assets/av-uOYYBhad.jpg',
    //     // //     'text'  => 'Halo DD',
    //     // //     // ]
    //     // // ];

    //     // $response = Http::timeout(10)->post($url, [
    //     //     'token'     => 8,
    //     //     'phone'     => '6285649073770',
    //     //     'image'     => 'https://aiwhat.in/build/assets/av-uOYYBhad.jpg',
    //     //     'text'      => 'Halo DD',
    //     // ]);
    //     $tables = DB::select("SHOW TABLES LIKE 'zu_%_contacts'");
    //     foreach ($tables as $table) {

    //         $tableName = reset($table);

    //         // DB::table($tableName)
    //         //     ->where('category', 'LIKE', 'response%')  // Mencari yang mengandung 'response '
    //         //     ->update(['category' => 'response']);  // Mengganti 'response ' menjadi 'response']);

    //         echo $tableName . ' updated' . PHP_EOL;
    //     }
    // }
}
