<?php

namespace App\Services\SocialMedia;

use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;
use App\Models\SocialMediaAccount;
use App\Models\SocialMediaPost;

class TelegramService
{
    protected $apiUrl = 'https://api.telegram.org/bot';

    /**
     * Validate Telegram bot token
     */
    public function validateToken(string $token): array
    {
        try {
            $response = Http::get("{$this->apiUrl}{$token}/getMe");

            if ($response->successful() && $response->json('ok')) {
                return [
                    'valid' => true,
                    'bot_info' => $response->json('result'),
                ];
            }

            return [
                'valid' => false,
                'error' => $response->json('description') ?? 'Invalid token',
            ];
        } catch (\Exception $e) {
            Log::error('Telegram token validation failed', [
                'error' => $e->getMessage(),
            ]);

            return [
                'valid' => false,
                'error' => 'Failed to validate token: ' . $e->getMessage(),
            ];
        }
    }

    /**
     * Get chat information (for channel name/title)
     */
    public function getChatInfo(string $token, string $chatId): ?array
    {
        try {
            $response = Http::post("{$this->apiUrl}{$token}/getChat", [
                'chat_id' => $chatId,
            ]);

            if ($response->successful() && $response->json('ok')) {
                return $response->json('result');
            }

            return null;
        } catch (\Exception $e) {
            Log::error('Telegram getChat failed', [
                'chat_id' => $chatId,
                'error' => $e->getMessage(),
            ]);

            return null;
        }
    }
    
    /**
     * Download chat photo and return local URL
     */
    public function downloadChatPhoto(string $token, array $photoData): ?string
    {
        try {
            $fileId = $photoData['small_file_id'] ?? null;
            if (!$fileId) return null;

            // Get file path from Telegram
            $response = Http::get("{$this->apiUrl}{$token}/getFile", [
                'file_id' => $fileId,
            ]);

            if (!$response->successful() || !$response->json('ok')) return null;

            $telegramFilePath = $response->json('result.file_path');
            $downloadUrl = "https://api.telegram.org/file/bot{$token}/{$telegramFilePath}";

            // Download file content
            $fileContent = Http::get($downloadUrl)->body();
            if (empty($fileContent)) return null;

            // Save locally
            $extension = pathinfo($telegramFilePath, PATHINFO_EXTENSION) ?: 'jpg';
            $localName = 'telegram_profile_' . md5($fileId) . '.' . $extension;
            $savePath = 'social_media/profiles/' . $localName;

            \Illuminate\Support\Facades\Storage::disk('public')->put($savePath, $fileContent);

            return \Illuminate\Support\Facades\Storage::url($savePath);
        } catch (\Exception $e) {
            Log::error('Telegram download photo failed', [
                'error' => $e->getMessage(),
            ]);
            return null;
        }
    }

    /**
     * Get bot information
     */
    public function getBotInfo(string $token): ?array
    {
        $validation = $this->validateToken($token);

        if ($validation['valid']) {
            return $validation['bot_info'];
        }

        return null;
    }

    /**
     * Send text message to a chat
     */
    public function sendMessage(string $token, string $chatId, string $text): array
    {
        try {
            $response = Http::post("{$this->apiUrl}{$token}/sendMessage", [
                'chat_id' => $chatId,
                'text' => $text,
                'parse_mode' => 'HTML',
            ]);

            if ($response->successful() && $response->json('ok')) {
                return [
                    'success' => true,
                    'message_id' => $response->json('result.message_id'),
                    'data' => $response->json('result'),
                ];
            }

            throw new \Exception($response->json('description') ?? 'Failed to send message');
        } catch (\Exception $e) {
            Log::error('Telegram send message failed', [
                'chat_id' => $chatId,
                'error' => $e->getMessage(),
            ]);

            throw $e;
        }
    }

    /**
     * Send photo to a chat
     */
    public function sendPhoto(string $token, string $chatId, string $photoUrl, ?string $caption = null): array
    {
        try {
            $params = [
                'chat_id' => $chatId,
                'photo' => $photoUrl,
                'parse_mode' => 'HTML',
            ];

            if ($caption) {
                $params['caption'] = $caption;
            }

            $response = Http::timeout(120)->post("{$this->apiUrl}{$token}/sendPhoto", $params);

            if ($response->successful() && $response->json('ok')) {
                return [
                    'success' => true,
                    'message_id' => $response->json('result.message_id'),
                    'data' => $response->json('result'),
                ];
            }

            throw new \Exception($response->json('description') ?? 'Failed to send photo');
        } catch (\Exception $e) {
            Log::error('Telegram send photo failed', [
                'chat_id' => $chatId,
                'photo_url' => $photoUrl,
                'error' => $e->getMessage(),
            ]);

            throw $e;
        }
    }

    /**
     * Send video to a chat
     */
    public function sendVideo(string $token, string $chatId, string $videoUrl, ?string $caption = null): array
    {
        try {
            $params = [
                'chat_id' => $chatId,
                'video' => $videoUrl,
                'parse_mode' => 'HTML',
            ];

            if ($caption) {
                $params['caption'] = $caption;
            }

            $response = Http::timeout(300)->post("{$this->apiUrl}{$token}/sendVideo", $params);

            if ($response->successful() && $response->json('ok')) {
                return [
                    'success' => true,
                    'message_id' => $response->json('result.message_id'),
                    'data' => $response->json('result'),
                ];
            }

            throw new \Exception($response->json('description') ?? 'Failed to send video');
        } catch (\Exception $e) {
            Log::error('Telegram send video failed', [
                'chat_id' => $chatId,
                'video_url' => $videoUrl,
                'error' => $e->getMessage(),
            ]);

            throw $e;
        }
    }

    /**
     * Post to Telegram channel/group
     */
    public function postToChannel(SocialMediaAccount $account, SocialMediaPost $post): array
    {
        $token = $account->bot_token;
        $chatId = $account->account_id; // This should be the channel/group ID (e.g., @channelname or -100123456789)

        try {
            $result = null;

            switch ($post->media_type) {
                case 'image':
                    if (!empty($post->media_urls)) {
                        $result = $this->sendPhoto($token, $chatId, $post->media_urls[0], $post->content);
                    } else {
                        $result = $this->sendMessage($token, $chatId, $post->content);
                    }
                    break;

                case 'video':
                    if (!empty($post->media_urls)) {
                        $result = $this->sendVideo($token, $chatId, $post->media_urls[0], $post->content);
                    } else {
                        $result = $this->sendMessage($token, $chatId, $post->content);
                    }
                    break;

                case 'text':
                default:
                    $result = $this->sendMessage($token, $chatId, $post->content);
                    break;
            }

            if ($result && $result['success']) {
                return [
                    'success' => true,
                    'platform_post_id' => $result['message_id'],
                    'platform_url' => $this->getMessageUrl($chatId, $result['message_id']),
                ];
            }

            throw new \Exception('Failed to post to Telegram');
        } catch (\Exception $e) {
            Log::error('Telegram post failed', [
                'account_id' => $account->id,
                'post_id' => $post->id,
                'error' => $e->getMessage(),
            ]);

            throw $e;
        }
    }

    /**
     * Get message URL
     */
    protected function getMessageUrl(string $chatId, int $messageId): string
    {
        // For public channels: https://t.me/channelname/123
        // For private groups: Not accessible via URL
        if (str_starts_with($chatId, '@')) {
            $channelName = ltrim($chatId, '@');
            return "https://t.me/{$channelName}/{$messageId}";
        }

        return "telegram://message?chat_id={$chatId}&message_id={$messageId}";
    }

    /**
     * Set webhook for receiving updates (for future auto-reply feature)
     */
    public function setWebhook(string $token, string $webhookUrl): array
    {
        try {
            $response = Http::post("{$this->apiUrl}{$token}/setWebhook", [
                'url' => $webhookUrl,
            ]);

            if ($response->successful() && $response->json('ok')) {
                return [
                    'success' => true,
                    'description' => $response->json('description'),
                ];
            }

            throw new \Exception($response->json('description') ?? 'Failed to set webhook');
        } catch (\Exception $e) {
            Log::error('Telegram set webhook failed', [
                'webhook_url' => $webhookUrl,
                'error' => $e->getMessage(),
            ]);

            throw $e;
        }
    }
}
