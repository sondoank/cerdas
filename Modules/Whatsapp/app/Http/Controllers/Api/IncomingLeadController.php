<?php

namespace Modules\Whatsapp\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use App\Models\User;
use App\Models\Contact;
use Modules\Device\Models\Device;
use App\Helpers\WhatsappHelper;
use App\Helpers\MyFunction;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Log;

class IncomingLeadController extends Controller
{
    public function store(Request $request)
    {
        try {
            // 1. Validate API Key
            $apiKey = $request->header('Authorization') ?? $request->api_key;
            if (str_starts_with($apiKey, 'Bearer ')) {
                $apiKey = substr($apiKey, 7);
            }

            $user = DB::table('users')->where('api_key', $apiKey)->first();

            if (!$user) {
                return response()->json([
                    'success' => false,
                    'message' => 'Invalid API Key'
                ], 401);
            }

            // 2. Validate Input
            $request->validate([
                'name' => 'required|string',
                'phone' => 'required',
                'email' => 'nullable|email',
                'device_id' => 'nullable|integer',
                'category' => 'nullable|string',
                'tags' => 'nullable|string',
                'source' => 'nullable|string',
                'custom_data' => 'nullable|array',
                'send_reply' => 'nullable|boolean',
                'reply_message' => 'nullable|string',
                'notify_admin' => 'nullable|boolean',
                'notify_phone' => 'nullable|string',
            ]);

            // 3. Format Phone
            $phone = MyFunction::phone_format($request->phone);
            if (empty($phone)) {
                return response()->json([
                    'success' => false,
                    'message' => 'Invalid phone number format'
                ], 400);
            }

            // 4. Authenticate as User to use dynamic contact table
            Auth::onceUsingId($user->id);

            $category = $request->category ?: 'Incoming Lead API';
            $source = $request->source ?: 'External Landing Page';

            $contactData = [
                'name' => $request->name,
                'phone' => $phone,
                'email' => $request->email,
                'category' => $category,
                'tags' => $request->tags,
                'source' => $source,
            ];

            if ($request->has('custom_data') && is_array($request->custom_data)) {
                $contactData['custom_data'] = json_encode($request->custom_data);
            }

            // 5. Create or Update Contact
            $existingContact = Contact::where('phone', $phone)
                ->where('category', $category)
                ->first();

            if ($existingContact) {
                $existingContact->update($contactData);
                $contact = $existingContact;
            } else {
                $contact = Contact::create($contactData);
            }

            // 6. Determine Device
            $deviceId = $request->device_id;
            if (!$deviceId) {
                // Get user's first online device or just first device
                $firstDevice = Device::where('user_id', $user->id)->first();
                $deviceId = $firstDevice ? $firstDevice->id : null;
            }

            $notificationSent = false;
            $replySent = false;

            if ($deviceId) {
                $device = Device::find($deviceId);
                if ($device && $device->user_id == $user->id) {
                    // 7. Notify Admin (Default: true)
                    $notifyAdmin = $request->has('notify_admin') ? filter_var($request->notify_admin, FILTER_VALIDATE_BOOLEAN) : true;
                    
                    if ($notifyAdmin) {
                        $targetPhone = $request->notify_phone ?: $user->phone;
                        $targetPhone = MyFunction::phone_format($targetPhone);
                        
                        if (!empty($targetPhone)) {
                            $message = "🔔 *DATA BARU MASUK (API)*\n\n";
                            $message .= "📄 *Sumber:* {$source}\n";
                            $message .= "👥 *Kategori:* {$category}\n";
                            $message .= "👤 *Nama:* {$request->name}\n";
                            $message .= "📱 *WhatsApp:* {$phone}\n";
                            if ($request->email) {
                                $message .= "✉️ *Email:* {$request->email}\n";
                            }
                            $message .= "📅 *Waktu:* " . now()->format('d/m/Y H:i') . "\n\n";
                            
                            if ($request->has('custom_data') && is_array($request->custom_data)) {
                                $message .= "*📋 Detail Lengkap:* \n";
                                foreach ($request->custom_data as $key => $value) {
                                    $message .= "• {$key}: {$value}\n";
                                }
                            }
                            $message .= "\n_Silakan cek menu Kontak di dashboard AiWhat._";

                            try {
                                WhatsappHelper::send($deviceId, $targetPhone, $message);
                                $notificationSent = true;
                            } catch (\Exception $e) {
                                Log::error('API Incoming Lead: Failed to notify admin: ' . $e->getMessage());
                            }
                        }
                    }

                    // 8. Auto-Reply to Customer
                    $sendReply = $request->has('send_reply') ? filter_var($request->send_reply, FILTER_VALIDATE_BOOLEAN) : false;
                    
                    if ($sendReply && !empty($request->reply_message)) {
                        $replyMsg = MyFunction::ReplaceArray(collect($contact)->toArray(), $request->reply_message);
                        
                        try {
                            $response = WhatsappHelper::send($deviceId, $phone, $replyMsg);
                            
                            $tableAntrian = 'zu' . $user->id . '_antrians';
                            if (!\Illuminate\Support\Facades\Schema::hasTable($tableAntrian)) {
                                \Illuminate\Support\Facades\DB::statement("CREATE TABLE IF NOT EXISTS {$tableAntrian} LIKE antrians");
                            }
                            
                            if ($response && isset($response->message) && $response->message === 'Terkirim') {
                                \Illuminate\Support\Facades\DB::table($tableAntrian)->insert([
                                    'user_id' => $user->id,
                                    'device_id' => $deviceId,
                                    'phone' => $phone,
                                    'message' => $replyMsg,
                                    'status' => 2,
                                    'pause' => 1,
                                    'judul' => 'API: ' . $source,
                                    'report' => 'Terkirim',
                                    'sent_at' => now(),
                                    'created_at' => now(),
                                    'updated_at' => now(),
                                ]);
                                $replySent = true;
                            } else {
                                \Illuminate\Support\Facades\DB::table($tableAntrian)->insert([
                                    'user_id' => $user->id,
                                    'device_id' => $deviceId,
                                    'phone' => $phone,
                                    'message' => $replyMsg,
                                    'status' => 1,
                                    'pause' => 1,
                                    'judul' => 'API: ' . $source,
                                    'report' => $response->message ?? 'Failed',
                                    'created_at' => now(),
                                    'updated_at' => now(),
                                ]);
                            }
                        } catch (\Exception $e) {
                            Log::error('API Incoming Lead: Failed to send auto reply: ' . $e->getMessage());
                        }
                    }
                }
            }

            return response()->json([
                'success' => true,
                'message' => 'Lead received successfully',
                'data' => [
                    'contact_id' => $contact->id,
                    'phone' => $phone,
                    'notification_sent' => $notificationSent,
                    'reply_sent' => $replySent
                ]
            ]);
            
        } catch (\Exception $e) {
            Log::error('API Incoming Lead Error: ' . $e->getMessage());
            return response()->json([
                'success' => false,
                'message' => 'Exception occurred',
                'error' => $e->getMessage()
            ], 500);
        }
    }
}
