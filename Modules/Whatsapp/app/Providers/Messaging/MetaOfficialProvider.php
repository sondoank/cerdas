<?php

namespace Modules\Whatsapp\Providers\Messaging;

use Modules\Whatsapp\Interfaces\MessagingProviderInterface;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Http;
use Modules\Device\Models\Device;

class MetaOfficialProvider implements MessagingProviderInterface
{
    public function getName(): string
    {
        return 'official';
    }

    public function send(array $data)
    {
        $device = Device::find($data['device_id'] ?? $data['token']);
        
        if (!$device || !$device->meta_access_token || !$device->meta_phone_number_id) {
            return json_encode(['status' => false, 'message' => 'Meta credentials missing']);
        }

        $url = "https://graph.facebook.com/v19.0/{$device->meta_phone_number_id}/messages";

        $ch = curl_init($url);
        curl_setopt($ch, CURLOPT_POST, 1);
        curl_setopt($ch, CURLOPT_POSTFIELDS, json_encode($this->buildPayload($data)));
        curl_setopt($ch, CURLOPT_HTTPHEADER, [
            'Content-Type: application/json',
            'Authorization: Bearer ' . $device->meta_access_token
        ]);
        curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
        $result = curl_exec($ch);
        $httpCode = curl_getinfo($ch, CURLINFO_HTTP_CODE);
        curl_close($ch);

        $responseData = json_decode($result, true);

        if ($httpCode >= 200 && $httpCode < 300) {
            Log::info('Meta API Success', [
                'recipient' => $data['phone'],
                'message_id' => $responseData['messages'][0]['id'] ?? null,
                'response' => $responseData
            ]);
            return json_encode([
                'status' => true,
                'message' => 'Success',
                'data' => $responseData
            ]);
        }

        Log::error('Meta API Error', ['response' => $responseData, 'data' => $data, 'http_code' => $httpCode]);
        return json_encode([
            'status' => false,
            'message' => 'Meta API Error',
            'error' => $responseData
        ]);
    }

    /**
     * Build Meta Cloud API payload based on data type
     */
    protected function buildPayload(array $data)
    {
        $payload = [
            'messaging_product' => 'whatsapp',
            'recipient_type' => 'individual',
            'to' => '+' . ltrim($data['phone'], '+'),
        ];

        // Detect Type
        $type = $data['type'] ?? 'text';

        // 1. Image
        if ($type === 'image' || isset($data['image'])) {
            $imageUrl = $data['image'] ?? $data['url'] ?? null;
            $payload['type'] = 'image';
            $payload['image'] = [
                'link' => $imageUrl,
                'caption' => $data['message'] ?? ($data['caption'] ?? '')
            ];
        } 
        // 2. Interactive (Buttons/Lists)
        elseif ($type === 'interactive') {
            $payload['type'] = 'interactive';
            $payload['interactive'] = $data['interactive'];
        }
        // 3. Template
        elseif ($type === 'template') {
            $payload['type'] = 'template';
            $payload['template'] = $data['template'];
        }
        // 4. Default: Text
        else {
            $payload['type'] = 'text';
            $payload['text'] = [
                'body' => $data['message'] ?? ''
            ];
        }

        return $payload;
    }

    public function start(array $data)
    {
        // Meta doesn't need "start". Connection is always alive via API.
        return json_encode(['status' => true, 'message' => 'Official connection is active']);
    }

    public function logout(array $data)
    {
        // Meta logout is just removing the token from our DB.
        return json_encode(['status' => true, 'message' => 'Token deactivated']);
    }

    public function typing(array $data)
    {
        // Meta Cloud API doesn't support 'composing' indicator in the same way as automation.
        // We can optionally implement 'mark as read' here if a message_id is provided.
        return json_encode(['status' => true]);
    }
}
