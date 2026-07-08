<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class PlatformContentCache extends Model
{
    use HasFactory;

    protected $table = 'platform_content_cache';

    protected $fillable = [
        'product_id',
        'platform_key',
        'adapted_title',
        'adapted_description',
        'adapted_metadata',
        'generated_at',
        'expires_at',
    ];

    protected $casts = [
        'adapted_metadata' => 'array',
        'generated_at' => 'datetime',
        'expires_at' => 'datetime',
    ];

    /**
     * Relationship: Product
     */
    public function product()
    {
        return $this->belongsTo(Product::class);
    }

    /**
     * Relationship: Platform Profile
     */
    public function platformProfile()
    {
        return $this->belongsTo(PlatformProfile::class, 'platform_key', 'platform_key');
    }

    /**
     * Check if cache is expired
     */
    public function isExpired(): bool
    {
        if (!$this->expires_at) {
            return false;
        }
        
        return $this->expires_at->isPast();
    }

    /**
     * Check if cache is still valid
     */
    public function isValid(): bool
    {
        return !$this->isExpired();
    }

    /**
     * Get full adapted content as array
     */
    public function getAdaptedContent(): array
    {
        return [
            'title' => $this->adapted_title,
            'description' => $this->adapted_description,
            'metadata' => $this->adapted_metadata ?? [],
        ];
    }

    /**
     * Scope: Only valid (non-expired) cache
     */
    public function scopeValid($query)
    {
        return $query->where(function ($q) {
            $q->whereNull('expires_at')
              ->orWhere('expires_at', '>', now());
        });
    }

    /**
     * Scope: Filter by product
     */
    public function scopeForProduct($query, int $productId)
    {
        return $query->where('product_id', $productId);
    }

    /**
     * Scope: Filter by platform
     */
    public function scopeForPlatform($query, string $platformKey)
    {
        return $query->where('platform_key', $platformKey);
    }
}
