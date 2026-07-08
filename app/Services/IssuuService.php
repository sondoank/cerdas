<?php

namespace App\Services;

use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;
use App\Models\SeoProduct;
use Exception;

class IssuuService
{
    protected $apiToken;
    protected $baseUrl;

    public function __construct()
    {
        $this->apiToken = env('ISSUU_API_TOKEN');
        $this->baseUrl = env('ISSUU_API_BASE_URL', 'https://api.issuu.com/v2');
    }

    /**
     * Get authentication headers for API requests
     */
    private function getHeaders(): array
    {
        return [
            'Authorization' => 'Bearer ' . $this->apiToken,
            'Accept' => 'application/json',
        ];
    }

    /**
     * Step 1: Create a draft on Issuu
     * 
     * @param string $title
     * @param array $options Optional: description, access, etc.
     * @return array ['slug' => 'draft-slug', 'id' => 'draft-id']
     */
    public function createDraft(string $title, array $options = []): array
    {
        try {
            $payload = [
                'confirmCopyright' => true,
                'title' => $title,
                'description' => $options['description'] ?? '',
                'access' => $options['access'] ?? 'PUBLIC', // PUBLIC or PRIVATE
                'type' => 'editorial', // editorial, promotional, or other
            ];

            $response = Http::withHeaders($this->getHeaders())
                ->timeout(30)
                ->post($this->baseUrl . '/drafts', $payload);

            if ($response->successful()) {
                $data = $response->json();
                return [
                    'success' => true,
                    'slug' => $data['slug'] ?? null,
                    'id' => $data['id'] ?? null,
                    'data' => $data
                ];
            }

            Log::error('Issuu create draft failed', [
                'status' => $response->status(),
                'body' => $response->body()
            ]);

            return [
                'success' => false,
                'error' => 'Failed to create draft: ' . $response->body()
            ];

        } catch (Exception $e) {
            Log::error('Issuu create draft exception', [
                'error' => $e->getMessage()
            ]);

            return [
                'success' => false,
                'error' => $e->getMessage()
            ];
        }
    }

    /**
     * Step 2: Upload PDF to draft
     * 
     * @param string $draftSlug
     * @param string $pdfPath Absolute path to PDF file
     * @return array
     */
    public function uploadPdfToDraft(string $draftSlug, string $pdfPath): array
    {
        try {
            if (!file_exists($pdfPath)) {
                return [
                    'success' => false,
                    'error' => 'PDF file not found: ' . $pdfPath
                ];
            }

            $response = Http::withHeaders($this->getHeaders())
                ->timeout(120) // 2 minutes for large files
                ->attach('file', file_get_contents($pdfPath), basename($pdfPath))
                ->post($this->baseUrl . '/drafts/' . $draftSlug . '/upload');

            if ($response->successful()) {
                return [
                    'success' => true,
                    'data' => $response->json()
                ];
            }

            Log::error('Issuu upload PDF failed', [
                'draft_slug' => $draftSlug,
                'status' => $response->status(),
                'body' => $response->body()
            ]);

            return [
                'success' => false,
                'error' => 'Failed to upload PDF: ' . $response->body()
            ];

        } catch (Exception $e) {
            Log::error('Issuu upload PDF exception', [
                'draft_slug' => $draftSlug,
                'error' => $e->getMessage()
            ]);

            return [
                'success' => false,
                'error' => $e->getMessage()
            ];
        }
    }

    /**
     * Step 3: Publish the draft
     * 
     * @param string $draftSlug
     * @return array ['publication_id' => 'xxx', 'url' => 'https://issuu.com/...']
     */
    public function publishDraft(string $draftSlug): array
    {
        try {
            $response = Http::withHeaders($this->getHeaders())
                ->timeout(60)
                ->post($this->baseUrl . '/drafts/' . $draftSlug . '/publish');

            if ($response->successful()) {
                $data = $response->json();
                return [
                    'success' => true,
                    'publication_id' => $data['id'] ?? null,
                    'url' => $data['location'] ?? null,
                    'data' => $data
                ];
            }

            Log::error('Issuu publish draft failed', [
                'draft_slug' => $draftSlug,
                'status' => $response->status(),
                'body' => $response->body()
            ]);

            return [
                'success' => false,
                'error' => 'Failed to publish draft: ' . $response->body()
            ];

        } catch (Exception $e) {
            Log::error('Issuu publish draft exception', [
                'draft_slug' => $draftSlug,
                'error' => $e->getMessage()
            ]);

            return [
                'success' => false,
                'error' => $e->getMessage()
            ];
        }
    }

    /**
     * Full workflow: Create draft → Upload PDF → Publish
     * 
     * @param SeoProduct $product
     * @param string $pdfPath
     * @return array
     */
    public function publishProduct(SeoProduct $product, string $pdfPath): array
    {
        // Step 1: Create draft
        $draftResult = $this->createDraft(
            $product->name,
            [
                'description' => $product->short_description ?? $product->description,
                'access' => 'PUBLIC'
            ]
        );

        if (!$draftResult['success']) {
            return $draftResult;
        }

        $draftSlug = $draftResult['slug'];

        // Step 2: Upload PDF
        $uploadResult = $this->uploadPdfToDraft($draftSlug, $pdfPath);

        if (!$uploadResult['success']) {
            return $uploadResult;
        }

        // Step 3: Publish
        $publishResult = $this->publishDraft($draftSlug);

        if (!$publishResult['success']) {
            return $publishResult;
        }

        return [
            'success' => true,
            'draft_slug' => $draftSlug,
            'publication_id' => $publishResult['publication_id'],
            'url' => $publishResult['url']
        ];
    }

    /**
     * Get publication details
     * 
     * @param string $publicationId
     * @return array
     */
    public function getPublication(string $publicationId): array
    {
        try {
            $response = Http::withHeaders($this->getHeaders())
                ->timeout(30)
                ->get($this->baseUrl . '/publications/' . $publicationId);

            if ($response->successful()) {
                return [
                    'success' => true,
                    'data' => $response->json()
                ];
            }

            return [
                'success' => false,
                'error' => 'Failed to get publication: ' . $response->body()
            ];

        } catch (Exception $e) {
            return [
                'success' => false,
                'error' => $e->getMessage()
            ];
        }
    }

    /**
     * Delete publication
     * 
     * @param string $publicationId
     * @return bool
     */
    public function deletePublication(string $publicationId): bool
    {
        try {
            $response = Http::withHeaders($this->getHeaders())
                ->timeout(30)
                ->delete($this->baseUrl . '/publications/' . $publicationId);

            return $response->successful();

        } catch (Exception $e) {
            Log::error('Issuu delete publication exception', [
                'publication_id' => $publicationId,
                'error' => $e->getMessage()
            ]);

            return false;
        }
    }

    /**
     * Upload with retry mechanism
     * 
     * @param string $draftSlug
     * @param string $pdfPath
     * @param int $maxRetries
     * @return array
     */
    public function uploadWithRetry(string $draftSlug, string $pdfPath, int $maxRetries = 3): array
    {
        $attempt = 0;
        $lastError = null;

        while ($attempt < $maxRetries) {
            $result = $this->uploadPdfToDraft($draftSlug, $pdfPath);
            
            if ($result['success']) {
                return $result;
            }

            $lastError = $result['error'];
            $attempt++;

            if ($attempt < $maxRetries) {
                // Exponential backoff: 2^attempt seconds
                sleep(pow(2, $attempt));
                Log::info('Retrying Issuu upload', [
                    'attempt' => $attempt,
                    'max_retries' => $maxRetries
                ]);
            }
        }

        return [
            'success' => false,
            'error' => 'Upload failed after ' . $maxRetries . ' attempts. Last error: ' . $lastError
        ];
    }
}
