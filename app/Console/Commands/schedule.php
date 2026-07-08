<?php

namespace App\Console\Commands;

use App\Jobs\ScheduleProccess;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\Log;

class schedule extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'terjadwal';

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
        // Log::info('ScheduleProccess');
        ScheduleProccess::dispatch();
        // Log::info('ScheduleProccess dispatched');
    }
}
