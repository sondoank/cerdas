<?php

namespace App\Console\Commands;

use App\Jobs\ProsesPesan;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;
use Modules\Device\Models\Device;

class antrian_service extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 't';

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
        // masukkan user_id
        // ProsesPesan::dispatchSync(1);
    }
}
