<?php

namespace Modules\Whatsapp\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use App\Models\User;
use Modules\Device\Models\Device;
use App\Helpers\NewWa;
use App\Helpers\MyFunction;
use Illuminate\Support\Facades\Log;
use App\Models\Chat;

class MessageController extends Controller
{
    public function sendTemplate(Request $request)
    {
        // 1. Validate Input
        $request->validate([
            'token' => 'required',
            'to' => 'required',
            'template' => 'required|string',
            'data' => 'nullable|array',
            'url' => 'nullable|url'
        ]);

        $token = $request->token;
        $phone = MyFunction::phone_format($request->to);
        $templateName = $request->template;
        $bodyData = $request->data ?? [];
        $imageUrl = $request->url;

        // 2. Lookup Device
        $device = Device::where('id', $token)->first();

        if (!$device) {
            return response()->json([
                'success' => false,
                'message' => 'Device not found or invalid token'
            ], 404);
        }

        if ($device->provider !== 'official') {
            return response()->json([
                'success' => false,
                'message' => 'Device is not an official WhatsApp device. Only official devices can send Meta templates.'
            ], 400);
        }

        // 3. Lookup Template from Database to get Language Code
        $templateData = DB::table('meta_templates')
            ->where('waba_id', $device->meta_waba_id)
            ->where('name', $templateName)
            ->first();

        $templateLang = 'id'; // default
        if ($templateData && $templateData->language) {
            $templateLang = $templateData->language;
        } else {
            // Check if user passed language in request
            $templateLang = $request->language ?? 'id';
        }

        // 4. Build Components
        $templateComponents = [];

        // 4a. Header Component (if URL exists)
        if ($imageUrl) {
            $templateComponents[] = [
                'type' => 'header',
                'parameters' => [
                    [
                        'type' => 'image',
                        'image' => [
                            'link' => $imageUrl
                        ]
                    ]
                ]
            ];
        }

        // 4b. Body Component
        if (!empty($bodyData)) {
            $bodyParams = [];
            foreach ($bodyData as $param) {
                $bodyParams[] = [
                    'type' => 'text',
                    'text' => (string) $param
                ];
            }
            
            $templateComponents[] = [
                'type' => 'body',
                'parameters' => $bodyParams
            ];
        }

        // 5. Construct Payload for NewWa::send
        $data = [
            'device_id' => $device->id,
            'token' => $device->id,
            'phone' => $phone,
            'type' => 'template',
            'template' => [
                'name' => $templateName,
                'language' => ['code' => $templateLang],
                'components' => $templateComponents,
            ],
        ];

        // 6. Send
        try {
            $json = NewWa::send($data);
            $result = json_decode($json, true);

            if (isset($result['status']) && $result['status'] === true) {
                Log::info('API: Official WA template sent', ['phone' => $phone, 'template' => $templateName]);
                
                // Save Sent Template to Chat Log
                $tableName = "zu{$device->user_id}_responses";
                $messageId = $result['data']['messages'][0]['id'] ?? null;
                // Format the message nicely based on template structure if available
                $messageBody = "Template: " . $templateName; // Default fallback
                if ($templateData && $templateData->components) {
                    $comps = json_decode($templateData->components, true);
                    $fullText = "";
                    if ($imageUrl) {
                        $fullText .= "[Image Header: $imageUrl]\n\n";
                    }
                    
                    foreach ($comps as $c) {
                        if ($c['type'] === 'HEADER' && isset($c['format']) && $c['format'] === 'TEXT' && isset($c['text'])) {
                            $fullText .= "*" . $c['text'] . "*\n\n";
                        }
                        if ($c['type'] === 'BODY' && isset($c['text'])) {
                            $bodyText = $c['text'];
                            // Replace {{1}}, {{2}} etc with actual data
                            if (!empty($bodyData)) {
                                foreach ($bodyData as $index => $val) {
                                    $placeholder = "{{" . ($index + 1) . "}}";
                                    $bodyText = str_replace($placeholder, $val, $bodyText);
                                }
                            }
                            $fullText .= $bodyText . "\n\n";
                        }
                        if ($c['type'] === 'FOOTER' && isset($c['text'])) {
                            $fullText .= "_" . $c['text'] . "_";
                        }
                    }
                    
                    if (!empty(trim($fullText))) {
                        $messageBody = trim($fullText);
                    } else if (!empty($bodyData)) {
                        $messageBody .= "\n\nData: " . implode(', ', $bodyData);
                    }
                } else if (!empty($bodyData)) {
                    $messageBody .= "\n\nData: " . implode(', ', $bodyData);
                }
                
                if (\Illuminate\Support\Facades\Schema::hasTable($tableName)) {
                    Chat::init($tableName);
                    $chat = new Chat();
                    $chat->setTable($tableName);
                    $chat->create([
                        'token' => $device->id, 
                        'phone' => $phone, 
                        'name' => $phone, 
                        'message' => $messageBody, 
                        'from_me' => 'Y', 
                        'json' => json_encode(['api_template_send' => true, 'api_response' => $result]),
                        'message_id' => $messageId,
                        'status' => $messageId ? 'sent' : null,
                        'created_at' => now(), 
                        'ai' => 0
                    ]);
                    
                    // Trigger Event for Real-time UI update
                    event(new \App\Events\ChatUpdated([
                        'user_id' => $device->user_id,
                        'phone' => $phone
                    ]));
                }
                
                return response()->json([
                    'success' => true,
                    'message' => 'Template message sent successfully',
                    'data' => $result
                ]);
            } else {
                Log::warning('API: Official WA template failed', [
                    'phone' => $phone,
                    'error' => $result['error'] ?? $result['message'] ?? 'Unknown error'
                ]);
                return response()->json([
                    'success' => false,
                    'message' => 'Failed to send template message',
                    'error' => $result['error'] ?? $result['message'] ?? 'Unknown error'
                ], 500);
            }
        } catch (\Exception $e) {
            Log::error('API: Official WA template exception: ' . $e->getMessage());
            return response()->json([
                'success' => false,
                'message' => 'Exception occurred while sending',
                'error' => $e->getMessage()
            ], 500);
        }
    }
}
