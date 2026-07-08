<?php

namespace App\Services;

use App\Models\FlipHtml5Connection;
use App\Models\SeoProduct;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Storage;

class FlipHtml5Service
{
    protected $apiKey;
    protected $apiSecret;
    protected $baseUrl = 'https://api.fliphtml5.com/v1';
    protected $connection;

    public function __construct(FlipHtml5Connection $connection = null)
    {
        if ($connection) {
            $this->connection = $connection;
            $this->apiKey = $connection->api_key;
            $this->apiSecret = $connection->api_secret;
        } else {
            // Fallback to env (for testing)
            $this->apiKey = env('FLIPHTML5_API_KEY');
            $this->apiSecret = env('FLIPHTML5_API_SECRET');
        }
    }

    /**
     * Test connection dengan API key
     */
    public function testConnection($apiKey = null, $apiSecret = null)
    {
        try {
            $key = $apiKey ?? $this->apiKey;
            $secret = $apiSecret ?? $this->apiSecret;

            // Test dengan endpoint account info
            $response = Http::withHeaders([
                'Authorization' => 'Bearer ' . $key,
                'Content-Type' => 'application/json',
            ])->get($this->baseUrl . '/account/info');

            Log::info('FlipHTML5 test connection', [
                'status' => $response->status(),
                'body' => $response->json()
            ]);

            if ($response->successful()) {
                $data = $response->json();
                return [
                    'success' => true,
                    'message' => 'Connection successful',
                    'account' => $data['data'] ?? []
                ];
            }

            return [
                'success' => false,
                'message' => $response->json()['message'] ?? 'Invalid API key'
            ];

        } catch (\Exception $e) {
            Log::error('FlipHTML5 connection test failed', [
                'error' => $e->getMessage()
            ]);

            return [
                'success' => false,
                'message' => 'Connection failed: ' . $e->getMessage()
            ];
        }
    }

    /**
     * Upload PDF dan convert ke flipbook
     */
    public function uploadPdf($pdfPath, $title, $description = '')
    {
        try {
            $response = Http::withHeaders([
                'Authorization' => 'Bearer ' . $this->apiKey,
            ])->attach(
                'file', file_get_contents($pdfPath), basename($pdfPath)
            )->post($this->baseUrl . '/publications/upload', [
                'title' => $title,
                'description' => $description,
                'auto_publish' => true,
            ]);

            Log::info('FlipHTML5 upload PDF', [
                'status' => $response->status(),
                'body' => $response->json()
            ]);

            if ($response->successful()) {
                $data = $response->json();
                return [
                    'success' => true,
                    'publication_id' => $data['data']['id'] ?? null,
                    'url' => $data['data']['url'] ?? null,
                    'data' => $data['data'] ?? []
                ];
            }

            return [
                'success' => false,
                'message' => $response->json()['message'] ?? 'Upload failed'
            ];

        } catch (\Exception $e) {
            Log::error('FlipHTML5 upload failed', [
                'error' => $e->getMessage()
            ]);

            return [
                'success' => false,
                'message' => 'Upload failed: ' . $e->getMessage()
            ];
        }
    }

    /**
     * Publish product ke FlipHTML5
     */
    public function publishProduct(SeoProduct $product, $canonicalUrl = null)
    {
        try {
            // Generate PDF (reuse dari Heyzine logic)
            $pdf = new \Mpdf\Mpdf([
                'mode' => 'utf-8',
                'format' => 'A4',
                'margin_left' => 15,
                'margin_right' => 15,
                'margin_top' => 16,
                'margin_bottom' => 16,
            ]);

            $html = view('pdf.product_simple', [
                'product' => $product,
                'canonical_url' => $canonicalUrl
            ])->render();

            $pdf->WriteHTML($html);

            // Save PDF temporarily
            $pdfPath = storage_path('app/temp/product_' . $product->id . '_' . time() . '.pdf');
            if (!file_exists(dirname($pdfPath))) {
                mkdir(dirname($pdfPath), 0755, true);
            }
            $pdf->Output($pdfPath, 'F');

            // Upload to FlipHTML5
            $title = $product->name;
            $description = strip_tags($product->description);
            $result = $this->uploadPdf($pdfPath, $title, $description);

            // Clean up temp file
            if (file_exists($pdfPath)) {
                unlink($pdfPath);
            }

            if ($result['success']) {
                return [
                    'success' => true,
                    'url' => $result['url'],
                    'publication_id' => $result['publication_id'],
                    'message' => 'Flipbook published successfully'
                ];
            }

            return $result;

        } catch (\Exception $e) {
            Log::error('FlipHTML5 publish product failed', [
                'product_id' => $product->id,
                'error' => $e->getMessage()
            ]);

            return [
                'success' => false,
                'message' => 'Publish failed: ' . $e->getMessage()
            ];
        }
    }

    /**
     * Get publication URL
     */
    public function getPublicationUrl($publicationId)
    {
        try {
            $response = Http::withHeaders([
                'Authorization' => 'Bearer ' . $this->apiKey,
            ])->get($this->baseUrl . '/publications/' . $publicationId);

            if ($response->successful()) {
                $data = $response->json();
                return $data['data']['url'] ?? null;
            }

            return null;

        } catch (\Exception $e) {
            Log::error('FlipHTML5 get URL failed', [
                'publication_id' => $publicationId,
                'error' => $e->getMessage()
            ]);
            return null;
        }
    }
}
