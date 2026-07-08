<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use App\Jobs\EnrichPlacesJob;

class EnrichPendingPlaces extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'scraper:enrich-pending';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Enrich pending temporary places from Google Maps';

    /**
     * Execute the console command.
     */
    public function handle()
    {
        $this->info('Starting enrichment for pending places...');
        $job = new EnrichPlacesJob();
        $job->handle();
        $this->info('Enrichment completed successfully.');
    }
}
