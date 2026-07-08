<?php

namespace Modules\Integration\Http\Controllers;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Modules\Integration\Models\DeveloperApiKey;
use App\Helpers\Gemini;
use App\Helpers\OpenAIRequest;
use App\Models\Device;
use App\Models\SettingAI;
use App\Models\User;
use Modules\AiDataSource\Models\AiDataSource;

class AiApiController extends Controller
{
    public function chat(Request $request)
    {
        $apiKeyHeader = $request->header('X-API-KEY');
        if (!$apiKeyHeader) {
            return response()->json(['error' => 'API Key is required in X-API-KEY header'], 401);
        }

        $devKey = DeveloperApiKey::where('api_key', $apiKeyHeader)->where('is_active', true)->first();
        if (!$devKey) {
            return response()->json(['error' => 'Invalid or inactive API Key'], 401);
        }

        $request->validate([
            'message' => 'required|string',
            'phone' => 'required|string', // unique identifier for the conversation session
            'push_name' => 'nullable|string',
            'device_id' => 'required|integer', // Which device's AI settings to use
        ]);

        $user = User::find($devKey->user_id);
        $device = Device::where('id', $request->device_id)->where('user_id', $user->id)->first();
        
        if (!$device) {
            return response()->json(['error' => 'Device not found or not owned by user'], 404);
        }

        $settingAi = SettingAI::where('id', $device->setting_ai_id)->first();
        if (!$settingAi) {
            return response()->json(['error' => 'AI Settings not found for this device'], 404);
        }

        // Logic similar to ProcessAiResponseJob
        $tier = $user->produk ?? 'Personal';
        $isPremium = in_array($tier, ['Office', 'Corporate']) || $user->role_id == 1;
        $dataSources = ($isPremium && $user->ads_active) ? AiDataSource::where('user_id', $user->id)->where('is_active', true)->get() : collect();

        $hasPaidDataSources = $dataSources->isNotEmpty();
        $systemPrompt = $settingAi->prompt_ai;

        if ($dataSources->isNotEmpty()) {
            foreach ($dataSources as $ds) {
                if ($ds->business_context) $systemPrompt .= "\n\nBisnis (" . $ds->title . "): " . $ds->business_context;
                $systemPrompt .= "\n\nData dari " . $ds->title . ":\n" . $ds->getContextText();
            }
        }

        $fullText = $request->message;
        $phone = $request->phone;
        $pushName = $request->push_name ?? 'User';

        try {
            if ($hasPaidDataSources) {
                $aiResponse = Gemini::generateContent($phone . '-api-' . $device->id, $systemPrompt, $fullText, null, $pushName);
            } else {
                $aiResponse = OpenAIRequest::sendChatRequest($phone . '-api-' . $device->id, $systemPrompt, $fullText, $user->id, null, $pushName);
            }

            $message = $aiResponse['choices'][0]['message']['content'] ?? null;
            
            if ($message) {
                // Remove flags like [LEAD_CAPTURE] (Robust Regex)
                $message = preg_replace('/\[LEAD_CAPTURE\]/i', '', $message);
                $message = trim(str_replace(['\\n', '**'], ["\n", "*"], $message));
            }

            // Update last used
            $devKey->update(['last_used_at' => now()]);

            return response()->json([
                'status' => 'success',
                'reply' => $message,
                'provider' => $hasPaidDataSources ? 'gemini' : 'openai'
            ]);

        } catch (\Exception $e) {
            return response()->json(['status' => 'error', 'message' => $e->getMessage()], 500);
        }
    }
}
