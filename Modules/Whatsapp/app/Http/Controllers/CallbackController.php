<?php

namespace Modules\Whatsapp\Http\Controllers;

use App\Events\ChatUpdated;
use App\Helpers\Gemini;
use App\Helpers\MyFunction;
use App\Helpers\NewWa;
use App\Helpers\OpenAI;
use App\Helpers\OpenAIRequest;
use App\Helpers\WhatsappHelper;
use App\Http\Controllers\Controller;
use App\Models\Chat;
use App\Models\Contact;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Redis;
use Modules\Device\Models\Device;
use Modules\Whatsapp\Models\SettingAI;
use App\Jobs\AutoFollowUpJob;

class CallbackController extends Controller
{
    public function index(Request $request)
    {
        $data = $request->all();
        
        $token = $data['token'] ?? null;
        Log::info("WA_CALLBACK hit. token={$token}");
        if ($token == 1 && ($data['type'] ?? '') != 'presence') Log::info("Callback Data Root: " . json_encode($data));

        $fromMe = $data['fromMe'] ?? $data['payload']['key']['fromMe'] ?? false;
        
        // Robust Phone Detection
        $remoteJid = $data['phone'] ?? $data['payload']['key']['remoteJid'] ?? null;
        $remoteJidAlt = $data['payload']['key']['remoteJidAlt'] ?? null;
        $senderPn = $data['payload']['key']['senderPn'] ?? null;
        $pushName = $data['name'] ?? $data['pushName'] ?? $data['payload']['pushName'] ?? null;
        
        if ($remoteJid && strpos($remoteJid, '@s.whatsapp.net') !== false) {
            $phone = str_replace('@s.whatsapp.net', '', $remoteJid);
        } else if ($remoteJidAlt && strpos($remoteJidAlt, '@s.whatsapp.net') !== false) {
            $phone = str_replace('@s.whatsapp.net', '', $remoteJidAlt);
        } else {
            $phone = $senderPn ? str_replace('@s.whatsapp.net', '', $senderPn) : ($data['phone'] ?? null);
            if ($phone && strpos($phone, '@') !== false) {
                $phone = explode('@', $phone)[0];
            }
        }

        $isGroup = (strpos($remoteJid ?? '', '@g.us') !== false || strpos($phone ?? '', '@g.us') !== false);
        $isStatus = ($remoteJid === 'status@broadcast' || $phone === 'status@broadcast');
        
        // If it's a status update, extract the real sender's phone from 'participant'
        if ($isStatus) {
            $participant = $data['participant'] ?? $data['payload']['key']['participant'] ?? null;
            if ($participant) {
                // participant format: "628xxx@s.whatsapp.net" or "628xxx:1@s.whatsapp.net"
                $participantPhone = explode('@', $participant)[0]; // remove @s.whatsapp.net
                $participantPhone = explode(':', $participantPhone)[0]; // remove device suffix
                if ($participantPhone) {
                    $phone = $participantPhone;
                    Log::info("Status Callback: Extracted participant phone={$phone}");
                }
            } else {
                Log::info("Status Callback: No participant field found in payload. phone remains status@broadcast.");
            }
        }
        
        $now = now();
        
        // Robust Text Extraction
        $text = $data['text'] ?? null;
        if (!$text && isset($data['message'])) {
            $m = is_array($data['message']) ? $data['message'] : [];
            $text = $m['conversation'] ?? $m['extendedTextMessage']['text'] ?? $m['imageMessage']['caption'] ?? $m['videoMessage']['caption'] ?? null;
        }
        if (!$text && isset($data['payload']['message'])) {
            $m = $data['payload']['message'];
            $text = $m['conversation'] ?? $m['extendedTextMessage']['text'] ?? $m['imageMessage']['caption'] ?? $m['videoMessage']['caption'] ?? null;
        }

        // Handle Presence (Typing)
        if (($data['type'] ?? '') === 'presence') {
            if (($data['payload']['presence'] ?? '') === 'composing') {
                Redis::setex("user_typing:{$token}:{$phone}", 5, "1");
                Log::info("User Typing Detected: {$phone} on Token: {$token}");
            }
            return response()->json(['status' => 'presence_handled']);
        }

        if ($token && $phone && !$fromMe && !$isGroup && !$isStatus) {
            Redis::del("followup_token:{$token}:{$phone}");
        }

        $device = Device::where('id', $token)->where('exp_date', '>', $now)->first();
        
        if (!$device) {
            Log::info("Callback Ignored: Device not found or expired. token={$token}");
            return response()->json(['error' => 'Device not found or expired'], 404);
        }

        if (strlen($phone) > 16 && !$isGroup && !$isStatus) {
            return response()->json(['status' => 'ignored'], 200);
        }

        // Media Detection
        $imageData = null;
        $message_type = $data['type'] ?? null;

        $findMediaInObj = function($obj) {
            if (!is_array($obj)) return null;
            if (isset($obj['imageMessage'])) return ['type' => 'image', 'data' => $obj['imageMessage']];
            if (isset($obj['audioMessage'])) return ['type' => 'audio', 'data' => $obj['audioMessage']];
            if (isset($obj['videoMessage'])) return ['type' => 'video', 'data' => $obj['videoMessage']];
            if (isset($obj['documentMessage']) && strpos($obj['documentMessage']['mimetype'] ?? '', 'image/') === 0) {
                return ['type' => 'image', 'data' => $obj['documentMessage']];
            }
            return null;
        };

        // Check various levels for media
        $mRes = $findMediaInObj($data) ?? $findMediaInObj($data['message'] ?? null) ?? $findMediaInObj($data['payload']['message'] ?? null);
        
        if ($mRes) {
            $mType = $mRes['type'];
            $mObj = $mRes['data'];
            $message_type = $mType . 'Message';
            $text = $text ?? $mObj['caption'] ?? null;

            if (isset($mObj['url'])) {
                try {
                    $mUrl = $mObj['url'];
                    if (isset($mObj['mediaKey']) && !empty($mObj['mediaKey'])) {
                        $mKey = base64_decode($mObj['mediaKey']);
                        $mInfo = "WhatsApp " . ucfirst($mType) . " Keys";
                        $derivative = hash_hkdf('sha256', $mKey, 112, $mInfo, '');
                        $iv = substr($derivative, 0, 16);
                        $cipherKey = substr($derivative, 16, 32);
                        
                        $ch = curl_init($mUrl);
                        curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
                        curl_setopt($ch, CURLOPT_SSL_VERIFYPEER, false);
                        curl_setopt($ch, CURLOPT_TIMEOUT, 60);
                        $encData = curl_exec($ch);
                        curl_close($ch);

                        if ($encData) {
                            Log::info("Downloaded Encrypted Media. size: " . strlen($encData));
                        $decrypted = openssl_decrypt(substr($encData, 0, -10), 'aes-256-cbc', $cipherKey, OPENSSL_RAW_DATA, $iv);
                        if ($decrypted) {
                            Log::info("Decryption Success. decrypted size: " . strlen($decrypted));
                            $mMime = $mObj['mimetype'] ?? 'image/jpeg';
                            $imageData = "data:{$mMime};base64," . base64_encode($decrypted);
                        } else {
                            // Try alternative padding for some WA versions
                            $decrypted = openssl_decrypt(substr($encData, 0, -10), 'aes-256-cbc', $cipherKey, OPENSSL_RAW_DATA | OPENSSL_ZERO_PADDING, $iv);
                            if ($decrypted) {
                                Log::info("Decryption Success (Zero Padding).");
                                $mMime = $mObj['mimetype'] ?? 'image/jpeg';
                                $imageData = "data:{$mMime};base64," . base64_encode($decrypted);
                            } else {
                                Log::error("Decryption FAILED for media. Token: {$token}");
                            }
                        }
                        } else {
                            Log::error("Failed to download encrypted media from URL.");
                        }
                    } else {
                        $mContent = @file_get_contents($mUrl);
                        if ($mContent) {
                            $mMime = $mObj['mimetype'] ?? 'image/jpeg';
                            $imageData = "data:{$mMime};base64," . base64_encode($mContent);
                        }
                    }
                } catch (\Exception $e) {
                    Log::error("Media Download Error: " . $e->getMessage());
                }
            }
            if (!$imageData && $mType == 'image' && isset($mObj['jpegThumbnail'])) {
                $imageData = $mObj['jpegThumbnail'];
            }
        }

        // Direct fallbacks
        if (!$imageData) {
            $imageData = $data['base64'] ?? $data['image'] ?? $data['media'] ?? null;
        }

        // AI Logic
        $ai = 0;
        Log::info("Processing Message: phone={$phone} fromMe=".($fromMe?'Y':'N')." text=".substr($text??'',0,30));
        
        if ($fromMe == false && $isGroup == false && $phone && ($text || $imageData)) {
            $user_id = $device->user_id;
            $user = User::find($user_id);
            $tier = $user->produk ?? 'Personal';
            $isPremium = in_array($tier, ['Office', 'Corporate']) || $user->role_id == 1;

            // SILENT FOR STATUS IF DISABLED OR UNSUPPORTED MEDIA
            if ($isStatus) {
                if (!$device->status_reply) {
                    Log::info("AI Skipped: Status reply is disabled for device. token={$token}");
                    return response()->json(['status' => 'status_reply_disabled']);
                }
                if (in_array($message_type, ['videoMessage', 'audioMessage'])) {
                    Log::info("AI Skipped: Status reply skipped for media type {$message_type}. token={$token}");
                    return response()->json(['status' => 'status_reply_skipped_media']);
                }
            }

            $SettingAI = SettingAI::where('id', $device->setting_ai_id)->first();

            $muteStatus = Redis::get("ai_mute:{$token}:{$phone}");
            
            // Check Excluded Numbers
            $isExcluded = false;
            if ($device->except_number) {
                $excludedNumbers = explode(',', $device->except_number);
                $isExcluded = in_array($phone, $excludedNumbers);
            }

            if ($device->ai == 1 && $SettingAI && !$muteStatus && !$isExcluded) {
                
                $tier = $user->produk ?? 'Personal';
                $isPremium = in_array($tier, ['Office', 'Corporate']) || $user->role_id == 1;
                $isAdmin = $user->role_id == 1;

                // 1. SILENT FOR IMAGES ON PERSONAL ACCOUNTS
                if ($imageData && !$isPremium) {
                    Log::info("AI Skipped: Image received on Personal account. phone={$phone}");
                    goto skip_ai;
                }

                $hasBalance = $user->credit_balance > 0 || $isAdmin;
                $dataSources = ($isPremium && $user->ads_active && $hasBalance) ? \Modules\AiDataSource\Models\AiDataSource::where('user_id', $user_id)->where('is_active', true)->get() : collect();

                $hasPaidFeatures = (($imageData && $user->media_active) || $dataSources->isNotEmpty());
                $systemPrompt = $SettingAI->prompt_ai;
                
                if ($dataSources->isNotEmpty()) {
                    foreach ($dataSources as $ds) {
                        if ($ds->business_context) $systemPrompt .= "\n\nBisnis (" . $ds->title . "): " . $ds->business_context;
                        $systemPrompt .= "\n\nData dari " . $ds->title . ":\n" . $ds->getContextText();
                    }
                }

                // 5. Credit Check for advanced AI paths (Gemini with Data Sources or Media)
                if ($hasPaidFeatures && $user->credit_balance <= 0 && !$isAdmin) {
                    Log::info("AI Skipped: Saldo AI habis untuk token={$token}. Tidak memproses pesan dari phone={$phone}");
                    goto skip_ai;
                }

                // NEW LOGIC: BUFFERING & DEBOUNCE
                
                // 1. If Image Data exists AND Media is Active, process IMMEDIATELY (flush buffer if any)
                if ($imageData && $user->media_active) {
                    // Check if there are pending text messages in buffer
                    $bufferKey = "ai_buffer:{$token}:{$phone}";
                    $pendingMessages = Redis::lrange($bufferKey, 0, -1);
                    if (!empty($pendingMessages)) {
                        $bufferedText = implode("\n", $pendingMessages);
                        $text = $bufferedText . "\n" . ($text ?? ''); 
                        Redis::del($bufferKey); // Clear buffer
                        Log::info("Flushed buffer for Image. Merged Text: " . substr($text, 0, 50));
                    }

                    // Reset Lock ID to invalidate any pending jobs
                     Redis::set("ai_lock:{$token}:{$phone}", uniqid());

                    try {
                        Log::info("Invoking AI (Image Mode): phone={$phone} useGemini=Y");
                        $aiResponse = Gemini::generateContent($phone . '-' . $token, $systemPrompt, $text, $imageData, $pushName ?? $phone);
                        
                        $message = $aiResponse['choices'][0]['message']['content'] ?? null;
                        if ($message) {
                            $response = str_replace(['\\n', '**'], ["\n", "*"], $message);
                            $ai = 1;

                            // Billing
                            if (isset($aiResponse['usage'])) {
                                $cost = \App\Helpers\AiPricingHelper::calculateCost($aiResponse['model'] ?? 'AiWhat-V2', $aiResponse['usage']['prompt_tokens'], $aiResponse['usage']['completion_tokens']);
                                if ($cost > 0) $user->decrement('credit_balance', $cost);
                            }

                            Redis::setex("ai_sent_flag:{$token}:{$phone}", 60, "1");
                            NewWa::typing(['token' => $token, 'phone' => $phone, 'presence' => 'composing']);
                            NewWa::send(['token' => $token, 'message' => $response, 'phone' => $phone]);
                            Log::info("AI Responded (Image): phone={$phone}");
                        }
                    } catch (\Exception $e) {
                         Log::error("AI Error (Image): " . $e->getMessage());
                    }

                } else {
                    // 2. TEXT ONLY -> Buffer & Dispatch Delayed Job
                    if ($text) {
                        $bufferKey = "ai_buffer:{$token}:{$phone}";
                        Redis::rpush($bufferKey, $text);
                        // Set expire for buffer just in case (1 hour)
                        Redis::expire($bufferKey, 3600);

                        $lockId = uniqid();
                        Redis::set("ai_lock:{$token}:{$phone}", $lockId);

                        // Dispatch Job with Delay (e.g., 10 seconds)
                        // Use app/Jobs/ProcessAiResponseJob
                        \App\Jobs\ProcessAiResponseJob::dispatch($token, $phone, $lockId, $pushName ?? $phone)
                            ->onQueue('whatsapp-messages')
                            ->delay(now()->addSeconds(2));
                        
                        Log::info("Buffered AI Response. Token: {$token}, Phone: {$phone}, Lock: {$lockId}");
                    }
                }
            } else {
                if ($muteStatus) Log::info("AI Skipped: Phone is MUTED. phone={$phone}");
                if ($device->ai != 1) Log::info("AI Skipped: Device AI is OFF. token={$token}");
            }
            skip_ai:
        }

        // Manual Handoff Logic
        if ($fromMe == true && !$isGroup && !Redis::get("ai_sent_flag:{$token}:{$phone}")) {
            // Only mute if the target is NOT the same device's own number (to allow self-testing)
            $devicePhone = str_replace(['+', ' '], '', $device->phone ?? '');
            if ($phone !== $devicePhone) {
                Redis::setex("ai_mute:{$token}:{$phone}", 900, "1");
                Log::info("Manual Handoff: AI Muted for 15 minutes. phone={$phone}");
            }
        }

        // Save Chat
        if (!$isGroup) {
            // --- AUTO SAVE CONTACT LOGIC ---
            try {
                $contactTableName = "zu{$device->user_id}_contacts";
                Contact::init($contactTableName);
                $contactModel = new Contact();
                $contactModel->setTable($contactTableName);
                
                $contactExists = $contactModel->where('phone', $phone)->exists();
                if (!$contactExists && !empty($phone)) {
                    $bulanIndo = ['Januari', 'Februari', 'Maret', 'April', 'Mei', 'Juni', 'Juli', 'Agustus', 'September', 'Oktober', 'November', 'Desember'];
                    $bulanStr = $bulanIndo[date('n') - 1];
                    $categoryName = "Response {$bulanStr} " . date('Y');
                    
                    $contactModel->create([
                        'phone' => $phone,
                        'name' => $pushName ?? $phone,
                        'category' => $categoryName,
                        'source' => 'Auto Save'
                    ]);
                    Log::info("Auto-Save Contact: phone={$phone} saved to category={$categoryName}");
                }
            } catch (\Exception $e) {
                Log::error("Auto-Save Contact Error: " . $e->getMessage());
            }
            // --- END AUTO SAVE CONTACT LOGIC ---

            $tableName = "zu{$device->user_id}_responses";
            Chat::init($tableName);
            $chat = new Chat();
            $chat->setTable($tableName);
            $chat->create([
                'token' => $token, 'phone' => $phone, 'name' => $fromMe ? null : ($pushName ?? $phone),
                'message' => $text, 'from_me' => $fromMe ? 'Y' : 'N', 'json' => json_encode($data),
                'created_at' => now(), 'ai' => $ai
            ]);

            if ($ai == 1) {
                $fUid = uniqid();
                Redis::setex("followup_token:{$token}:{$phone}", 300, $fUid);
                \App\Jobs\AutoFollowUpJob::dispatch($phone, $token, $fUid)->onQueue('whatsapp-messages')->delay(now()->addMinutes(15));
            }
        }

        return response()->json(["status" => "success"]);
    }

    public function status(Request $request)
    {
        $data = $request->all();
        $token = $data['token'] ?? null;
        $statusMsg = $data['message'] ?? 'OFFLINE';
        
        if (!$token) {
            return response()->json(['error' => 'No token']);
        }

        // Throttle repeated status updates for the same device to prevent CPU/DB overload
        // If the status is the same, only update DB once every 60 seconds.
        $cacheKey = "wa_status_throttle:{$token}:{$statusMsg}";
        if (\Illuminate\Support\Facades\Cache::has($cacheKey)) {
            return response()->json(['status' => 'throttled_cache']);
        }
        \Illuminate\Support\Facades\Cache::put($cacheKey, true, 60);

        $device = Device::where('id', $token)->first();
        if ($device) {
            // Only update if something actually changed to avoid unnecessary DB writes
            $currentStatus = $device->status;
            $newPhone = $data['phone'] ?? $device->phone;
            $newPic = $data['pic'] ?? $device->pic_url;

            if ($currentStatus !== $statusMsg || $device->phone !== $newPhone || $device->pic_url !== $newPic) {
                $device->update([
                    'status' => $statusMsg,
                    'phone' => $newPhone,
                    'pic_url' => $newPic
                ]);
            }
        }
        return response()->json($data);
    }
}
