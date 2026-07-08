<?php

namespace App\Console\Commands;

use App\Helpers\NewWa;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\Log;
use Modules\Device\Models\Device;

class cek_status extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'cek_status';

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
        $devices = Device::where('exp_date', '>', now())
            ->get();
            
        foreach ($devices as $device) {
            $token = $device->id;

            // Device Official Meta API selalu Online (koneksi via REST API, tidak perlu QR/WebSocket)
            if ($device->provider === 'official') {
                $device->status = 'ONLINE';
                $device->save();
                Log::info("device " . $token . " is Official Meta API - force ONLINE");
                continue;
            }

            $maxRetries = 3;
            $authenticated = false;

            for ($i = 0; $i < $maxRetries; $i++) {
                $res = NewWa::start(['token' => $token]);
                $resData = json_decode($res, true);

                if (isset($resData['message']) && $resData['message'] === 'AUTHENTICATED') {
                    $authenticated = true;
                    break;
                }
                
                // Wait 2 seconds before retry to give server time to stabilize
                if ($i < $maxRetries - 1) {
                    sleep(2);
                }
            }

            if (!$authenticated) {
                if ($token == 271) {
                    Log::info("device " . $token . " is permanently OFFLINE after retries");
                }
                $device->status = 'OFFLINE';
                $device->pic_url = null;
                $device->save();
            } else {
                if ($token == 271) {
                    Log::info("device " . $token . " is ONLINE");
                }
                $device->status = 'ONLINE';
                $device->save();
            }
        }
    }
}
