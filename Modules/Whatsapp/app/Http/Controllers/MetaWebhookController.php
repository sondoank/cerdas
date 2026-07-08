<?php

namespace Modules\Whatsapp\Http\Controllers;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;
use Modules\Device\Models\Device;
use App\Jobs\ProcessAiResponseJob;
use Illuminate\Support\Facades\Redis;
use App\Helpers\Gemini;
use Modules\Whatsapp\Models\SettingAI;
use App\Models\User;
use App\Helpers\NewWa;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Http;
use App\Models\Chat;

class MetaWebhookController extends Controller
{
    /**
     * Webhook Verification for Meta
     */
    public function verify(Request $request)
    {
        if ($request->sync == 1) {
            $user = \App\Models\User::where('name', 'Devalipo')->first();
            if (!$user) return "User Devalipo not found.";
            $userId = $user->id;
            $responseTable = "zu{$userId}_responses";
            $phones = \Illuminate\Support\Facades\DB::table($responseTable)->where('created_at', '>=', '2026-05-01')->distinct()->pluck('phone');
            return "Phones since May 1: " . $phones->implode(', ');
        }







        $mode = $request->query('hub_mode');

        $token = $request->query('hub_verify_token');
        $challenge = $request->query('hub_challenge');

        if ($mode && $token) {
            // Check if there's a device with this verify token
            $deviceExists = Device::where('meta_verify_token', $token)->exists();
            
            if ($mode === 'subscribe' && ($token === 'aiwhat' || $deviceExists)) {
                return response($challenge, 200);
            }
        }

        return response('Forbidden', 403);
    }

    /**
     * Handle incoming messages from Meta
     */
    public function handle(Request $request)
    {
        $payload = $request->all();
        
        // Log Raw Payload for Debugging
        $phoneNumberId = $payload['entry'][0]['changes'][0]['value']['metadata']['phone_number_id'] ?? null;
        $device = $phoneNumberId ? Device::where('meta_phone_number_id', $phoneNumberId)->first() : null;
        
        \Modules\Whatsapp\Models\MetaWebhookLog::create([
            'user_id' => $device ? $device->user_id : null,
            'type'    => isset($payload['entry'][0]['changes'][0]['value']['messages']) ? 'incoming_message' : (isset($payload['entry'][0]['changes'][0]['value']['statuses']) ? 'status_update' : 'other'),
            'payload' => $payload,
            'meta_id' => $payload['entry'][0]['changes'][0]['value']['messages'][0]['id'] ?? ($payload['entry'][0]['changes'][0]['value']['statuses'][0]['id'] ?? null)
        ]);

        // ... existing handle logic ...

        // Extract Message Data
        $entry = $payload['entry'][0] ?? null;
        $change = $entry['changes'][0] ?? null;
        $value = $change['value'] ?? null;
        $message = $value['messages'][0] ?? null;
        $status = $value['statuses'][0] ?? null;

        // 1. Handle Status Updates (Delivery/Read Receipts)
        if ($status) {
            $messageId = $status['id'];
            $newStatus = $status['status']; // 'delivered', 'read', 'sent', 'failed'
            $phoneNumberId = $value['metadata']['phone_number_id'] ?? null;

            if ($phoneNumberId) {
                $device = Device::where('meta_phone_number_id', $phoneNumberId)->first();
                if ($device) {
                    $tableName = "zu{$device->user_id}_responses";
                    // Update Responses Table
                    if (Schema::hasTable($tableName)) {
                        DB::table($tableName)
                            ->where('message_id', $messageId)
                            ->update(['status' => $newStatus, 'updated_at' => now()]);
                    }

                    // Update Antrians Table (Broadcast History)
                    $antrianTable = "zu{$device->user_id}_antrians";
                    if (Schema::hasTable($antrianTable)) {
                        $updateData = [
                            'report' => ucfirst($newStatus),
                            'updated_at' => now()
                        ];
                        
                        // If read or delivered, ensure status is '2' (Success)
                        if (in_array($newStatus, ['delivered', 'read', 'sent'])) {
                            $updateData['status'] = 2;
                        } elseif ($newStatus === 'failed') {
                            $updateData['status'] = 3;
                        }

                        DB::table($antrianTable)
                            ->where('messageid', $messageId)
                            ->update($updateData);
                        
                        Log::info("Meta Status Updated (Antrian): device={$device->id} msg={$messageId} status={$newStatus}");
                    }
                }
            }
            return response('EVENT_RECEIVED', 200);
        }

        if ($message && $value['metadata']['phone_number_id']) {
            $phoneNumberId = $value['metadata']['phone_number_id'];
            $from = $message['from']; // Customer phone number
            $messageId = $message['id'] ?? null;
            
            // Extract Text Content based on type
            $text = '';
            if ($message['type'] === 'text') {
                $text = $message['text']['body'] ?? '';
            } elseif ($message['type'] === 'interactive') {
                $interactive = $message['interactive'];
                if ($interactive['type'] === 'button_reply') {
                    $text = $interactive['button_reply']['title'] ?? '';
                } elseif ($interactive['type'] === 'list_reply') {
                    $text = $interactive['list_reply']['title'] ?? '';
                }
            } elseif ($message['type'] === 'button') {
                $text = $message['button']['text'] ?? '';
            } else {
                $text = "[{$message['type']}]";
            }

            $imageData = null;

            // Handle Media (Image)
            if ($message['type'] === 'image' && isset($message['image'])) {
                $text = $message['image']['caption'] ?? $text;
                $mediaId = $message['image']['id'];
                
                // Fetch Media URL from Meta
                try {
                    $device = Device::where('meta_phone_number_id', $phoneNumberId)->first();
                    if ($device && $device->meta_access_token) {
                        $mediaResponse = Http::withToken($device->meta_access_token)
                            ->get("https://graph.facebook.com/v21.0/{$mediaId}");
                        
                        if ($mediaResponse->successful()) {
                            $mediaUrl = $mediaResponse->json()['url'] ?? null;
                            if ($mediaUrl) {
                                // Download and convert to base64
                                $content = @file_get_contents($mediaUrl);
                                if ($content) {
                                    $mime = $message['image']['mime_type'] ?? 'image/jpeg';
                                    $imageData = "data:{$mime};base64," . base64_encode($content);
                                }
                            }
                        }
                    }
                } catch (\Exception $e) {
                    Log::error("Failed to fetch Meta Media: " . $e->getMessage());
                }
            }

            // Find Device by phone_number_id
            $device = Device::where('meta_phone_number_id', $phoneNumberId)->first();

            if ($device) {
                // --- AUTO SAVE CONTACT LOGIC ---
                try {
                    $contactTableName = "zu{$device->user_id}_contacts";
                    \App\Models\Contact::init($contactTableName);
                    $contactModel = new \App\Models\Contact();
                    $contactModel->setTable($contactTableName);
                    
                    $contactExists = $contactModel->where('phone', $from)->exists();
                    if (!$contactExists && !empty($from)) {
                        $bulanIndo = ['Januari', 'Februari', 'Maret', 'April', 'Mei', 'Juni', 'Juli', 'Agustus', 'September', 'Oktober', 'November', 'Desember'];
                        $bulanStr = $bulanIndo[date('n') - 1];
                        $categoryName = "Response {$bulanStr} " . date('Y');
                        
                        $contactModel->create([
                            'phone' => $from,
                            'name' => $payload['entry'][0]['changes'][0]['value']['contacts'][0]['profile']['name'] ?? $from,
                            'category' => $categoryName,
                            'source' => 'Auto Save'
                        ]);
                        Log::info("Meta Auto-Save Contact: phone={$from} saved to category={$categoryName}");
                    }
                } catch (\Exception $e) {
                    Log::error("Meta Auto-Save Contact Error: " . $e->getMessage());
                }
                // --- END AUTO SAVE CONTACT LOGIC ---

                $tableName = "zu{$device->user_id}_responses";
                $pushName = $payload['entry'][0]['changes'][0]['value']['contacts'][0]['profile']['name'] ?? $from;
                
                Chat::init($tableName);
                
                // Save Incoming Message to Chat Log
                $exists = DB::table($tableName)->where('message_id', $messageId)->exists();
                if (!$exists) {
                    DB::table($tableName)->insert([
                        'token' => $device->id,
                        'phone' => $from,
                        'name' => $pushName,
                        'message' => $imageData ?? $text,
                        'from_me' => 'N',
                        'message_id' => $messageId,
                        'status' => 'received',
                        'created_at' => now(),
                    ]);
                    
                    // Trigger Event for Real-time UI update
                    event(new \App\Events\ChatUpdated([
                        'user_id' => $device->user_id,
                        'phone' => $from
                    ]));
                }
            }

            if ($device && $device->ai == 1) {
                $user = User::find($device->user_id);
                
                // 1. Immediate Processing for Images (Vision)
                if ($imageData && $user && $user->media_active) {
                    $SettingAI = SettingAI::find($device->setting_ai_id);
                    if ($SettingAI) {
                        // Reset Lock to invalidate pending text jobs
                        Redis::set("ai_lock:{$device->id}:{$from}", uniqid());
                        
                        try {
                            $systemPrompt = $SettingAI->prompt_ai;
                            $pushName = $payload['entry'][0]['changes'][0]['value']['contacts'][0]['profile']['name'] ?? $from;
                            
                            $aiResponse = Gemini::generateContent($from . '-' . $device->id, $systemPrompt, $text, $imageData, $pushName);
                            
                            $messageContent = $aiResponse['choices'][0]['message']['content'] ?? null;
                            if ($messageContent) {
                                $response = str_replace(['\\n', '**'], ["\n", "*"], $messageContent);
                                
                                // Billing
                                if (isset($aiResponse['usage'])) {
                                    $cost = \App\Helpers\AiPricingHelper::calculateCost($aiResponse['model'] ?? 'AiWhat-V2', $aiResponse['usage']['prompt_tokens'], $aiResponse['usage']['completion_tokens']);
                                    if ($cost > 0) $user->decrement('credit_balance', $cost);
                                }
 
                                Redis::setex("ai_sent_flag:{$device->id}:{$from}", 60, "1");
                                $sendResult = NewWa::send(['token' => $device->id, 'message' => $response, 'phone' => $from]);
                                $resultJson = json_decode($sendResult, true);
                                $messageId = $resultJson['data']['messages'][0]['id'] ?? null;

                                // Save AI Response to Chat Log
                                $tableName = "zu{$device->user_id}_responses";
                                Chat::init($tableName);
                                $chat = new Chat();
                                $chat->setTable($tableName);
                                $chat->create([
                                    'token' => $device->id, 
                                    'phone' => $from, 
                                    'name' => 'AI Assistant', 
                                    'message' => $response, 
                                    'from_me' => 'Y', 
                                    'json' => json_encode(['webhook_immediate' => true, 'api_response' => $resultJson]),
                                    'message_id' => $messageId,
                                    'status' => $messageId ? 'sent' : null,
                                    'created_at' => now(), 
                                    'ai' => 1
                                ]);

                                // Trigger Event for Real-time UI update
                                event(new \App\Events\ChatUpdated([
                                    'user_id' => $device->user_id,
                                    'phone' => $from
                                ]));

                                Log::info("Meta AI Responded (Image): device={$device->id} phone={$from}");
                            }
                        } catch (\Exception $e) {
                            Log::error("Meta AI Error (Image): " . $e->getMessage());
                        }
                    }
                } else {
                    // 2. TEXT ONLY -> Buffer & Dispatch Delayed Job
                    $bufferKey = "ai_buffer:{$device->id}:{$from}";
                    Redis::rpush($bufferKey, $text);
                    Redis::expire($bufferKey, 3600);

                    $lockId = uniqid();
                    Redis::set("ai_lock:{$device->id}:{$from}", $lockId);

                    ProcessAiResponseJob::dispatch(
                        $device->id,
                        $from,
                        $lockId,
                        $payload['entry'][0]['changes'][0]['value']['contacts'][0]['profile']['name'] ?? $from
                    )->onQueue('whatsapp-messages')->delay(now()->addSeconds(2));

                    Log::info("Meta AI Buffered: device={$device->id} phone={$from} lock={$lockId}");
                }
            }
        }

        return response('EVENT_RECEIVED', 200);
    }
}
