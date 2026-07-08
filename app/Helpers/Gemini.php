<?php

namespace App\Helpers;

use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Redis;

use Modules\SettingAi\Models\AiApiKey;

class Gemini
{
    public static function generateContent($userId, $systemText, $userText, $imageData = null, $userName = null)
    {
        Log::info("Gemini::generateContent started for user: " . $userId . " Name: " . $userName);

        // Get all active Gemini keys, prioritized by oldest usage
        $keys = AiApiKey::where('provider', 'gemini')
            ->where('is_active', true)
            ->orderBy('error_count', 'asc')
            ->orderBy('last_used_at', 'asc')
            ->get();

        Log::info("Gemini found " . $keys->count() . " active keys.");

        // Fallback to ENV key if no DB keys
        if ($keys->isEmpty()) {
            Log::info("Gemini using fallback ENV key.");
            $envKey = config('services.gemini.key');
            if ($envKey) {
                return self::attemptRequest($userId, $systemText, $userText, $imageData, $envKey, $userName);
            }
            throw new \Exception('API Key Gemini tidak ditemukan.');
        }

        $lastError = null;
        $attemptCount = 0;
        foreach ($keys as $dbKey) {
            if ($attemptCount >= 3) {
                Log::warning("Gemini max fallback attempts (3) reached. Aborting to prevent timeout.");
                break;
            }
            $attemptCount++;
            try {
                Log::info("Gemini attempting key ID: " . $dbKey->id);
                // Update last_used_at to maintain rotation
                $dbKey->update([
                    'last_used_at' => now(),
                    'usage_count' => ($dbKey->usage_count ?? 0) + 1
                ]);

                $response = self::attemptRequest($userId, $systemText, $userText, $imageData, $dbKey->api_key, $userName);
                
                // If successful, reset error_count
                if ($dbKey->error_count > 0) {
                    $dbKey->update(['error_count' => 0]);
                }

                Log::info("Gemini success with key ID: " . $dbKey->id);
                return $response;
            } catch (\Exception $e) {
                $lastError = $e->getMessage();
                Log::warning("Gemini Key ID {$dbKey->id} failed: " . $lastError);
                
                // Increment error count on DB
                $dbKey->increment('error_count');

                // Try the next key
                continue;
            }
        }

        throw new \Exception($lastError ?: 'Maaf, semua mesin AI sedang sibuk. Silakan coba lagi nanti.');
    }

    private static function attemptRequest($userId, $systemText, $userText, $imageData, $apiKey, $userName = null)
    {
        $model = 'gemini-flash-latest'; 
        $url = "https://generativelanguage.googleapis.com/v1beta/models/{$model}:generateContent?key=" . $apiKey;

        // Ambil sesi chat yang ada dari Redis
        $existingSession = Redis::get('chat_session_gemini_' . $userId);
        $history = $existingSession ? json_decode($existingSession, true) : [];

        // Format history untuk Gemini API
        $contents = [];
        foreach ($history as $msg) {
            $contents[] = [
                'role' => $msg['role'] === 'user' ? 'user' : 'model',
                'parts' => [['text' => $msg['content'] ?? '']]
            ];
        }

        // Siapkan part untuk pesan user saat ini
        $userParts = [];
        
        if (!empty($userText)) {
            $userParts[] = ['text' => $userText];
        }

        // Jika ada media (gambar/audio), tambahkan sebagai part
        if ($imageData) {
            $mimeType = "image/jpeg"; // Default
            $base64Data = $imageData;

            if (strpos($imageData, 'data:') === 0 && strpos($imageData, ',') !== false) {
                $commaPos = strpos($imageData, ',');
                $mimeTypePart = substr($imageData, 5, $commaPos - 5); 
                $mimeType = explode(';', $mimeTypePart)[0];
                $base64Data = substr($imageData, $commaPos + 1);
            } else {
                // Detect mime type manually from base64 signature
                $header = substr($imageData, 0, 16);
                if (strpos($header, 'iVBORw0KGgo') === 0) $mimeType = "image/png";
                else if (strpos($header, '/9j/') === 0) $mimeType = "image/jpeg";
                else if (strpos($header, 'R0lGOD') === 0) $mimeType = "image/gif";
                else if (strpos($header, 'UklGR') === 0) $mimeType = "image/webp";
            }

            // Final sanitize
            $base64Data = preg_replace('/[^A-Za-z0-9\+\/\=]/', '', $base64Data);
            
            Log::info("Gemini Sending Media: " . $mimeType . " | size: " . strlen($base64Data));

            $userParts[] = [
                'inline_data' => [
                    'mime_type' => $mimeType,
                    'data' => $base64Data
                ]
            ];
        }

        // Jika kosong sama sekali (fail-safe)
        if (empty($userParts)) {
            $userParts[] = ['text' => 'Halo'];
        }

        // Tambahkan chat sekarang
        $contents[] = [
            'role' => 'user',
            'parts' => $userParts
        ];

        // ======== GLOBAL CORE PROMPT ========
        $currentTime = now()->timezone('Asia/Jakarta')->format('H:i');
        $currentDate = now()->timezone('Asia/Jakarta')->translatedFormat('l, d F Y');
        
        $globalRules = "
--- ATURAN GLOBAL SISTEM (WAJIB DIPATUHI) ---
WAKTU SEKARANG: $currentDate, pukul $currentTime WIB.

1. NATURALNESS & LANGUAGE: Berbicaralah secara alami. SESUAIKAN BAHASA dengan user.
2. WHATSAPP STYLE: Gunakan format yang enak dibaca di HP (Bullet points, Bold).
3. ANTI-HALUSINASI: Jika informasi tidak ada, arahkan ke Admin (081228060666).
4. BREVITY (SINGKAT): Santai dan ramah.
5. ANALISA MULTIMEDIA: Analisa semua foto/audio/video secara detail.
6. IDENTITAS: Gunakan identitas yang diberikan di instruksi khusus (jika ada).
7. KENALI USER: Lawan bicara Anda (push name WhatsApp) adalah '$userName'. Sebut namanya jika terasa natural.
";

        $userInstruction = $systemText ?: "Anda adalah asisten AI yang ramah.";
        $finalInstruction = $userInstruction . "\n\n" . $globalRules;

        if ($imageData) {
            $finalInstruction .= "\n\nHARAP ANALISA MEDIA: Pengguna mengirimkan file foto/media. Berikan analisa detail terhadap konten di dalamnya.";
        }

        $data = [
            "contents" => $contents,
            "system_instruction" => [
                "parts" => [
                    ["text" => $finalInstruction]
                ]
            ],
            "generationConfig" => [
                "temperature" => 0.7,
                "maxOutputTokens" => 8192,
            ]
        ];

        $response = Http::timeout(60)->withHeaders(['Content-Type' => 'application/json'])->post($url, $data);
        $result = $response->json();

        if (!isset($result['candidates'][0]['content']['parts'][0]['text'])) {
            $errorMsg = $result['error']['message'] ?? 'Unknown Error';
            throw new \Exception($response->status() . ": " . $errorMsg);
        }

        $botResponse = $result['candidates'][0]['content']['parts'][0]['text'];

        // Update history
        $history[] = ['role' => 'user', 'content' => $userText . ($imageData ? " [Kirim Media]" : "")];
        $history[] = ['role' => 'model', 'content' => $botResponse];

        if (count($history) > 20) {
            $history = array_slice($history, -20);
        }
        Redis::setex('chat_session_gemini_' . $userId, 900, json_encode($history));

        return [
            'choices' => [['message' => ['content' => $botResponse]]],
            'usage' => [
                'prompt_tokens' => $result['usageMetadata']['promptTokenCount'] ?? 0,
                'completion_tokens' => $result['usageMetadata']['candidatesTokenCount'] ?? 0,
                'total_tokens' => $result['usageMetadata']['totalTokenCount'] ?? 0,
            ],
            'model' => 'AiWhat-V2'
        ];
    }
}
