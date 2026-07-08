<?php

namespace App\Http\Controllers;

use App\Models\SocialMediaAccount;
use App\Services\SocialMedia\GoogleBusinessProfileService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;
use Inertia\Inertia;
use Modules\SettingAi\Models\AiApiKey;
use App\Models\AiTransaction;

class LocalSEOController extends Controller
{
    protected $googleService;

    public function __construct(GoogleBusinessProfileService $googleService)
    {
        $this->googleService = $googleService;
    }

    public function profile()
    {
        $user = Auth::user();
        $accounts = SocialMediaAccount::where('user_id', $user->id)
            ->where('platform', 'google')
            ->get()
            ->map(function ($account) {
                return [
                    'id' => $account->id,
                    'account_name' => $account->account_name,
                    'account_id' => $account->account_id,
                    'is_active' => $account->is_active,
                    'platform_data' => $account->platform_data,
                    'last_synced_at' => $account->last_synced_at?->diffForHumans(),
                ];
            });

        return Inertia::render('LocalSEO/Profile', [
            'accounts' => $accounts
        ]);
    }

    public function reviews(Request $request)
    {
        $user = Auth::user();
        $googleAccounts = SocialMediaAccount::where('user_id', $user->id)
            ->where('platform', 'google')
            ->where('is_active', true)
            ->get();

        $allReviews = [];

        foreach ($googleAccounts as $account) {
            try {
                $token = $account->access_token;
                
                // Refresh token if expired
                if ($account->isTokenExpired() && $account->refresh_token) {
                    $tokenData = $this->googleService->refreshAccessToken($account->refresh_token);
                    $token = $tokenData['access_token'];
                    $account->update([
                        'access_token' => $token,
                        'token_expires_at' => now()->addSeconds($tokenData['expires_in'] ?? 3600),
                    ]);
                }

                $reviews = $this->googleService->getReviews($account->account_id, $token);
                
                foreach ($reviews as &$review) {
                    $review['location_name'] = $account->account_name;
                    $review['account_id'] = $account->id;
                }
                
                $allReviews = array_merge($allReviews, $reviews);
            } catch (\Exception $e) {
                Log::error('Error fetching reviews for account ' . $account->id . ': ' . $e->getMessage());
            }
        }

        // Sort reviews by createTime desc
        usort($allReviews, function($a, $b) {
            return strcmp($b['createTime'], $a['createTime']);
        });

        return Inertia::render('LocalSEO/Reviews', [
            'reviews' => $allReviews,
            'accounts' => $googleAccounts->map->only(['id', 'account_name'])
        ]);
    }

    /**
     * Generate AI Response for a review
     */
    public function generateAiReply(Request $request)
    {
        $request->validate([
            'review_text' => 'required|string',
            'reviewer_name' => 'nullable|string',
            'star_rating' => 'required|string',
        ]);

        try {
            // Log and deduct balance (custom amount for Local SEO)
            AiTransaction::logAndDeduct(
                Auth::id(),
                'AI Review Reply',
                100,
                "Review from: {$request->reviewer_name}"
            );
        } catch (\Exception $e) {
            return response()->json(['success' => false, 'error' => $e->getMessage()], 402);
        }

        $prompt = "Kamu adalah customer service profesional dari sebuah bisnis lokal. Berikan balasan yang hangat, sopan, dan relevan untuk ulasan pelanggan di Google Maps berikut:

Nama Pelanggan: {$request->reviewer_name}
Rating: {$request->star_rating} Bintang
Isi Ulasan: \"{$request->review_text}\"

Aturan balasan:
- Jika rating bagus, ucapkan terima kasih yang tulus.
- Jika ada keluhan, tunjukkan empati dan sampaikan permintaan maaf yang profesional.
- Gunakan Bahasa Indonesia yang natural.
- Maksimal 300 karakter.
- Langsung tulis balasannya saja tanpa penjelasan.";

        try {
            $reply = $this->callGeminiApi($prompt);
            return response()->json(['success' => true, 'reply' => trim($reply)]);
        } catch (\Exception $e) {
            return response()->json(['success' => false, 'error' => $e->getMessage()], 500);
        }
    }

    /**
     * Post reply to GMB
     */
    public function postReply(Request $request)
    {
        $request->validate([
            'account_id' => 'required|integer',
            'review_name' => 'required|string',
            'reply_text' => 'required|string',
        ]);

        try {
            $account = SocialMediaAccount::findOrFail($request->account_id);
            
            // Authorization check
            if ($account->user_id !== Auth::id()) {
                abort(403);
            }

            $token = $account->access_token;
            if ($account->isTokenExpired() && $account->refresh_token) {
                $tokenData = $this->googleService->refreshAccessToken($account->refresh_token);
                $token = $tokenData['access_token'];
                $account->update([
                    'access_token' => $token,
                    'token_expires_at' => now()->addSeconds($tokenData['expires_in'] ?? 3600),
                ]);
            }

            $this->googleService->replyToReview($request->review_name, $token, $request->reply_text);

            return response()->json(['success' => true, 'message' => 'Balasan berhasil dikirim ke Google Maps!']);
        } catch (\Exception $e) {
            return response()->json(['success' => false, 'error' => $e->getMessage()], 500);
        }
    }

    public function posts()
    {
        $user = Auth::user();
        $accounts = SocialMediaAccount::where('user_id', $user->id)
            ->where('platform', 'google')
            ->where('is_active', true)
            ->get();

        return Inertia::render('LocalSEO/Posts', [
            'accounts' => $accounts->map(function($acc) {
                return [
                    'id' => $acc->id,
                    'account_name' => $acc->account_name,
                    'account_id' => $acc->account_id
                ];
            })
        ]);
    }

    public function createPost(Request $request)
    {
        $request->validate([
            'account_id' => 'required|integer',
            'summary' => 'required|string|max:1500',
            'action_type' => 'nullable|string|in:BOOK,ORDER,SHOP,LEARN_MORE,SIGN_UP,CALL',
            'action_url' => 'nullable|url|required_with:action_type',
        ]);

        try {
            $account = SocialMediaAccount::findOrFail($request->account_id);
            if ($account->user_id !== Auth::id()) abort(403);

            $token = $account->access_token;
            if ($account->isTokenExpired() && $account->refresh_token) {
                $tokenData = $this->googleService->refreshAccessToken($account->refresh_token);
                $token = $tokenData['access_token'];
                $account->update([
                    'access_token' => $token,
                    'token_expires_at' => now()->addSeconds($tokenData['expires_in'] ?? 3600),
                ]);
            }

            $postData = [
                'languageCode' => 'id',
                'summary' => $request->summary,
                'topicType' => 'STANDARD',
            ];

            if ($request->action_type) {
                $postData['callToAction'] = [
                    'actionType' => $request->action_type,
                    'url' => $request->action_url
                ];
            }

            $this->googleService->createPost($account->account_id, $token, $postData);

            return response()->json(['success' => true, 'message' => 'Postingan berhasil diterbitkan ke Google Maps!']);
        } catch (\Exception $e) {
            return response()->json(['success' => false, 'error' => $e->getMessage()], 500);
        }
    }

    public function audit()
    {
        return Inertia::render('LocalSEO/Audit');
    }

    // Helper methods for Gemini (copied/adapted from SocialMediaController)
    private function callGeminiApi(string $prompt): string
    {
        $keys = AiApiKey::where('provider', 'gemini')
            ->where('is_active', true)
            ->orderBy('error_count', 'asc')
            ->orderBy('last_used_at', 'asc')
            ->get();

        if ($keys->isEmpty()) {
            $envKey = config('services.gemini.key');
            if ($envKey) {
                return $this->attemptGeminiRequest($prompt, $envKey);
            }
            throw new \Exception('Tidak ada API Key Gemini yang tersedia.');
        }

        $lastError = null;
        foreach ($keys as $dbKey) {
            try {
                $dbKey->update([
                    'last_used_at' => now(),
                    'usage_count' => ($dbKey->usage_count ?? 0) + 1
                ]);

                $response = $this->attemptGeminiRequest($prompt, $dbKey->api_key);
                
                if ($dbKey->error_count > 0) {
                    $dbKey->update(['error_count' => 0]);
                }

                return $response;
            } catch (\Exception $e) {
                $lastError = $e->getMessage();
                $dbKey->increment('error_count');
                continue;
            }
        }

        throw new \Exception($lastError ?: 'Semua API Key Gemini sedang tidak tersedia.');
    }

    private function attemptGeminiRequest(string $prompt, string $apiKey): string
    {
        $model = 'gemini-flash-latest';
        $url = "https://generativelanguage.googleapis.com/v1beta/models/{$model}:generateContent?key={$apiKey}";

        $response = Http::timeout(60)->post($url, [
            'contents' => [
                ['parts' => [['text' => $prompt]]]
            ],
            'generationConfig' => [
                'temperature' => 0.9,
                'maxOutputTokens' => 4096,
            ]
        ]);

        $result = $response->json();

        if (!isset($result['candidates'][0]['content']['parts'][0]['text'])) {
            $errorMsg = $result['error']['message'] ?? 'Unknown Gemini Error';
            throw new \Exception($errorMsg);
        }

        return $result['candidates'][0]['content']['parts'][0]['text'];
    }
}
