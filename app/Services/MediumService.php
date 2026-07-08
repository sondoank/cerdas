<?php

namespace App\Services;

use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;
use App\Models\SeoProduct;
use Exception;

class MediumService
{
    protected $apiToken;
    protected $baseUrl = 'https://api.medium.com/v1';
    protected $connection;

    public function __construct($connection = null)
    {
        if ($connection instanceof \App\Models\MediumConnection) {
            $this->connection = $connection;
            $this->apiToken = $connection->api_token;
        } else {
            $this->apiToken = env('MEDIUM_API_TOKEN');
        }
    }

    /**
     * Test connection with a token
     */
    public function testConnection($token = null): array
    {
        $oldToken = $this->apiToken;
        if ($token) {
            $this->apiToken = $token;
        }

        $result = $this->getUserId();
        
        // Restore token
        $this->apiToken = $oldToken;

        return $result;
    }

    /**
     * Get authentication headers for API requests
     */
    private function getHeaders(): array
    {
        return [
            'Authorization' => 'Bearer ' . $this->apiToken,
            'Content-Type' => 'application/json',
            'Accept' => 'application/json',
            'Accept-Charset' => 'utf-8'
        ];
    }

    /**
     * Get authenticated user's ID
     * 
     * @return array ['success' => bool, 'user_id' => string, 'username' => string]
     */
    public function getUserId(): array
    {
        try {
            Log::info('Medium API: Getting user ID');

            $response = Http::withHeaders($this->getHeaders())
                ->timeout(30)
                ->get($this->baseUrl . '/me');

            if ($response->successful()) {
                $data = $response->json();
                
                Log::info('Medium API: User ID retrieved', [
                    'user_id' => $data['data']['id'] ?? null,
                    'username' => $data['data']['username'] ?? null
                ]);

                return [
                    'success' => true,
                    'user_id' => $data['data']['id'] ?? null,
                    'username' => $data['data']['username'] ?? null,
                    'data' => $data['data']
                ];
            }

            Log::error('Medium API: Failed to get user ID', [
                'status' => $response->status(),
                'body' => $response->body()
            ]);

            return [
                'success' => false,
                'error' => 'Failed to get user ID: ' . $response->body()
            ];

        } catch (Exception $e) {
            Log::error('Medium API: Exception getting user ID', [
                'error' => $e->getMessage()
            ]);

            return [
                'success' => false,
                'error' => $e->getMessage()
            ];
        }
    }

    /**
     * Create a post on user's Medium profile
     * 
     * @param string $userId Medium user ID
     * @param string $title Post title
     * @param string $content Post content (HTML or Markdown)
     * @param array $options Additional options (tags, canonicalUrl, publishStatus, contentFormat)
     * @return array ['success' => bool, 'post_id' => string, 'url' => string]
     */
    public function createPost(
        string $userId,
        string $title,
        string $content,
        array $options = []
    ): array {
        try {
            $payload = [
                'title' => $title,
                'contentFormat' => $options['contentFormat'] ?? 'html',
                'content' => $content,
                'publishStatus' => $options['publishStatus'] ?? 'public'
            ];

            // Add optional fields
            if (!empty($options['tags'])) {
                $payload['tags'] = array_slice($options['tags'], 0, 5); // Max 5 tags
            }

            if (!empty($options['canonicalUrl'])) {
                $payload['canonicalUrl'] = $options['canonicalUrl'];
            }

            Log::info('Medium API: Creating post', [
                'user_id' => $userId,
                'title' => $title,
                'publish_status' => $payload['publishStatus']
            ]);

            $response = Http::withHeaders($this->getHeaders())
                ->timeout(60)
                ->post($this->baseUrl . '/users/' . $userId . '/posts', $payload);

            if ($response->successful()) {
                $data = $response->json();
                
                Log::info('Medium API: Post created successfully', [
                    'post_id' => $data['data']['id'] ?? null,
                    'url' => $data['data']['url'] ?? null
                ]);

                return [
                    'success' => true,
                    'post_id' => $data['data']['id'] ?? null,
                    'url' => $data['data']['url'] ?? null,
                    'tags' => $data['data']['tags'] ?? [],
                    'data' => $data['data']
                ];
            }

            Log::error('Medium API: Failed to create post', [
                'status' => $response->status(),
                'body' => $response->body()
            ]);

            return [
                'success' => false,
                'error' => 'Failed to create post: ' . $response->body()
            ];

        } catch (Exception $e) {
            Log::error('Medium API: Exception creating post', [
                'error' => $e->getMessage()
            ]);

            return [
                'success' => false,
                'error' => $e->getMessage()
            ];
        }
    }

    /**
     * Format product as HTML content for Medium
     * 
     * @param SeoProduct $product
     * @return string HTML content
     */
    private function formatProductAsHtml(SeoProduct $product): string
    {
        $html = '<h1>' . htmlspecialchars($product->name) . '</h1>';
        
        // Product metadata
        $html .= '<p>';
        if ($product->category) {
            $html .= '<strong>Kategori:</strong> ' . htmlspecialchars($product->category->name) . '<br>';
        }
        $html .= '<strong>Harga:</strong> Rp ' . number_format($product->price, 0, ',', '.') . '<br>';
        $html .= '<strong>Tipe:</strong> ' . ucfirst($product->type);
        $html .= '</p>';

        // Short description
        if ($product->short_description) {
            $html .= '<h2>Ringkasan</h2>';
            $html .= '<p>' . nl2br(htmlspecialchars($product->short_description)) . '</p>';
        }

        // Full description
        if ($product->description) {
            $html .= '<h2>Deskripsi Lengkap</h2>';
            $html .= '<p>' . nl2br(htmlspecialchars($product->description)) . '</p>';
        }

        // Call to action
        $html .= '<h2>Informasi Lebih Lanjut</h2>';
        $html .= '<p>Untuk informasi lebih lanjut atau pemesanan, kunjungi halaman produk kami.</p>';

        // Footer
        $html .= '<hr>';
        $html .= '<p><em>Artikel ini dipublikasikan secara otomatis oleh AiWhat SEO Booster.</em></p>';

        return $html;
    }

    /**
     * Generate tags from product
     * 
     * @param SeoProduct $product
     * @return array Max 5 tags
     */
    private function generateTags(SeoProduct $product): array
    {
        $tags = [];

        // Add category name
        if ($product->category) {
            $tags[] = strtolower($product->category->name);
        }

        // Add product type
        $tags[] = $product->type;

        // Add location if available
        if ($product->meta_data && isset($product->meta_data['location_name'])) {
            $locationName = $product->meta_data['location_name'];
            // Get first word of location (e.g., "SEMARANG" from "KOTA SEMARANG")
            $locationParts = explode(' ', $locationName);
            $tags[] = strtolower(end($locationParts));
        }

        // Add generic tags
        $tags[] = 'indonesia';
        $tags[] = 'bisnis';

        // Remove duplicates and limit to 5
        $tags = array_unique($tags);
        $tags = array_values($tags);
        $tags = array_slice($tags, 0, 5);

        return $tags;
    }

    /**
     * Publish product to Medium
     * Full workflow: Get user ID → Format content → Create post
     * 
     * @param SeoProduct $product
     * @param string|null $canonicalUrl Optional canonical URL for backlink
     * @return array ['success' => bool, 'post_id' => string, 'url' => string, 'tags' => array]
     */
    public function publishProduct(SeoProduct $product, ?string $canonicalUrl = null): array
    {
        // Step 1: Get user ID
        $userResult = $this->getUserId();
        
        if (!$userResult['success']) {
            return $userResult;
        }

        $userId = $userResult['user_id'];

        // Step 2: Format content
        $htmlContent = $this->formatProductAsHtml($product);
        $tags = $this->generateTags($product);

        // Step 3: Create post
        $postResult = $this->createPost(
            $userId,
            $product->name,
            $htmlContent,
            [
                'contentFormat' => 'html',
                'tags' => $tags,
                'canonicalUrl' => $canonicalUrl,
                'publishStatus' => 'public'
            ]
        );

        if (!$postResult['success']) {
            return $postResult;
        }

        return [
            'success' => true,
            'post_id' => $postResult['post_id'],
            'url' => $postResult['url'],
            'tags' => $tags,
            'user_id' => $userId
        ];
    }
}
