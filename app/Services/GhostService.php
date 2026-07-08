<?php

namespace App\Services;

use Firebase\JWT\JWT;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;
use App\Models\SeoProduct;
use App\Models\GhostConnection;
use Exception;

class GhostService
{
    protected $connection;

    public function __construct(GhostConnection $connection)
    {
        $this->connection = $connection;
    }

    /**
     * Publish product to Ghost
     */
    public function publishProduct(SeoProduct $product): array
    {
        try {
            $token = $this->generateJwt();
            $apiUrl = rtrim($this->connection->admin_api_url, '/') . '/ghost/api/admin/posts/?source=html';
            
            $content = $this->formatProductAsHtml($product);
            
            // Extract SEO data
            $metaData = $product->meta_data ?? [];
            $keywords = $metaData['keywords'] ?? '';
            $hashtags = $metaData['hashtags'] ?? '';
            
            if ($hashtags) {
                $content .= '<br><br><p>' . htmlspecialchars($hashtags) . '</p>';
            }

            Log::info('Ghost API: Publishing post', [
                'api_url' => $apiUrl,
                'product_id' => $product->id
            ]);

            $tagsArr = $keywords ? explode(',', $keywords) : explode(' ', $product->name);
            $tagsArr = array_map('trim', array_filter($tagsArr, fn($t) => strlen(trim($t)) > 2));
            
            // Ghost expects tags as an array of objects or strings
            $ghostTags = array_map(fn($t) => ['name' => $t], array_slice($tagsArr, 0, 5));

            $response = Http::timeout(30)->withHeaders([
                'Authorization' => 'Ghost ' . $token,
                'Content-Type' => 'application/json',
            ])->post($apiUrl, [
                'posts' => [
                    [
                        'title' => $product->name,
                        'html' => $content,
                        'status' => 'published',
                        'tags' => $ghostTags,
                        'excerpt' => $product->short_description ?? ''
                    ]
                ]
            ]);

            if ($response->successful()) {
                $data = $response->json();
                $post = $data['posts'][0];
                return [
                    'success' => true,
                    'post_id' => $post['id'],
                    'url' => $post['url'],
                ];
            }

            Log::error('Ghost API: Failed to publish', [
                'status' => $response->status(),
                'body' => $response->body(),
            ]);

            return [
                'success' => false,
                'error' => 'Gagal publish ke Ghost: ' . ($response->json()['errors'][0]['message'] ?? $response->body())
            ];

        } catch (Exception $e) {
            Log::error('Ghost API: Exception', ['error' => $e->getMessage()]);
            return [
                'success' => false,
                'error' => $e->getMessage()
            ];
        }
    }

    /**
     * Test connection to Ghost
     */
    public function testConnection(): array
    {
        try {
            $token = $this->generateJwt();
            $apiUrl = rtrim($this->connection->admin_api_url, '/') . '/ghost/api/admin/site/';
            
            $response = Http::timeout(15)->withHeaders([
                'Authorization' => 'Ghost ' . $token,
            ])->get($apiUrl);

            if ($response->successful()) {
                $data = $response->json();
                return [
                    'success' => true, 
                    'site_title' => $data['site']['title'] ?? $this->connection->admin_api_url
                ];
            }

            return [
                'success' => false,
                'error' => 'Gagal terhubung ke Ghost. Pastikan URL dan API Key benar.'
            ];
        } catch (Exception $e) {
            return ['success' => false, 'error' => $e->getMessage()];
        }
    }

    /**
     * Generate JWT for Ghost Admin API
     */
    protected function generateJwt(): string
    {
        $apiKey = $this->connection->admin_api_key;
        if (!str_contains($apiKey, ':')) {
            throw new Exception('Invalid Ghost API Key format. Expected id:secret');
        }

        [$id, $secret] = explode(':', $apiKey);
        
        $iat = time();
        $exp = $iat + 300; // 5 minutes
        $aud = '/admin/';
        
        $payload = [
            'iat' => $iat,
            'exp' => $exp,
            'aud' => $aud
        ];

        // Ghost secret is hex encoded
        return JWT::encode($payload, hex2bin($secret), 'HS256', $id);
    }

    private function formatProductAsHtml(SeoProduct $product): string
    {
        $html = '';

        if ($product->primaryImage) {
            $imageUrl = asset($product->primaryImage->image_path);
            $html .= '<div style="text-align: center; margin-bottom: 20px;">';
            $html .= '<img src="' . $imageUrl . '" alt="' . htmlspecialchars($product->name) . '" style="max-width: 100%; height: auto; border-radius: 8px;">';
            $html .= '</div>';
        }

        $html .= '<h2>' . htmlspecialchars($product->name) . '</h2>';
        
        $html .= '<p>';
        if ($product->category) {
            $html .= '<strong>Kategori:</strong> ' . htmlspecialchars($product->category->name) . '<br>';
        }
        $html .= '<strong>Harga:</strong> Rp ' . number_format($product->price, 0, ',', '.') . '<br>';
        $html .= '<strong>Tipe:</strong> ' . ucfirst($product->type);
        $html .= '</p>';
        
        if ($product->description) {
            $html .= '<h3>Analisis & Deskripsi</h3>';
            $html .= '<p>' . nl2br(htmlspecialchars($product->description)) . '</p>';
        }

        $html .= '<h3>Informasi Hubungi Kami</h3>';
        $html .= '<p>Klik tautan berikut untuk konsultasi atau pemesanan: ';
        $html .= '<a href="' . route('product.inquiry', $product->slug) . '" target="_blank">Hubungi Kami</a></p>';
        
        $html .= '<p><small>Published via AiWhat Marketplace</small></p>';

        return $html;
    }
}
