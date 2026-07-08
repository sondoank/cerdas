<?php

namespace App\Jobs;

use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Queue\Queueable;
use Illuminate\Support\Facades\Redis;
use Illuminate\Support\Facades\Log;
use App\Helpers\NewWa;
use App\Helpers\Gemini;
use Modules\Whatsapp\Models\SettingAI;
use Modules\Device\Models\Device;

class AutoFollowUpJob implements ShouldQueue
{
    use Queueable;

    public $phone;
    public $token;
    public $uid;

    /**
     * Create a new job instance.
     */
    public function __construct($phone, $token, $uid)
    {
        $this->phone = $phone;
        $this->token = $token;
        $this->uid = $uid;
    }

    /**
     * Execute the job.
     */
    public function handle(): void
    {
        $redisKey = "followup_token:{$this->token}:{$this->phone}";
        $currentUid = Redis::get($redisKey);

        // Jika UID tidak cocok, berarti ada pesan baru yang masuk (dan membatalkan job ini)
        if ($currentUid !== $this->uid) {
            Log::info("AutoFollowUp skipped for {$this->phone}: Token mismatch or new message arrived.");
            return;
        }

        Log::info("AutoFollowUp executing for {$this->phone} on token {$this->token}");

        try {
            $device = Device::where('id', $this->token)->first();
            if (!$device) return;

            $SettingAI = SettingAI::where('id', $device->setting_ai_id)->first();
            $systemPrompt = $SettingAI ? $SettingAI->prompt_ai : "Anda adalah asisten AI ramah.";

            // Minta AI membuat kalimat follow-up penutup yang super natural dan singkat
            $followUpPrompt = "User sudah diam selama 2 menit. Berikan SATU kalimat ramah untuk menyapa atau menanyakan apakah ada lagi yang bisa dibantu, atau sekadar penutup natural agar percakapan tidak nggantung. JANGAN panjang-panjang. Maximal 15 kata.";
            
            $aiResponse = Gemini::generateContent($this->phone . '-' . $this->token, $systemPrompt, $followUpPrompt, null);
            $message = $aiResponse['choices'][0]['message']['content'] ?? null;

            if ($message) {
                $response = preg_replace('/\[LEAD_CAPTURE\]/i', '', $message);
                $response = str_replace('\\n', "\n", $response);
                $response = str_replace('**', "*", $response);
                $response = trim($response);

                // SIMULASI MENGETIK (TYPING...)
                try {
                    NewWa::typing(['token' => $this->token, 'phone' => $this->phone, 'presence' => 'composing']);
                    sleep(3); // Follow up biasanya pendek, 3 detik cukup
                } catch (\Exception $e) { /* ignore */ }

                NewWa::send([
                    'token' => $this->token,
                    'message' => $response,
                    'phone' => $this->phone,
                ]);
                
                Log::info("AutoFollowUp sent to {$this->phone}");
            }
        } catch (\Exception $e) {
            Log::error("AutoFollowUp Error: " . $e->getMessage());
        } finally {
            // Hapus token agar tidak meledak di Redis
            Redis::del($redisKey);
        }
    }
}
