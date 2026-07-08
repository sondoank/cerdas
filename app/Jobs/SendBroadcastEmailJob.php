<?php

namespace App\Jobs;

use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Queue\Queueable;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Mail;
use Exception;

class SendBroadcastEmailJob implements ShouldQueue
{
    use Queueable;

    protected $user;
    protected $subject;
    protected $htmlContent;

    /**
     * Create a new job instance.
     *
     * @param object|array $user
     * @param string $subject
     * @param string $htmlContent
     */
    public function __construct($user, string $subject, string $htmlContent)
    {
        $this->user = (object) $user;
        $this->subject = $subject;
        $this->htmlContent = $htmlContent;
    }

    /**
     * Execute the job.
     */
    public function handle(): void
    {
        if (empty($this->user->email) || !filter_var($this->user->email, FILTER_VALIDATE_EMAIL)) {
            Log::warning("Email Broadcast diabaikan karena format email tidak valid: " . json_encode($this->user));
            return;
        }

        $email = $this->user->email;
        $name = !empty($this->user->name) ? $this->user->name : '';
        $sapaan = !empty($this->user->sapaan) ? $this->user->sapaan : '';
        $panggilan = !empty($this->user->panggilan) ? $this->user->panggilan : '';
        $phone = !empty($this->user->phone) ? $this->user->phone : '';

        // Default name if everything is empty
        if (empty($name) && empty($sapaan) && empty($panggilan)) {
            $name = 'Pengguna';
        }

        // Ganti variable dinamis secara otomatis dari semua key data yang tersedia
        $data = (array) $this->user;
        $finalSubject = $this->subject;
        $finalHtmlContent = $this->htmlContent;

        foreach ($data as $key => $value) {
            // Pastikan value adalah string/angka sebelum direplace
            if (is_scalar($value)) {
                $finalSubject = str_replace('{' . $key . '}', $value, $finalSubject);
                $finalHtmlContent = str_replace('{' . $key . '}', $value, $finalHtmlContent);
            }
        }

        try {
            Mail::html($finalHtmlContent, function ($message) use ($email, $finalSubject) {
                $message->to($email)->subject($finalSubject);
            });
            Log::info("Broadcast Email terkirim ke: {$email}");
        } catch (Exception $e) {
            Log::error("Gagal mengirim Broadcast Email ke {$email}: " . $e->getMessage());
            // Optionally release back to queue if it's a temporary failure
            // $this->release(60); 
        }
    }
}
