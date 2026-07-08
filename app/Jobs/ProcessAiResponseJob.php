<?php

namespace App\Jobs;

use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Queue\SerializesModels;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Redis;
use Illuminate\Support\Facades\DB;
use App\Helpers\Gemini;
use App\Helpers\OpenAIRequest;
use App\Helpers\NewWa;
use App\Models\User;
use App\Models\Chat;
use Modules\Device\Models\Device;
use Modules\Whatsapp\Models\SettingAI;
use Modules\AiDataSource\Models\AiDataSource;

class ProcessAiResponseJob implements ShouldQueue
{
    use Dispatchable, InteractsWithQueue, Queueable, SerializesModels;

    protected $deviceId;
    protected $phone;
    protected $lockId;
    protected $pushName;

    /**
     * Create a new job instance.
     */
    public function __construct($deviceId, $phone, $lockId, $pushName)
    {
        $this->deviceId = $deviceId;
        $this->phone = $phone;
        $this->lockId = $lockId;
        $this->pushName = $pushName;
    }

    /**
     * Execute the job.
     */
    public function handle()
    {
        $token = $this->deviceId;
        $phone = $this->phone;

        // 0. Check Presence (Typing)
        if (Redis::get("user_typing:{$token}:{$phone}")) {
            Log::info("Job Released: User is still typing. Phone: {$phone}");
            $this->release(5); // Wait 5 more seconds
            return;
        }

        // 1. Verify Lock
        $currentLock = Redis::get("ai_lock:{$token}:{$phone}");
        if ($currentLock !== $this->lockId) {
            // A newer job has taken over, abort this one.
            return;
        }

        // 2. Retrieve Buffered Messages
        $bufferKey = "ai_buffer:{$token}:{$phone}";
        $messages = Redis::lrange($bufferKey, 0, -1);
        
        if (empty($messages)) {
            return;
        }

        // Clear buffer since we are processing it
        Redis::del($bufferKey);

        // Combine messages
        $fullText = implode("\n", $messages);
        
        Log::info("ProcessAiResponseJob Running. Phone: {$phone}. Merged Text: " . substr($fullText, 0, 50));

        // 3. Load Resources
        $device = Device::find($token);
        if (!$device) return;

        $user = User::find($device->user_id);
        if (!$user) return;

        $SettingAI = SettingAI::where('id', $device->setting_ai_id)->first();
        if (!$SettingAI) return;

        // Check Mute (Double check, although Controller checks too, but might have changed in 10s)
        if (Redis::get("ai_mute:{$token}:{$phone}")) return;
        if ($device->ai != 1) return;

        // Check if AI is paused for this specific contact
        $contact = DB::table("zu{$device->user_id}_contacts")->where('phone', $phone)->first();
        if ($contact && isset($contact->ai_paused) && $contact->ai_paused == 1) {
            Log::info("AI Paused for contact: {$phone}");
            return;
        }

        // Check Excluded Numbers
        if ($device->except_number) {
            $excludedNumbers = explode(',', $device->except_number);
            if (in_array($phone, $excludedNumbers)) {
                Log::info("AI Skipped: Phone is in Excluded List. phone={$phone}");
                return;
            }
        }

        // 4. Determine AI Logic
        $tier = $user->produk ?? 'Personal';
        $isPremium = in_array($tier, ['Office', 'Corporate']) || $user->role_id == 1;
        $isAdmin = $user->role_id == 1;
        
        // Load Integrations (Lead Capture)
        $integrations = \Modules\Integration\Models\Integration::where('user_id', $user->id)->where('type', 'google_sheets')->where('is_active', true)->get();
        
        $hasBalance = $user->credit_balance > 0 || $isAdmin;
        $dataSources = ($isPremium && $user->ads_active && $hasBalance) ? AiDataSource::where('user_id', $user->id)->where('is_active', true)->get() : collect();

        $hasPaidDataSources = $dataSources->isNotEmpty(); 
        
        $systemPrompt = $SettingAI->prompt_ai;
        if ($integrations->isNotEmpty()) {
            $systemPrompt .= "\n\nINSTRUKSI KHUSUS: Jika Anda mendeteksi user berminat membeli, bertanya harga, atau ingin memesan, tambahkan kode [LEAD_CAPTURE] di baris paling akhir jawaban Anda.";
        }

        if ($dataSources->isNotEmpty()) {
            foreach ($dataSources as $ds) {
                if ($ds->business_context) $systemPrompt .= "\n\nBisnis (" . $ds->title . "): " . $ds->business_context;
                $systemPrompt .= "\n\nData dari " . $ds->title . ":\n" . $ds->getContextText();
            }
        }

        // Look up if this customer (by phone number) is a user in the database
        // ONLY if the device owner is the Super Admin (role_id == 1) to avoid confusing merchants' customers.
        $customerInfo = null;
        if ($user->role_id == 1) {
            $cleanPhone = preg_replace('/[\s\-\+\(\)]/', '', $phone);
            if (str_starts_with($cleanPhone, '08')) {
                $cleanPhone = '62' . substr($cleanPhone, 1);
            }
            $customerInfo = User::where(function($q) use ($phone, $cleanPhone) {
                $q->where('phone', $phone)
                  ->orWhere('phone', $cleanPhone)
                  ->orWhere('phone', 'LIKE', '%' . substr($cleanPhone, -9));
            })->first();
        }

        if ($customerInfo) {
            $statusLangganan = ($customerInfo->exp_date && \Carbon\Carbon::parse($customerInfo->exp_date)->isFuture()) ? 'AKTIF' : 'EXPIRED/TIDAK AKTIF';
            $expFormatted = $customerInfo->exp_date 
                ? \Carbon\Carbon::parse($customerInfo->exp_date)->locale('id')->isoFormat('D MMMM YYYY') 
                : 'tidak diketahui';
            
            $systemPrompt .= "\n\nINFO CUSTOMER SAAT INI (Gunakan data ini untuk menjawab jika ditanya tentang akun/langganan mereka):";
            $systemPrompt .= "\n- Nama: " . ($customerInfo->name ?? 'Tidak diketahui');
            $systemPrompt .= "\n- Email: " . ($customerInfo->email ?? 'Tidak diketahui');
            $systemPrompt .= "\n- Status Langganan AIWhat: " . $statusLangganan;
            $systemPrompt .= "\n- Tanggal Expired: " . $expFormatted;
            $systemPrompt .= "\n- Paket Produk: " . ($customerInfo->produk ?? 'Free');
        } elseif ($user->role_id == 1) {
            $systemPrompt .= "\n\nINFO CUSTOMER SAAT INI:";
            $systemPrompt .= "\n- Nomor HP: " . $phone;
            $systemPrompt .= "\n- Status: Tidak terdaftar di database AIWhat.in. (Ajak mereka untuk mendaftar jika berniat, dan berikan link registrasi: " . route('register.path') . ")";
        }

        // 5. Execute AI
        try {
            NewWa::typing(['token' => $token, 'phone' => $phone, 'presence' => 'composing']);
            
            $aiResponse = null;
            $lastError = null;

            // User Preference: Text messages should always use OpenAI
            try {
                $aiResponse = OpenAIRequest::sendChatRequest(
                    $phone . '-' . $token, 
                    $systemPrompt, 
                    $fullText, 
                    $user->id, 
                    null, 
                    $this->pushName
                );
            } catch (\Exception $e) {
                $lastError = $e->getMessage();
                Log::warning("OpenAI Failed in Job: " . $lastError);
                
                // Fallback to Gemini ONLY if user has credit balance
                if ($user->credit_balance > 0 || $isAdmin) {
                    Log::info("Falling back to Gemini for phone: {$phone}");
                    try {
                        $aiResponse = Gemini::generateContent(
                            $phone . '-' . $token, 
                            $systemPrompt, 
                            $fullText, 
                            null, // No Image in this job
                            $this->pushName
                        );
                    } catch (\Exception $ge) {
                        Log::error("Gemini Fallback also failed: " . $ge->getMessage());
                        throw $ge;
                    }
                } else {
                    Log::info("Gemini fallback skipped: No credit balance for phone: {$phone}");
                    throw new \Exception("OpenAI failed and Gemini is unavailable (No Balance).");
                }
            }




            $message = $aiResponse['choices'][0]['message']['content'] ?? null;
            if ($message) {
                // Check for Lead Capture Flag (Robust Regex)
                $isLead = false;
                if (preg_match('/\[LEAD_CAPTURE\]/i', $message)) {
                    $isLead = true;
                    $message = preg_replace('/\[LEAD_CAPTURE\]/i', '', $message);
                }

                $response = str_replace(['\\n', '**'], ["\n", "*"], $message);
                $response = trim($response);

                // If Lead detected, trigger Integration
                if ($isLead && $integrations->isNotEmpty()) {
                    foreach ($integrations as $integration) {
                        \App\Helpers\GoogleSheetHelper::insertLead($integration->config, [
                            'name' => $this->pushName,
                            'phone' => $phone,
                            'message' => $fullText,
                            'ai_response' => $response,
                            'timestamp' => now()->toDateTimeString()
                        ]);
                    }
                    // Also update contact category in local DB
                    DB::table("zu{$device->user_id}_contacts")->where('phone', $phone)->update(['category' => 'Lead']);
                }
                
                // Billing
                if ($hasPaidDataSources && isset($aiResponse['usage'])) {
                    $cost = \App\Helpers\AiPricingHelper::calculateCost($aiResponse['model'] ?? 'AiWhat-V2', $aiResponse['usage']['prompt_tokens'], $aiResponse['usage']['completion_tokens']);
                    if ($cost > 0) $user->decrement('credit_balance', $cost);
                }

                Redis::setex("ai_sent_flag:{$token}:{$phone}", 60, "1");
                
                // HUMAN-LIKE BEHAVIOR
                
                // 1. Simulate Thinking (1 sec)
                sleep(1);

                // 2. Start Typing
                NewWa::typing(['token' => $token, 'phone' => $phone, 'presence' => 'composing']);

                // 3. Calculate Dynamic Typing Time
                // Avg speed: 30 chars per second. Min 1s, Max 8s.
                $charCount = strlen($response);
                $typingTime = max(1, min(8, floor($charCount / 30)));
                
                Log::info("AI Thinking for {$phone}: chars={$charCount}, sleep={$typingTime}s");
                
                // Refresh typing status before sleep
                NewWa::typing(['token' => $token, 'phone' => $phone, 'presence' => 'composing']);
                sleep($typingTime);

                // 4. Send Message after typing simulation
                $sendResult = NewWa::send(['token' => $token, 'message' => $response, 'phone' => $phone]);
                $resultJson = json_decode($sendResult, true);
                $messageId = null;
                
                if ($device->provider === 'official' && isset($resultJson['data']['messages'][0]['id'])) {
                    $messageId = $resultJson['data']['messages'][0]['id'];
                }

                // Save AI Response to Chat Log
                $tableName = "zu{$device->user_id}_responses";
                Chat::init($tableName);
                $chat = new Chat();
                $chat->setTable($tableName);
                $chat->create([
                    'token' => $token, 
                    'phone' => $phone, 
                    'name' => 'AI Assistant', 
                    'message' => $response, 
                    'from_me' => 'Y', 
                    'json' => json_encode(['job' => true, 'api_response' => $resultJson]),
                    'message_id' => $messageId,
                    'status' => $messageId ? 'sent' : null,
                    'created_at' => now(), 
                    'ai' => 1
                ]);

                // Trigger Event for Real-time UI update
                event(new \App\Events\ChatUpdated([
                    'user_id' => $device->user_id,
                    'phone' => $phone
                ]));

                // Auto Follow Up trigger
                $fUid = uniqid();
                Redis::setex("followup_token:{$token}:{$phone}", 300, $fUid);
                // Dispatch Followup (assuming this job class exists and works)
                \App\Jobs\AutoFollowUpJob::dispatch($phone, $token, $fUid)->onQueue('whatsapp-messages')->delay(now()->addMinutes(15));

                Log::info("ProcessAiResponseJob: AI Responded to {$phone}");
            }
        } catch (\Exception $e) {
            Log::error("ProcessAiResponseJob Error: " . $e->getMessage());
        }
    }
}
