<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use Illuminate\Support\Facades\DB;
use Carbon\Carbon;

class delete_respon extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'delete_respon';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Delete response data older than 10 days from all _response tables';

    /**
     * Execute the console command.
     */
    public function handle()
    {
        $now = Carbon::now();
        $cutoff = $now->copy()->subDays(3);

        $tables = DB::select("SHOW TABLES LIKE '%_response%'");

        foreach ($tables as $table) {
            // Get the table name from the object property
            $tableName = array_values((array) $table)[0];

            // Delete rows where created_at is older than 10 days
            $deleted = DB::table($tableName)
                ->where('created_at', '<', $cutoff)
                ->delete();

            $this->info("Deleted {$deleted} rows from {$tableName}");
        }

        $this->info('Old response data cleanup completed.');
    }
}
