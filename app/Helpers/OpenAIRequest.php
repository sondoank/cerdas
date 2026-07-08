<?php

namespace App\Helpers;

use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Redis;
use Modules\AiDataSource\Models\AiDataSource;
use Modules\SettingAi\Models\AiApiKey;

class OpenAIRequest
{
    public static function sendChatRequest($userId, $systemText, $userText, $actualUserId = null, $imageData = null, $userName = null)
    {
        // Get active OpenAI keys from DB
        $keys = AiApiKey::where('provider', 'openai')
            ->where('is_active', true)
            ->orderBy('error_count', 'asc')
            ->orderBy('last_used_at', 'asc')
            ->get();

        if ($keys->isEmpty()) {
            // Fallback to config if no DB keys
            $apiKey = config('services.openai.key');
            if (!$apiKey) {
                throw new \Exception('API Key OpenAI tidak ditemukan.');
            }
            return self::attemptRequest($userId, $systemText, $userText, $apiKey, $userName, $actualUserId);
        }

        $lastError = null;
        foreach ($keys as $dbKey) {
            try {
                // Update rotation info
                $dbKey->update([
                    'last_used_at' => now(),
                    'usage_count' => ($dbKey->usage_count ?? 0) + 1
                ]);

                $response = self::attemptRequest($userId, $systemText, $userText, $dbKey->api_key, $userName, $actualUserId);
                
                if ($dbKey->error_count > 0) {
                    $dbKey->update(['error_count' => 0]);
                }

                return $response;
            } catch (\Exception $e) {
                $lastError = $e->getMessage();
                $dbKey->increment('error_count');
                continue;
            }
        }

        throw new \Exception($lastError ?: 'Maaf, mesin AI Percakapan sedang sibuk.');
    }

    private static function attemptRequest($userId, $systemText, $userText, $apiKey, $userName = null, $actualUserId = null)
    {
        $model = 'gpt-4o-mini';

        // ======== GLOBAL CORE PROMPT ========
        $currentTime = now()->timezone('Asia/Jakarta')->format('H:i');
        $currentDate = now()->timezone('Asia/Jakarta')->translatedFormat('l, d F Y');
        $globalRules = "
--- ATURAN GLOBAL SISTEM (WAJIB DIPATUHI) ---
WAKTU SEKARANG: $currentDate, pukul $currentTime WIB.
1. NATURALNESS: Berbicaralah alami & ramah.
2. WHATSAPP STYLE: Gunakan Bullet Points & Bold pada poin penting.
3. ANTI-HALUSINASI: Jujur jika tidak tahu, arahkan ke Admin (081228060666).
4. IDENTITAS: Anda adalah 'AiWhat-Standard Engine'. JANGAN sebut OpenAI/Google.
5. SINGKAT: Jika user chat pendek, balas pendek (1-2 kalimat).
6. KENALI USER: Lawan bicara Anda bernama '$userName'. Sapa dia dengan akrab.
";
        $enhancedSystemText = $systemText . "\n\n" . $globalRules;

        Log::info("Using OpenAI for user " . ($actualUserId ?? 'Unknown'));
        
        $existingSession = Redis::get('chat_session_' . $userId);
        $messages = $existingSession ? json_decode($existingSession, true) : [];

        if (empty($messages)) {
            $messages[] = [
                'role' => 'system',
                'content' => [['type' => 'text', 'text' => $enhancedSystemText]]
            ];
        }

        $messages[] = [
            'role' => 'user',
            'content' => [['type' => 'text', 'text' => $userText]]
        ];

        $response = Http::withHeaders([
            'Content-Type' => 'application/json',
            'Authorization' => 'Bearer ' . $apiKey,
        ])->post('https://api.openai.com/v1/chat/completions', [
            'model' => $model,
            'messages' => $messages,
            'response_format' => ['type' => 'text'],
            'temperature' => 1,
            'max_tokens' => 2048,
        ]);

        $result = $response->json();
        
        if (!isset($result['choices'])) {
            throw new \Exception('OpenAI Error: ' . ($result['error']['message'] ?? 'Unknown'));
        }

        $botResponse = $result['choices'][0]['message']['content'];

        $messages[] = [
            'role' => 'assistant',
            'content' => [['type' => 'text', 'text' => $botResponse]]
        ];

        Redis::setex('chat_session_' . $userId, 900, json_encode($messages));

        return [
            'choices' => [['message' => ['content' => $botResponse]]],
            'usage' => [
                'prompt_tokens' => $result['usage']['prompt_tokens'] ?? 0,
                'completion_tokens' => $result['usage']['completion_tokens'] ?? 0,
                'total_tokens' => $result['usage']['total_tokens'] ?? 0,
            ],
            'model' => 'AiWhat-Standard'
        ];
    }
}
