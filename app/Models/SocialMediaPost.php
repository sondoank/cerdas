<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\SoftDeletes;

class SocialMediaPost extends Model
{
    use SoftDeletes;

    protected $fillable = [
        'user_id',
        'title',
        'content',
        'media_type',
        'media_urls',
        'platforms',
        'selected_accounts',
        'scheduled_at',
        'status',
        'posted_at',
        'platform_post_ids',
        'platform_urls',
        'analytics',
        'error_log',
        'retry_count',
        'last_retry_at',
    ];

    protected $casts = [
        'media_urls' => 'array',
        'platforms' => 'array',
        'selected_accounts' => 'array',
        'platform_post_ids' => 'array',
        'platform_urls' => 'array',
        'analytics' => 'array',
        'error_log' => 'array',
        'scheduled_at' => 'datetime',
        'posted_at' => 'datetime',
        'last_retry_at' => 'datetime',
    ];

    // Relationships
    public function user(): BelongsTo
    {
        return $this->belongsTo(\App\Models\User::class);
    }

    // Scopes
    public function scopeDraft($query)
    {
        return $query->where('status', 'draft');
    }

    public function scopeScheduled($query)
    {
        return $query->where('status', 'scheduled');
    }

    public function scopePosted($query)
    {
        return $query->where('status', 'posted');
    }

    public function scopeFailed($query)
    {
        return $query->where('status', 'failed');
    }

    public function scopePending($query)
    {
        return $query->where('status', 'scheduled')
                     ->where('scheduled_at', '<=', now());
    }

    // Helper Methods
    public function isScheduled(): bool
    {
        return $this->status === 'scheduled' && $this->scheduled_at;
    }

    public function isPosted(): bool
    {
        return $this->status === 'posted';
    }

    public function isFailed(): bool
    {
        return $this->status === 'failed';
    }

    public function canRetry(): bool
    {
        return $this->isFailed() && $this->retry_count < 3;
    }

    public function getStatusBadgeClass(): string
    {
        $classes = [
            'draft' => 'bg-secondary',
            'scheduled' => 'bg-info',
            'posting' => 'bg-warning',
            'posted' => 'bg-success',
            'failed' => 'bg-danger',
            'partial' => 'bg-warning',
        ];

        return $classes[$this->status] ?? 'bg-secondary';
    }

    public function getStatusLabel(): string
    {
        $labels = [
            'draft' => 'Draft',
            'scheduled' => 'Scheduled',
            'posting' => 'Posting...',
            'posted' => 'Posted',
            'failed' => 'Failed',
            'partial' => 'Partially Posted',
        ];

        return $labels[$this->status] ?? 'Unknown';
    }

    public function getTotalEngagement(): int
    {
        if (!$this->analytics) {
            return 0;
        }

        $total = 0;
        foreach ($this->analytics as $platform => $data) {
            $total += ($data['likes'] ?? 0) + ($data['comments'] ?? 0) + ($data['shares'] ?? 0);
        }

        return $total;
    }
}
