<?php

namespace App\Services;

use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;
use App\Models\SeoProduct;
use App\Models\TumblrConnection;
use Exception;

class TumblrService
{
    protected $connection;

    public function __construct(TumblrConnection $connection)
    {
        $this->connection = $connection;
    }

    /**
     * Publish product to Tumblr
     */
    public function publishProduct(SeoProduct $product): array
    {
        try {
            $blogIdentifier = $this->connection->blog_identifier;
            if (!$blogIdentifier) {
                return ['success' => false, 'error' => 'Blog identifier tidak ditemukan.'];
            }

            $endpoint = "https://api.tumblr.com/v2/blog/{$blogIdentifier}/post";
            $params = [
                'type' => 'text',
                'title' => $product->name,
                'body' => $this->formatProductAsHtml($product),
                'tags' => $this->getTagsAsString($product),
            ];

            Log::info('Tumblr API: Publishing post', [
                'endpoint' => $endpoint,
                'product_id' => $product->id
            ]);

            $authHeader = $this->buildOAuthHeader('POST', $endpoint, $params);

            $response = Http::timeout(30)
                ->withHeaders(['Authorization' => $authHeader])
                ->asForm()
                ->post($endpoint, $params);

            if ($response->successful()) {
                $data = $response->json();
                return [
                    'success' => true,
                    'post_id' => $data['response']['id'] ?? 0,
                    'url' => "https://{$blogIdentifier}/post/" . ($data['response']['id'] ?? ''),
                ];
            }

            Log::error('Tumblr API: Failed to publish', [
                'status' => $response->status(),
                'body' => $response->body(),
            ]);

            return [
                'success' => false,
                'error' => 'Gagal publish ke Tumblr: ' . ($response->json()['meta']['msg'] ?? $response->body())
            ];

        } catch (Exception $e) {
            Log::error('Tumblr API: Exception', ['error' => $e->getMessage()]);
            return [
                'success' => false,
                'error' => $e->getMessage()
            ];
        }
    }

    /**
     * Test connection to Tumblr (Verify blog exists)
     */
    public function testConnection(): array
    {
        try {
            $blogIdentifier = $this->connection->blog_identifier;
            if (!$blogIdentifier) {
                return ['success' => false, 'error' => 'Blog identifier kosong.'];
            }

            $endpoint = "https://api.tumblr.com/v2/blog/{$blogIdentifier}/info";
            $authHeader = $this->buildOAuthHeader('GET', $endpoint);

            $response = Http::timeout(15)
                ->withHeaders(['Authorization' => $authHeader])
                ->get($endpoint);

            if ($response->successful()) {
                $data = $response->json();
                return [
                    'success' => true, 
                    'blog_name' => $data['response']['blog']['title'] ?? $blogIdentifier
                ];
            }

            return ['success' => false, 'error' => 'Gagal terhubung ke Tumblr. Cek Key/Secret.'];
        } catch (Exception $e) {
            return ['success' => false, 'error' => $e->getMessage()];
        }
    }

    /**
     * Build OAuth 1.0a Authorization Header
     */
    protected function buildOAuthHeader($method, $url, $extraParams = [])
    {
        $oauth = [
            'oauth_consumer_key' => $this->connection->consumer_key,
            'oauth_nonce' => bin2hex(random_bytes(16)),
            'oauth_signature_method' => 'HMAC-SHA1',
            'oauth_timestamp' => time(),
            'oauth_token' => $this->connection->token,
            'oauth_version' => '1.0',
        ];

        $allParams = array_merge($oauth, $extraParams);
        ksort($allParams);

        $paramString = http_build_query($allParams, '', '&', PHP_QUERY_RFC3986);
        $baseString = strtoupper($method) . '&' . rawurlencode($url) . '&' . rawurlencode($paramString);
        
        $signingKey = rawurlencode($this->connection->consumer_secret) . '&' . rawurlencode($this->connection->token_secret);
        $signature = base64_encode(hash_hmac('sha1', $baseString, $signingKey, true));
        
        $oauth['oauth_signature'] = $signature;
        ksort($oauth);

        $headerParts = [];
        foreach ($oauth as $key => $value) {
            $headerParts[] = rawurlencode($key) . '="' . rawurlencode($value) . '"';
        }

        return 'OAuth ' . implode(', ', $headerParts);
    }

    private function getTagsAsString(SeoProduct $product): string
    {
        $metaData = $product->meta_data ?? [];
        $keywords = $metaData['keywords'] ?? '';
        if ($keywords) return $keywords;

        $nameWords = explode(' ', $product->name);
        $tags = array_filter($nameWords, fn($w) => strlen($w) > 3);
        return implode(',', array_slice($tags, 0, 5));
    }

    private function formatProductAsHtml(SeoProduct $product): string
    {
        $html = '';

        if ($product->primaryImage) {
            $imageUrl = asset($product->primaryImage->image_path);
            $html .= '<p><img src="' . $imageUrl . '" alt="' . htmlspecialchars($product->name) . '" style="max-width: 100%;"></p>';
        }

        $html .= '<h2>' . htmlspecialchars($product->name) . '</h2>';
        $html .= '<p>' . nl2br(htmlspecialchars($product->description)) . '</p>';
        $html .= '<p><strong>Harga: Rp ' . number_format($product->price, 0, ',', '.') . '</strong></p>';
        $html .= '<p><a href="' . route('product.inquiry', $product->slug) . '">Info Selengkapnya</a></p>';

        return $html;
    }
}
