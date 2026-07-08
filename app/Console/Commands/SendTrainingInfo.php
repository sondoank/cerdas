<?php

namespace App\Console\Commands;

use App\Models\User;
use App\Mail\ReEngagementEmail;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\Mail;

class SendTrainingInfo extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'send:training-info {--dry-run : Only show the number of recipients and a sample narrative}';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Send personalized BINCANG AIWHAT training email to all users';

    /**
     * Execute the console command.
     */
    public function handle()
    {
        $users = User::all();
        $count = $users->count();

        if ($this->option('dry-run')) {
            $this->info("Dry Run Mode: Found {$count} users to send to.");
            $sampleUser = $users->first();
            $this->info("Sample Personalization for '{$sampleUser->name}':");
            $this->line("Subject: [PERSONALIZED] BINCANG AIWHAT - Undangan Training");
            $this->line("Greeting: Yth. {$sampleUser->name},");
            return;
        }

        $this->info("Found {$count} users. Starting bulk email delivery...");

        if (!$this->confirm("Are you sure you want to send emails to all {$count} users?")) {
            $this->warn("Operation cancelled.");
            return;
        }

        $bar = $this->output->createProgressBar($count);
        $bar->start();

        foreach ($users as $user) {
            $name = $user->name ?: 'Member';
            
            $htmlContent = '
            <div style="color: #333; font-family: Segoe UI, Tahoma, sans-serif;">
                <p>Yth. <strong>' . $name . '</strong>,</p>
                <p>Kami sangat menghargai kepercayaan Anda menggunakan <strong>aiwhat.in</strong> sebagai mitra digitalisasi bisnis Anda.</p>
                <p>Sebagai bentuk komitmen pendampingan kami, kami mengundang Anda untuk hadir dalam sesi bincang hangat dan teknis khusus member:</p>
                
                <div style="margin: 20px 0; padding: 20px; background-color: #f9fffb; border-left: 4px solid #43e97b; border-radius: 4px;">
                    <h3 style="margin-top:0; color:#2d6a4f; font-size: 18px;">BINCANG AIWHAT: Strategi Optimalisasi</h3>
                    <ul style="margin-bottom:0; padding-left:20px; line-height: 1.8;">
                        <li><strong>Workflow Automation:</strong> Membangun automasi cerdas.</li>
                        <li><strong>Safety Best Practices:</strong> Teknik mitigasi risiko blokir.</li>
                        <li><strong>Live Q&A:</strong> Sesi tanya jawab teknis secara langsung.</li>
                    </ul>
                </div>

                <table style="width: 100%; border-collapse: collapse; margin: 20px 0; background-color: #eefaf3; border-radius: 8px;">
                    <tr><td style="padding: 12px 15px; border-bottom: 1px solid #d4edda; font-weight: bold; color: #2d6a4f; width: 35%;">Waktu</td><td style="padding: 12px 15px; border-bottom: 1px solid #d4edda;">: 23 Feb 2026 | 17:00 WIB</td></tr>
                    <tr><td style="padding: 12px 15px; border-bottom: 1px solid #d4edda; font-weight: bold; color: #2d6a4f; width: 35%;">ID Rapat</td><td style="padding: 12px 15px; border-bottom: 1px solid #d4edda;">: <span style="background: #fff; padding: 2px 6px; border-radius: 4px; font-weight: bold;">885 9020 7794</span></td></tr>
                    <tr><td style="padding: 12px 15px; border-bottom: 1px solid #d4edda; font-weight: bold; color: #2d6a4f; width: 35%;">Sandi</td><td style="padding: 12px 15px; border-bottom: 1px solid #d4edda;">: <span style="background: #fff; padding: 2px 6px; border-radius: 4px; font-weight: bold;">Sukses@26</span></td></tr>
                </table>

                <center style="margin-top: 25px;">
                    <a href="https://us05web.zoom.us/j/88590207794?pwd=fz89ixWa5bYKaz6KOTbiv1ZRTsrHqd.1" 
                       style="display: inline-block; padding: 15px 35px; background-color: #43e97b; color: #ffffff !important; text-decoration: none; border-radius: 10px; font-weight: bold; font-size: 18px; text-align: center; box-shadow: 0 4px 12px rgba(67, 233, 123, 0.4);">
                        Klik Bergabung ke Zoom
                    </a>
                    <p style="margin-top: 15px;">
                        <a href="https://us05web.zoom.us/meetings/88590207794/invitations?signature=QeQr2fQQJ54L1vpB2a9oGeK_EfU129G1QiCI3cuDDG4" style="color: #43e97b; text-decoration: none; font-size: 13px;">Lihat Instruksi Lengkap</a>
                    </p>
                </center>
            </div>';

            try {
                Mail::to($user->email)->send(new ReEngagementEmail('Undangan Eksklusif: BINCANG AIWHAT untuk Member', $htmlContent));
            } catch (\Exception $e) {
                $this->error("\nFailed to send to {$user->email}: " . $e->getMessage());
            }

            $bar->advance();
            
            // Small delay to prevent hitting rate limits too fast (100ms)
            usleep(100000);
        }

        $bar->finish();
        $this->newLine();
        $this->info("Success: Emails sent to all users!");
    }
}
