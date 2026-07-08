<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;

class SendPromoEmails extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'send:promo-emails';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Send promo emails to expired personal users';

    /**
     * Execute the console command.
     */
    public function handle()
    {
        $this->info('Starting promo email blast...');

        $users = \App\Models\User::where('produk', 'Personal')
                    ->where('exp_date', '<', now())
                    ->where('role_id', '!=', 1) // Exclude admins
                    ->get();
        
        $count = $users->count();
        $this->info("Found {$count} expired personal users.");

        if ($this->confirm('Do you wish to continue sending emails to all strictly?')) {
            $bar = $this->output->createProgressBar($count);
            $bar->start();

            foreach ($users as $user) {
                try {
                    \Illuminate\Support\Facades\Mail::to($user->email)->send(new \App\Mail\PromoEmail());
                    // $this->info("Sent to {$user->email}");
                } catch (\Exception $e) {
                    $this->error("Failed to send to {$user->email}: " . $e->getMessage());
                }
                $bar->advance();
            }

            $bar->finish();
            $this->newLine();
            $this->info('All emails sent successfully!');
        } else {
            $this->info('Operation cancelled.');
        }
    }
}
