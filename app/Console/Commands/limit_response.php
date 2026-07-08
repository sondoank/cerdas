<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;

class limit_response extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'limit';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Cek Limitasi Respons Client Dari Pengguna';

    /**
     * Execute the console command.
     */
    public function handle()
    {
        dd('limit');
    }
}
