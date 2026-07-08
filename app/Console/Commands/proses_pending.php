<?php

namespace App\Console\Commands;

use App\Jobs\ProsesPesan;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\Log;
use Modules\Device\Models\Device;

class proses_pending extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'proses_pending';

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
        $devices = Device::where('status', 'ONLINE')->get();
        // Log::info('Proses Pending');

        foreach ($devices as $device) {
            $user_id = $device->user_id;
            // ProsesPesan::dispatch($user_id);
        }
    }
}
