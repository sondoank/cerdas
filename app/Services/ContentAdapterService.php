<?php

namespace App\Services;

use App\Models\Product;
use App\Models\PlatformProfile;
use App\Models\PlatformContentCache;
use Illuminate\Support\Facades\Log;

class ContentAdapterService
{
    protected $aiService;
    
    public function __construct(AiContentService $aiService)
    {
        $this->aiService = $aiService;
    }
    
    /**
     * Adapt product content for specific platform
     */
    public function adaptContent(Product $product, string $platformKey): array
    {
        // 1. Check cache first
        $cached = $this->getCachedContent($product->id, $platformKey);
        if ($cached && $cached->isValid()) {
            Log::info("Using cached content for product {$product->id} on {$platformKey}");
            return $cached->getAdaptedContent();
        }
        
        // 2. Get platform profile
        $profile = PlatformProfile::where('platform_key', $platformKey)
            ->where('is_active', true)
            ->first();
        
        if (!$profile) {
            // Fallback to original content
            return $this->getOriginalContent($product);
        }
        
        // 3. Build AI prompt
        $prompt = $this->buildPrompt($product, $profile);
        
        // 4. Generate adapted content via AI
        try {
            $adaptedContent = $this->aiService->generateContent($prompt);
        } catch (\Exception $e) {
            Log::error("AI content generation failed: " . $e->getMessage());
            return $this->getOriginalContent($product);
        }
        
        // 5. Validate & sanitize
        $validated = $this->validateContent($adaptedContent, $profile->content_rules);
        
        // 6. Cache result
        $this->cacheContent($product->id, $platformKey, $validated);
        
        return $validated;
    }
    
    /**
     * Build AI prompt based on product and platform rules
     */
    protected function buildPrompt(Product $product, PlatformProfile $profile): string
    {
        $rules = $profile->content_rules;
        $template = $profile->ai_prompt_template ?? $this->getDefaultTemplate();
        
        $replacements = [
            '{product_name}' => $product->name,
            '{product_description}' => $product->description ?? '',
            '{short_description}' => $product->short_description ?? '',
            '{product_price}' => $product->price,
            '{platform_name}' => $profile->platform_name,
            '{platform_type}' => $profile->platform_type,
            '{tone}' => $rules['tone'] ?? 'professional',
            '{title_max}' => $rules['title_max'] ?? 100,
            '{description_max}' => $rules['description_max'] ?? 1000,
            '{description_min}' => $rules['description_min'] ?? 50,
            '{seo_focus}' => $rules['seo_focus'] ?? 'general',
            '{exclude_items}' => implode(', ', $rules['exclude'] ?? []),
        ];
        
        return str_replace(
            array_keys($replacements),
            array_values($replacements),
            $template
        );
    }
    
    /**
     * Validate and sanitize generated content
     */
    protected function validateContent(array $content, array $rules): array
    {
        $validated = [
            'title' => $content['title'] ?? '',
            'description' => $content['description'] ?? '',
            'metadata' => $content['metadata'] ?? [],
        ];
        
        // Validate title length
        if (isset($rules['title_max']) && strlen($validated['title']) > $rules['title_max']) {
            $validated['title'] = substr($validated['title'], 0, $rules['title_max']);
        }
        
        // Validate description length
        if (isset($rules['description_max']) && strlen($validated['description']) > $rules['description_max']) {
            $validated['description'] = substr($validated['description'], 0, $rules['description_max']);
        }
        
        if (isset($rules['description_min']) && strlen($validated['description']) < $rules['description_min']) {
            // Pad with original description if too short
            $validated['description'] .= "\n\n" . ($content['original_description'] ?? '');
            $validated['description'] = substr($validated['description'], 0, $rules['description_max'] ?? 5000);
        }
        
        // Remove excluded content
        if (isset($rules['exclude'])) {
            foreach ($rules['exclude'] as $exclude) {
                if ($exclude === 'url') {
                    $validated['description'] = preg_replace(
                        '/https?:\/\/[^\s]+/', 
                        '', 
                        $validated['description']
                    );
                } elseif ($exclude === 'email') {
                    $validated['description'] = preg_replace(
                        '/[a-zA-Z0-9._%+-]+@[a-zA-Z0-9.-]+\.[a-zA-Z]{2,}/', 
                        '', 
                        $validated['description']
                    );
                }
            }
        }
        
        return $validated;
    }
    
    /**
     * Get cached content if exists and valid
     */
    protected function getCachedContent(int $productId, string $platformKey): ?PlatformContentCache
    {
        return PlatformContentCache::forProduct($productId)
            ->forPlatform($platformKey)
            ->valid()
            ->first();
    }
    
    /**
     * Cache adapted content
     */
    protected function cacheContent(int $productId, string $platformKey, array $content): void
    {
        PlatformContentCache::updateOrCreate(
            [
                'product_id' => $productId,
                'platform_key' => $platformKey
            ],
            [
                'adapted_title' => $content['title'],
                'adapted_description' => $content['description'],
                'adapted_metadata' => $content['metadata'] ?? [],
                'generated_at' => now(),
                'expires_at' => now()->addHours(24)
            ]
        );
    }
    
    /**
     * Get original product content (fallback)
     */
    protected function getOriginalContent(Product $product): array
    {
        return [
            'title' => $product->name,
            'description' => $product->description ?? $product->short_description ?? '',
            'metadata' => [
                'hashtags' => $product->meta_data['hashtags'] ?? '',
            ],
        ];
    }
    
    /**
     * Get default AI prompt template
     */
    protected function getDefaultTemplate(): string
    {
        return <<<PROMPT
Generate content for posting a product to {platform_name} ({platform_type}).

Product Information:
- Name: {product_name}
- Description: {product_description}
- Price: Rp {product_price}

Platform Requirements:
- Tone: {tone}
- Title max length: {title_max} characters
- Description length: {description_min}-{description_max} characters
- SEO Focus: {seo_focus}
- Exclude: {exclude_items}

Please generate:
1. An engaging title (max {title_max} chars)
2. A compelling description ({description_min}-{description_max} chars)
3. Relevant hashtags or keywords

Return as JSON:
{
    "title": "...",
    "description": "...",
    "metadata": {
        "hashtags": "...",
        "keywords": "..."
    }
}
PROMPT;
    }
}
