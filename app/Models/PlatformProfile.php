<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class PlatformProfile extends Model
{
    use HasFactory;

    protected $fillable = [
        'platform_key',
        'platform_name',
        'platform_type',
        'integration_method',
        'is_active',
        'content_rules',
        'field_mapping',
        'category_mapping',
        'ai_prompt_template',
        'api_config',
    ];

    protected $casts = [
        'is_active' => 'boolean',
        'content_rules' => 'array',
        'field_mapping' => 'array',
        'category_mapping' => 'array',
        'api_config' => 'array',
    ];

    /**
     * Get content cache entries for this platform
     */
    public function contentCache()
    {
        return $this->hasMany(PlatformContentCache::class, 'platform_key', 'platform_key');
    }

    /**
     * Check if platform uses extension-based integration
     */
    public function usesExtension(): bool
    {
        return in_array($this->integration_method, ['extension', 'hybrid']);
    }

    /**
     * Check if platform uses API-based integration
     */
    public function usesAPI(): bool
    {
        return in_array($this->integration_method, ['api', 'hybrid']);
    }

    /**
     * Get field selector for a specific field name
     */
    public function getFieldSelector(string $fieldName): ?array
    {
        return $this->field_mapping[$fieldName] ?? null;
    }

    /**
     * Get category mapping for a product category
     */
    public function getCategoryMapping(string $productCategory): ?array
    {
        return $this->category_mapping[$productCategory] ?? null;
    }

    /**
     * Scope: Only active platforms
     */
    public function scopeActive($query)
    {
        return $query->where('is_active', true);
    }

    /**
     * Scope: Filter by integration method
     */
    public function scopeByIntegrationMethod($query, string $method)
    {
        return $query->where('integration_method', $method);
    }

    /**
     * Scope: Filter by platform type
     */
    public function scopeByType($query, string $type)
    {
        return $query->where('platform_type', $type);
    }
}
