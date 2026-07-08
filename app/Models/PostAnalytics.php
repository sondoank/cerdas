<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class PostAnalytics extends Model
{
    protected $fillable = [
        'post_id',
        'platform',
        'likes',
        'comments',
        'shares',
        'views',
        'engagement_rate',
        'fetched_at',
    ];

    protected $casts = [
        'fetched_at' => 'datetime',
        'engagement_rate' => 'decimal:2',
    ];

    public function post(): BelongsTo
    {
        return $this->belongsTo(SocialMediaPost::class, 'post_id');
    }

    /**
     * Update metrics for a post
     */
    public static function updateMetrics($postId, $platform, $metrics)
    {
        $analytics = self::updateOrCreate(
            ['post_id' => $postId, 'platform' => $platform],
            [
                'likes' => $metrics['likes'] ?? 0,
                'comments' => $metrics['comments'] ?? 0,
                'shares' => $metrics['shares'] ?? 0,
                'views' => $metrics['views'] ?? 0,
                'fetched_at' => now(),
            ]
        );

        // Calculate engagement rate
        $analytics->engagement_rate = $analytics->calculateEngagementRate();
        $analytics->save();

        return $analytics;
    }

    /**
     * Calculate engagement rate percentage
     */
    public function calculateEngagementRate()
    {
        if ($this->views == 0) {
            return 0;
        }

        $totalEngagement = $this->likes + $this->comments + $this->shares;
        return ($totalEngagement / $this->views) * 100;
    }

    /**
     * Get total engagement
     */
    public function getTotalEngagement()
    {
        return $this->likes + $this->comments + $this->shares;
    }

    /**
     * Get trending analytics for a user
     */
    public static function getTrends($userId, $days = 30)
    {
        return self::whereHas('post', function ($query) use ($userId) {
                $query->where('user_id', $userId);
            })
            ->where('fetched_at', '>=', now()->subDays($days))
            ->orderBy('fetched_at', 'desc')
            ->get();
    }

    /**
     * Get best performing posts
     */
    public static function getBestPosts($userId, $limit = 10)
    {
        return self::whereHas('post', function ($query) use ($userId) {
                $query->where('user_id', $userId);
            })
            ->orderBy('engagement_rate', 'desc')
            ->limit($limit)
            ->with('post')
            ->get();
    }

    /**
     * Get platform breakdown
     */
    public static function getPlatformBreakdown($userId)
    {
        return self::whereHas('post', function ($query) use ($userId) {
                $query->where('user_id', $userId);
            })
            ->selectRaw('platform, SUM(likes + comments + shares) as total_engagement')
            ->groupBy('platform')
            ->get();
    }
}
