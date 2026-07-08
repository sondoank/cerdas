<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;

class AutoReplyRule extends Model
{
    protected $fillable = [
        'user_id',
        'platform',
        'trigger_type',
        'trigger_value',
        'reply_template',
        'use_ai',
        'is_active',
    ];

    protected $casts = [
        'use_ai' => 'boolean',
        'is_active' => 'boolean',
    ];

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    /**
     * Check if this rule matches a comment
     */
    public function matchesComment($comment)
    {
        if (!$this->is_active) {
            return false;
        }

        switch ($this->trigger_type) {
            case 'keyword':
                return stripos($comment, $this->trigger_value) !== false;
            
            case 'sentiment':
                // Simple sentiment detection (can be enhanced with AI)
                $sentiment = $this->detectSentiment($comment);
                return $sentiment === $this->trigger_value;
            
            case 'all':
                return true;
            
            default:
                return false;
        }
    }

    /**
     * Generate reply for a comment
     */
    public function generateReply($comment, $commenterName = 'User')
    {
        if ($this->use_ai) {
            return $this->generateAIReply($comment, $commenterName);
        }

        // Use template with variable replacement
        $reply = $this->reply_template;
        $reply = str_replace('{name}', $commenterName, $reply);
        $reply = str_replace('{comment}', $comment, $reply);
        
        return $reply;
    }

    /**
     * Generate AI-powered contextual reply
     */
    private function generateAIReply($comment, $commenterName)
    {
        try {
            $apiKey = config('services.gemini.key');
            
            $prompt = "You are a friendly social media manager. Generate a helpful and engaging reply to this comment.\n\n";
            $prompt .= "Commenter: {$commenterName}\n";
            $prompt .= "Comment: {$comment}\n\n";
            $prompt .= "Context from template: {$this->reply_template}\n\n";
            $prompt .= "Generate a natural, friendly reply (max 100 words):";

            $response = Http::withHeaders([
                'Content-Type' => 'application/json',
            ])->post("https://generativelanguage.googleapis.com/v1beta/models/gemini-pro:generateContent?key={$apiKey}", [
                'contents' => [
                    [
                        'parts' => [
                            ['text' => $prompt]
                        ]
                    ]
                ]
            ]);

            if ($response->successful()) {
                $data = $response->json();
                return $data['candidates'][0]['content']['parts'][0]['text'] ?? $this->reply_template;
            }

            return $this->reply_template;
        } catch (\Exception $e) {
            Log::error('AI Reply Generation Failed: ' . $e->getMessage());
            return $this->reply_template;
        }
    }

    /**
     * Simple sentiment detection
     */
    private function detectSentiment($text)
    {
        $positive = ['bagus', 'suka', 'mantap', 'keren', 'hebat', 'good', 'great', 'love', 'amazing'];
        $negative = ['buruk', 'jelek', 'bad', 'hate', 'terrible', 'awful'];

        $text = strtolower($text);
        
        foreach ($positive as $word) {
            if (stripos($text, $word) !== false) {
                return 'positive';
            }
        }
        
        foreach ($negative as $word) {
            if (stripos($text, $word) !== false) {
                return 'negative';
            }
        }
        
        return 'neutral';
    }

    /**
     * Get active rules for a user and platform
     */
    public static function getActiveRules($userId, $platform = 'facebook')
    {
        return self::where('user_id', $userId)
            ->where('platform', $platform)
            ->where('is_active', true)
            ->orderBy('created_at', 'desc')
            ->get();
    }
}
