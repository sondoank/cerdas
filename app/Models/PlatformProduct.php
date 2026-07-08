<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class PlatformProduct extends Model
{
    protected $fillable = [
        'user_id',
        'product_id',
        'platform_key',
        'platform_product_id',
        'platform_url',
        'platform_specific_data',
        'status',
        'published_at',
        'last_reposted_at',
        'stats',
    ];

    protected $casts = [
        'platform_specific_data' => 'array',
        'stats' => 'array',
        'published_at' => 'datetime',
        'last_reposted_at' => 'datetime',
    ];

    /**
     * Relationships
     */
    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function product(): BelongsTo
    {
        return $this->belongsTo(Product::class);
    }

    /**
     * Scopes
     */
    public function scopeForPlatform($query, string $platformKey)
    {
        return $query->where('platform_key', $platformKey);
    }

    public function scopePublished($query)
    {
        return $query->where('status', 'published');
    }

    public function scopeDraft($query)
    {
        return $query->where('status', 'draft');
    }

    /**
     * Helper Methods
     */
    public function isPublished(): bool
    {
        return $this->status === 'published';
    }

    public function isDraft(): bool
    {
        return $this->status === 'draft';
    }

    public function getViews(): int
    {
        return $this->stats['views'] ?? 0;
    }

    public function getChats(): int
    {
        return $this->stats['chats'] ?? 0;
    }

    public function incrementViews(int $count = 1): void
    {
        $stats = $this->stats ?? [];
        $stats['views'] = ($stats['views'] ?? 0) + $count;
        $this->update(['stats' => $stats]);
    }

    public function markAsPublished(string $platformProductId = null, string $platformUrl = null): void
    {
        $this->update([
            'status' => 'published',
            'published_at' => now(),
            'platform_product_id' => $platformProductId,
            'platform_url' => $platformUrl,
        ]);
    }

    public function markAsUnpublished(): void
    {
        $this->update(['status' => 'unpublished']);
    }

    public function repost(): void
    {
        $this->update(['last_reposted_at' => now()]);
    }
}
