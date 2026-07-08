<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use App\Models\User;
use Modules\Order\Models\Order; // Assuming Orders are here
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Mail;
use App\Mail\ReEngagementEmail;
use Carbon\Carbon;

class BlastInactiveUsers extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'app:blast-inactive-users 
                            {--narrative=A : The narrative option (A, B, or C)} 
                            {--channel=wa : Channel to blast (wa, email, both)}
                            {--test-email= : Email address to send a test message to}';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Blast re-engagement messages to inactive users';

    /**
     * Execute the console command.
     */
    public function handle()
    {
        $narrative = $this->option('narrative');
        $channel = $this->option('channel');
        $testEmail = $this->option('test-email');

        $this->info("Starting Re-engagement Blast...");
        $this->info("Narrative: $narrative");
        $this->info("Channel: $channel");
        
        if ($testEmail) {
            $this->info("TEST MODE: Sending to $testEmail only.");
            $this->sendToUser((object)[
                'name' => 'Tester',
                'sapaan' => 'Kak',
                'panggilan' => 'Tester',
                'email' => $testEmail,
                'phone' => '081234567890', // Dummy phone
                'produk' => 'Pro'
            ], $narrative, $channel);
            return;
        }

        // Logic to find inactive users (Reusing logic concept)
        // Adjust this query based on exact definition of "Inactive" 
        // For now, let's fetch users who expired > 7 days ago OR never subscribed
        
        $today = Carbon::now();
        
        // Example query - refine as needed
        // Example query - refine as needed
        $users = User::where(function($query) use ($today, $narrative) {
             if ($narrative === 'D') {
                 // Target recently expired (last 7 days)
                 $query->where('exp_date', '>=', $today->copy()->subDays(7))
                       ->where('exp_date', '<', $today);
             } elseif ($narrative === 'E') {
                 // Target ACTIVE users (exp_date > now)
                 $query->where('exp_date', '>', $today);
             } else {
                 // Target old expired (> 7 days) or never subscribed
                 $query->where('exp_date', '<', $today->copy()->subDays(7))
                       ->orWhereNull('exp_date');
             }
        })
        ->where('email', '!=', 'sambaldusofficial@gmail.com')
        ->get();

        $count = 0;
        $bar = $this->output->createProgressBar(count($users));
        $bar->start();

        foreach ($users as $user) {
            // Check if user has active subscription to avoid spamming valid users
            // (Double check expiry)
            // Skip only if we are targeting INACTIVE users (narrative != E) and they are actually active
            if ($narrative !== 'E' && $user->exp_date && Carbon::parse($user->exp_date)->isFuture()) {
                $bar->advance();
                continue;
            }

            $this->sendToUser($user, $narrative, $channel);
            $count++;
            $bar->advance();
        }

        $bar->finish();
        $this->newLine();
        $this->info("Blast processing complete. $count users processed.");
    }

    private function sendToUser($user, $narrative, $channel) {
        $name = $user->panggilan ?? $user->name;
        $sapaan = $user->sapaan ?? 'Kak';
        
        if ($channel === 'wa' || $channel === 'both') {
            $message = $this->getWhatsAppMessage($narrative, $sapaan, $name);
            // Add to Queue
             DB::table('zu1_antrians')->insert([
                'user_id' => 1,
                'device_id' => 1,
                'phone' => $user->phone,
                'message' => $message,
                'status' => 0 // Draft
            ]);
        }

        if ($channel === 'email' || $channel === 'both') {
            $subject = $this->getEmailSubject($narrative, $name);
            $content = $this->getEmailContent($narrative, $sapaan, $name);
            
            try {
                Mail::to($user->email)->send(new ReEngagementEmail($subject, $content));
            } catch (\Exception $e) {
                $this->error("Failed to send email to {$user->email}: " . $e->getMessage());
            }
        }
    }

    private function getWhatsAppMessage($narrative, $sapaan, $name) {
        $link = url('/dashboard');
        
        switch ($narrative) {
            case 'B':
                 return "$sapaan $name! 🎁\n\nSambil nunggu bedug, kami mau kasih kejutan diskon spesial Ramadhan buat $sapaan yang mau balikan sama AiWhat.\n\nGunakan kode: *THR-AIWHAT* untuk diskon spesial.\n\nJangan sampai hangus ya, promonya cuma sampai Lebaran lho! Ambil THR-nya di sini:\n👉 $link\n\nSemangat puasanya, $sapaan!";
            case 'C':
                 return "$sapaan $name, sebentar lagi Lebaran nih! 🕌\n\nUdah siapin ucapan Idul Fitri buat ribuan customer $sapaan? Jangan diketik satu-satu ya, nanti jempolnya kriting! 😅\n\nPakai fitur *Blast WhatsApp* di AiWhat aja. Kirim ucapan personal ke semua kontak cuma sekali klik.\n\nSiapkan dari sekarang yuk:\n👉 $link";
            case 'E':
                  return "Assalamu'alaikum $sapaan $name! 🙏\n\nMarhaban Ya Ramadhan. Selamat menunaikan ibadah puasa 1447 H.\n\nTerima kasih sudah setia bersama AiWhat. Semoga tools kami bisa terus membantu $sapaan produktif, jadi ibadahnya bisa lebih tenang dan khusyuk.\n\nTips: Jangan lupa set *Auto-Reply* pas tarawih ya!\n\nSalam hangat,\nTim AiWhat";
            case 'D':
                return "Yah, paketnya baru aja habis nih, $sapaan $name... 🥺\n\nSayang banget lho kalau momentum produktivitas Ramadhan-nya jadi terganggu.\n\nYuk perpanjang sekarang biar asisten AI-nya bisa langsung kerja lagi bantuin $sapaan ibadah lebih tenang.\n\nKlik buat lanjutin:\n👉 $link\n\nSemangat puasanya ya, $sapaan!";
            case 'A':
            default:
                return "Marhaban ya Ramadhan, $sapaan $name! 🌙\n\nBulan puasa pengennya fokus ibadah, tapi kerjaan numpuk? Tenang, serahkan rutinitas membosankan ke AiWhat! 🤖✨\n\nBiar $sapaan $name bisa work smart dan punya lebih banyak waktu berkualitas bareng keluarga di bulan suci ini. Yuk, aktifkan lagi asisten AI-nya sekarang.\n\nKlik di sini untuk mulai lagi:\n👉 $link\n\nSelamat menunaikan ibadah puasa ya, $sapaan! 🙏";
        }
    }

    private function getEmailSubject($narrative, $name) {
         switch ($narrative) {
            case 'B': return "🎁 THR Spesial buat Kak $name (Jangan Dibuka Sebelum Buka Puasa!)";
            case 'C': return "Jangan Biarkan Jempol Kriting Pas Lebaran! 😱";
            case 'E': return "Marhaban Ya Ramadhan, Kak $name! Mohon Maaf Lahir Batin 🙏";
            case 'D': return "Jangan Biarkan Produktivitas Terhenti di Bulan Suci! 🌙";
            case 'A': default: return "Ramadhan Produktif: Kerja Cepat, Ibadah Lebih Nikmat 🌙";
        }
    }

    private function getEmailContent($narrative, $sapaan, $name) {
        $imgUrl = url('assets/img/ramadan_header.png');
        $header = "<img src='$imgUrl' style='width:100%; max-width:600px; border-radius:8px; margin-bottom:20px;' alt='Ramadhan Header'>";
        $ctaLink = url('/dashboard');
        $ctaStyle = "display:inline-block; padding:12px 24px; background-color:#25D366; color:white; text-decoration:none; border-radius:5px; font-weight:bold; margin-top:20px;";

        $body = "";
        switch ($narrative) {
            case 'B':
                $body = "
                    <h3>Tok tok! Ada THR spesial buat $sapaan $name nih! 🎁</h3>
                    <p>Sambil nunggu bedug, kami mau kasih kejutan diskon spesial Ramadhan buat $sapaan yang mau balikan sama AiWhat.</p>
                    <div style='background:#f8f9fa; padding:15px; border-left:4px solid #25D366; margin:20px 0;'>
                        Gunakan kode: <strong>THR-AIWHAT</strong> untuk diskon spesial.
                    </div>
                    <p>Jangan sampai hangus ya, promonya cuma sampai Lebaran lho!</p>
                    <a href='$ctaLink' style='$ctaStyle'>Ambil THR Sekarang</a>
                ";
                break;
            case 'C':
                $body = "
                    <h3>$sapaan $name, sebentar lagi Lebaran nih! 🕌</h3>
                    <p>Udah siapin ucapan Idul Fitri buat ribuan customer $sapaan? Jangan diketik satu-satu ya, nanti jempolnya kriting pas makan opor! 😅</p>
                    <p>Pakai fitur <strong>Blast WhatsApp</strong> di AiWhat aja. Kirim ucapan personal (sebut nama) ke semua kontak cuma sekali klik.</p>
                    <p>Siapkan dari sekarang yuk, mumpung belum hectic:</p>
                    <a href='$ctaLink' style='$ctaStyle'>Siapkan Broadcast Lebaran</a>
                ";
                break;
            case 'D':
                $body = "
                    <h3>Yah, paketnya baru aja habis nih, $sapaan $name... 🥺</h3>
                    <p>Sayang banget lho kalau momentum produktivitas Ramadhan-nya jadi terganggu.</p>
                    <p>Yuk perpanjang sekarang biar asisten AI-nya bisa langsung kerja lagi bantuin $sapaan ibadah lebih tenang.</p>
                    <a href='$ctaLink' style='$ctaStyle'>Perpanjang & Lanjut Kerja Cerdas</a>
                    <p style='margin-top:30px; font-style:italic;'>Semangat puasanya ya, $sapaan!</p>
                ";
                break;
            case 'E':
                $imgUrl = url('assets/img/marhaban_header_v2.png');
                $header = "<img src='$imgUrl' style='width:100%; max-width:600px; border-radius:8px; margin-bottom:20px;' alt='Marhaban Ya Ramadhan'>";
                $body = "
                    <h3>Selamat Menunaikan Ibadah Puasa 1447 H, $sapaan $name 🕌</h3>
                    <p>Terima kasih sudah setia mempercayakan produktivitas $sapaan $name pada AiWhat.</p>
                    <p>Semoga di bulan suci ini, AiWhat bisa terus membantu meringankan pekerjaan $sapaan $name, sehingga ibadah bisa lebih khusyuk dan waktu bersama keluarga lebih berkualitas.</p>
                    <div style='background:#f0fcf4; padding:15px; border-radius:8px; margin:20px 0;'>
                        <strong>💡 Tips Ramadhan:</strong><br>
                        Jangan lupa manfaatkan fitur <em>Schedule Post</em> atau <em>Auto-Reply</em> agar bisnis tetap jalan otomatis saat $sapaan $name sedang tarawih atau berbuka.
                    </div>
                    <p>Jika butuh bantuan teknis selama Ramadhan, tim support kami siap membantu.</p>
                    <p style='margin-top:30px; font-weight:bold;'>Salam hangat dari seluruh tim AiWhat.</p>
                ";
                // Override header for this specific case to use the new image
                return $header . $body;
            case 'A':
            default:
                $body = "
                    <h3>Marhaban ya Ramadhan, $sapaan $name! 🌙</h3>
                    <p>Bulan puasa pengennya fokus ibadah, tapi kerjaan numpuk? Tenang, serahkan rutinitas membosankan ke AiWhat! 🤖✨</p>
                    <p>Biar $sapaan $name bisa <em>work smart</em> dan punya lebih banyak waktu berkualitas bareng keluarga di bulan suci ini. Yuk, aktifkan lagi asisten AI-nya sekarang.</p>
                    <a href='$ctaLink' style='$ctaStyle'>Aktifkan Asisten AI Saya</a>
                    <p style='margin-top:30px; font-style:italic;'>Selamat menunaikan ibadah puasa ya, $sapaan! 🙏</p>
                ";
                break;
        }

        return $header . $body;
    }
}
