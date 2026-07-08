<?php

namespace App\Http\Controllers;

use App\Models\AiTransaction;
use App\Models\PostAnalytics;
use App\Models\SocialMediaAccount;
use App\Models\SocialMediaPost;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Storage;
use Inertia\Inertia;

class SocialMediaController extends Controller
{
    /**
     * Display the social media dashboard
     */
    public function index()
    {
        $user = Auth::user();
        $isSuperAdmin = $user->role_id == 1; // role_id 1 = Super Admin
        
        // Get connected accounts (all if super admin, own if regular user)
        $accountsQuery = SocialMediaAccount::where('is_active', true);
        if (!$isSuperAdmin) {
            $accountsQuery->where('user_id', $user->id);
        }
        
        $accounts = $accountsQuery->get()
            ->map(function($account) {
                return [
                    'id' => $account->id,
                    'platform' => $account->platform,
                    'account_name' => $account->account_name,
                    'profile_picture' => $account->profile_picture,
                    'icon' => $account->getPlatformIcon(),
                    'color' => $account->getPlatformColor(),
                    'is_expired' => $account->isTokenExpired(),
                    'last_synced' => $account->last_synced_at?->diffForHumans(),
                    'user_name' => $account->user->name ?? 'Unknown', // Show owner for super admin
                ];
            });

        // Get recent posts (all if super admin, own if regular user)
        $postsQuery = SocialMediaPost::orderBy('created_at', 'desc')->limit(10);
        if (!$isSuperAdmin) {
            $postsQuery->where('user_id', $user->id);
        }
        
        $recentPosts = $postsQuery->get()
            ->map(function($post) {
                return [
                    'id' => $post->id,
                    'title' => $post->title,
                    'content' => substr($post->content, 0, 100) . '...',
                    'platforms' => $post->platforms,
                    'status' => $post->status,
                    'status_label' => $post->getStatusLabel(),
                    'status_class' => $post->getStatusBadgeClass(),
                    'scheduled_at' => $post->scheduled_at?->format('d M Y H:i'),
                    'posted_at' => $post->posted_at?->diffForHumans(),
                    'engagement' => $post->getTotalEngagement(),
                    'user_name' => $post->user->name ?? 'Unknown', // Show owner for super admin
                ];
            });

        // Statistics (all if super admin, own if regular user)
        $statsQuery = $isSuperAdmin ? SocialMediaPost::query() : SocialMediaPost::where('user_id', $user->id);
        
        $stats = [
            'total_accounts' => $accounts->count(),
            'total_posts' => $statsQuery->count(),
            'scheduled_posts' => (clone $statsQuery)->scheduled()->count(),
            'posted_today' => (clone $statsQuery)->whereDate('posted_at', today())->count(),
        ];

        return Inertia::render('SocialMedia/Dashboard', [
            'accounts' => $accounts,
            'recentPosts' => $recentPosts,
            'stats' => $stats,
            'isSuperAdmin' => $isSuperAdmin,
        ]);
    }

    /**
     * Display accounts management page
     */
    public function accounts()
    {
        $user = Auth::user();
        $isSuperAdmin = $user->role_id == 1; // role_id 1 = Super Admin
        
        $accountsQuery = SocialMediaAccount::orderBy('created_at', 'desc');
        if (!$isSuperAdmin) {
            $accountsQuery->where('user_id', $user->id);
        }
        
        $accounts = $accountsQuery->get()
            ->map(function($account) {
                return [
                    'id' => $account->id,
                    'platform' => $account->platform,
                    'account_name' => $account->account_name,
                    'account_id' => $account->account_id,
                    'profile_picture' => $account->profile_picture,
                    'icon' => $account->getPlatformIcon(),
                    'color' => $account->getPlatformColor(),
                    'is_active' => $account->is_active,
                    'is_expired' => $account->isTokenExpired(),
                    'token_expires_at' => $account->token_expires_at?->format('d M Y H:i'),
                    'last_synced_at' => $account->last_synced_at?->diffForHumans(),
                    'created_at' => $account->created_at->format('d M Y'),
                    'user_name' => $account->user->name ?? 'Unknown',
                ];
            });

        // Available platforms to connect
        $availablePlatforms = [
            ['id' => 'facebook', 'name' => 'Facebook', 'icon' => 'fab fa-facebook', 'color' => '#1877F2', 'status' => 'available'],
            ['id' => 'telegram', 'name' => 'Telegram', 'icon' => 'fab fa-telegram', 'color' => '#0088CC', 'status' => 'available'],
            ['id' => 'linkedin', 'name' => 'LinkedIn', 'icon' => 'fab fa-linkedin', 'color' => '#0A66C2', 'status' => 'available'],
            ['id' => 'instagram', 'name' => 'Instagram', 'icon' => 'fab fa-instagram', 'color' => '#E4405F', 'status' => 'coming_soon'],
        ];

        return Inertia::render('SocialMedia/Accounts', [
            'accounts' => $accounts,
            'availablePlatforms' => $availablePlatforms,
        ]);
    }

    /**
     * Display create post page
     */
    public function createPost()
    {
        $user = Auth::user();
        
        // Get active accounts grouped by platform
        $accounts = SocialMediaAccount::where('user_id', $user->id)
            ->where('is_active', true)
            ->get()
            ->groupBy('platform')
            ->map(function($platformAccounts) {
                return $platformAccounts->map(function($account) {
                    return [
                        'id' => $account->id,
                        'account_name' => $account->account_name,
                        'profile_picture' => $account->profile_picture,
                    ];
                });
            });

        return Inertia::render('SocialMedia/CreatePost', [
            'accounts' => $accounts,
        ]);
    }

    /**
     * Store a new post
     */
    public function storePost(Request $request)
    {
        Log::info('Store Post Request Data:', $request->all());
        $validated = $request->validate([
            'title' => 'nullable|string|max:255',
            'content' => 'required|string',
            'media_type' => 'required|in:text,image,video,carousel',
            'media_urls' => 'nullable|array',
            'platforms' => 'required|array|min:1',
            'selected_accounts' => 'nullable|array',
            'scheduled_at' => 'nullable|date|after:now',
            'post_now' => 'boolean',
        ]);

        $user = Auth::user();

        // Process selected_accounts to group by platform for the Job
        $groupedAccounts = [];
        if (!empty($validated['selected_accounts'])) {
            foreach ($validated['selected_accounts'] as $accountId => $isSelected) {
                if ($isSelected) {
                    $account = SocialMediaAccount::find($accountId);
                    if ($account) {
                        $groupedAccounts[$account->platform][] = (int)$accountId;
                    }
                }
            }
        }

        $post = SocialMediaPost::create([
            'user_id' => $user->id,
            'title' => $validated['title'] ?? null,
            'content' => $validated['content'],
            'media_type' => $validated['media_type'],
            'media_urls' => $validated['media_urls'] ?? [],
            'platforms' => $validated['platforms'],
            'selected_accounts' => $groupedAccounts,
            'scheduled_at' => $validated['scheduled_at'] ?? null,
            'status' => ($validated['post_now'] ?? false) ? 'posting' : ($validated['scheduled_at'] ? 'scheduled' : 'draft'),
        ]);

        // If post_now is true, dispatch job to post in background
        if ($validated['post_now'] ?? false) {
            \App\Jobs\PostToSocialMediaJob::dispatch($post);
        }

        return redirect()->route('sm_panel.posts')->with('success', 'Post created successfully!');
    }

    /**
     * Display posts list
     */
    public function posts(Request $request)
    {
        $user = Auth::user();
        $isSuperAdmin = $user->role_id == 1; // role_id 1 = Super Admin
        $status = $request->get('status', 'all');

        $query = $isSuperAdmin ? SocialMediaPost::query() : SocialMediaPost::where('user_id', $user->id);

        if ($status !== 'all') {
            $query->where('status', $status);
        }

        $posts = $query->orderBy('created_at', 'desc')
            ->paginate(20)
            ->through(function($post) {
                return [
                    'id' => $post->id,
                    'title' => $post->title,
                    'content' => $post->content,
                    'media_type' => $post->media_type,
                    'platforms' => $post->platforms,
                    'status' => $post->status,
                    'status_label' => $post->getStatusLabel(),
                    'status_class' => $post->getStatusBadgeClass(),
                    'scheduled_at' => $post->scheduled_at?->format('d M Y H:i'),
                    'raw_scheduled_at' => $post->scheduled_at?->format('Y-m-d\TH:i'),
                    'posted_at' => $post->posted_at?->diffForHumans(),
                    'engagement' => $post->getTotalEngagement(),
                    'media_urls' => $post->media_urls,
                    'platform_urls' => $post->platform_urls,
                    'error_log' => $post->error_log,
                    'can_retry' => $post->canRetry(),
                    'created_at' => $post->created_at->format('d M Y H:i'),
                    'user_name' => $post->user->name ?? 'Unknown',
                ];
            });

        return Inertia::render('SocialMedia/Posts', [
            'posts' => $posts,
            'currentStatus' => $status,
        ]);
    }

    /**
     * Update an existing post
     */
    public function updatePost(Request $request, $id)
    {
        $user = Auth::user();
        
        $post = SocialMediaPost::where('user_id', $user->id)
            ->where('id', $id)
            ->firstOrFail();

        // Only allow editing if not posted yet (scheduled, draft, failed)
        if ($post->status === 'posted' || $post->status === 'posting') {
            return redirect()->back()->with('error', 'Cannot edit a post that is currently posting or already posted.');
        }

        $validated = $request->validate([
            'content' => 'required|string',
            'scheduled_at' => 'nullable|date|after:now',
            'media_urls' => 'nullable|array',
            'media_type' => 'nullable|string|in:text,image,video,carousel',
        ]);

        $post->update([
            'content' => $validated['content'],
            'scheduled_at' => $validated['scheduled_at'] ?? $post->scheduled_at,
            'media_type' => $validated['media_type'] ?? $post->media_type,
            'media_urls' => $validated['media_urls'] ?? $post->media_urls,
        ]);

        return redirect()->back()->with('success', 'Post updated successfully!');
    }

    /**
     * Delete a post
     */
    public function deletePost($id)
    {
        $user = Auth::user();
        
        $post = SocialMediaPost::where('user_id', $user->id)
            ->where('id', $id)
            ->firstOrFail();

        $post->delete();

        return redirect()->back()->with('success', 'Post deleted successfully!');
    }

    /**
     * Retry failed post
     */
    public function retryPost($id)
    {
        $user = Auth::user();
        
        $post = SocialMediaPost::where('user_id', $user->id)
            ->where('id', $id)
            ->firstOrFail();

        if (!$post->canRetry()) {
            return redirect()->back()->with('error', 'This post cannot be retried.');
        }

        $post->update([
            'status' => 'posting',
            'retry_count' => $post->retry_count + 1,
            'last_retry_at' => now(),
        ]);

        \App\Jobs\PostToSocialMediaJob::dispatchSync($post);

        return redirect()->back()->with('success', 'Post retry initiated!');
    }

    /**
     * Toggle account status
     */
    public function toggleAccount($id)
    {
        $user = Auth::user();
        
        $account = SocialMediaAccount::where('user_id', $user->id)
            ->where('id', $id)
            ->firstOrFail();

        $account->update([
            'is_active' => !$account->is_active,
        ]);

        return redirect()->back()->with('success', 'Account status updated!');
    }

    /**
     * Delete account
     */
    public function deleteAccount($id)
    {
        $user = Auth::user();
        
        $account = SocialMediaAccount::where('user_id', $user->id)
            ->where('id', $id)
            ->firstOrFail();

        $account->delete();

        return redirect()->back()->with('success', 'Account disconnected successfully!');
    }
    /**
     * Display settings page
     */
    public function settings()
    {
        // Only allow admin (role_id 1)
        if (Auth::user()->role_id != 1) {
            abort(403, 'Unauthorized');
        }

        $settings = [
            'facebook_app_id' => \App\Models\SystemSetting::where('key', 'facebook_app_id')->value('value'),
            // Mask the secret partly for security if it exists
            'facebook_app_secret' => \App\Models\SystemSetting::where('key', 'facebook_app_secret')->value('value'),
            'linkedin_client_id' => \App\Models\SystemSetting::where('key', 'linkedin_client_id')->value('value'),
            'linkedin_client_secret' => \App\Models\SystemSetting::where('key', 'linkedin_client_secret')->value('value'),
            'google_client_id' => \App\Models\SystemSetting::where('key', 'google_client_id')->value('value'),
            'google_client_secret' => \App\Models\SystemSetting::where('key', 'google_client_secret')->value('value'),
        ];

        return Inertia::render('SocialMedia/Settings', [
            'settings' => $settings,
            'callbackUrl' => route('sm_panel.callback.facebook'),
        ]);
    }

    /**
     * Update settings
     */
    public function updateSettings(Request $request)
    {
        // Only allow admin (role_id 1)
        if (Auth::user()->role_id != 1) {
            abort(403);
        }

        // Conditional validation based on which platform is being updated
        $rules = [];
        
        if ($request->has('app_id') || $request->has('app_secret')) {
            $rules['app_id'] = 'required|string';
            $rules['app_secret'] = 'required|string';
        }
        
        if ($request->has('linkedin_client_id')) {
            $rules['linkedin_client_id'] = 'nullable|string';
        }
        
        if ($request->has('linkedin_client_secret')) {
            $rules['linkedin_client_secret'] = 'nullable|string';
        }
        
        if ($request->has('google_client_id')) {
            $rules['google_client_id'] = 'nullable|string';
        }
        
        if ($request->has('google_client_secret')) {
            $rules['google_client_secret'] = 'nullable|string';
        }
        
        $request->validate($rules);

        // Update Facebook settings if provided
        if ($request->has('app_id')) {
            \App\Models\SystemSetting::updateOrCreate(
                ['key' => 'facebook_app_id'],
                ['value' => $request->app_id, 'description' => 'Facebook App ID for Social Media Module']
            );
        }

        if ($request->has('app_secret')) {
            \App\Models\SystemSetting::updateOrCreate(
                ['key' => 'facebook_app_secret'],
                ['value' => $request->app_secret, 'description' => 'Facebook App Secret for Social Media Module']
            );
        }

        if ($request->has('linkedin_client_id')) {
            \App\Models\SystemSetting::updateOrCreate(
                ['key' => 'linkedin_client_id'],
                ['value' => $request->linkedin_client_id, 'description' => 'LinkedIn Client ID for Social Media Module']
            );
        }

        if ($request->has('linkedin_client_secret')) {
            \App\Models\SystemSetting::updateOrCreate(
                ['key' => 'linkedin_client_secret'],
                ['value' => $request->linkedin_client_secret, 'description' => 'LinkedIn Client Secret for Social Media Module']
            );
        }

        if ($request->has('google_client_id')) {
            \App\Models\SystemSetting::updateOrCreate(
                ['key' => 'google_client_id'],
                ['value' => $request->google_client_id, 'description' => 'Google Client ID for Local SEO Module']
            );
        }

        if ($request->has('google_client_secret')) {
            \App\Models\SystemSetting::updateOrCreate(
                ['key' => 'google_client_secret'],
                ['value' => $request->google_client_secret, 'description' => 'Google Client Secret for Local SEO Module']
            );
        }

        return redirect()->back()->with('success', 'Pengaturan berhasil disimpan.');
    }

    /**
     * AI: Generate Caption from Topic/Keywords
     */
    public function generateCaption(Request $request)
    {
        $request->validate([
            'topic' => 'required|string|max:500',
            'platform' => 'nullable|string',
            'style' => 'nullable|string|in:formal,casual,persuasive,fun'
        ]);

        // Check and deduct balance
        try {
            AiTransaction::logAndDeduct(
                Auth::id(),
                'Generate Caption',
                100,
                "Topic: {$request->topic}"
            );
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'error' => $e->getMessage()
            ], 402);
        }

        $topic = $request->topic;
        $platform = $request->platform ?? 'facebook';
        $style = $request->style ?? 'casual';

        $styleGuide = [
            'formal' => 'profesional, sopan, dan informatif',
            'casual' => 'santai, friendly, dan relatable',
            'persuasive' => 'persuasif, dengan call-to-action kuat',
            'fun' => 'lucu, menghibur, dengan emoji yang catchy'
        ];

        $prompt = "Kamu adalah social media content creator profesional. Buatkan caption untuk postingan {$platform} dengan gaya {$styleGuide[$style]}.

Topik/Produk: {$topic}

Aturan:
- Maksimal 250 karakter
- Sertakan 3 hashtag relevan
- Gunakan emoji yang sesuai
- Langsung tulis caption tanpa penjelasan tambahan";

        try {
            $response = $this->callGeminiApi($prompt);
            return response()->json([
                'success' => true,
                'caption' => trim($response)
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'error' => 'Gagal generate caption: ' . $e->getMessage()
            ], 500);
        }
    }

    /**
     * AI: Improve/Polish existing content
     */
    public function improveContent(Request $request)
    {
        $request->validate([
            'content' => 'required|string|max:2000',
            'platform' => 'nullable|string'
        ]);

        // Check and deduct balance
        try {
            AiTransaction::logAndDeduct(
                Auth::id(),
                'Improve Content',
                100,
                "Platform: {$request->platform}"
            );
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'error' => $e->getMessage()
            ], 402);
        }

        $content = $request->content;
        $platform = $request->platform ?? 'facebook';

        $prompt = "Kamu adalah editor konten social media profesional. Perbaiki dan tingkatkan caption berikut untuk platform {$platform}:

Caption asli:
\"{$content}\"

Tugas:
1. Perbaiki grammar dan typo
2. Buat lebih engaging dan menarik
3. Tambahkan emoji yang relevan (tidak berlebihan)
4. Tambahkan Call-to-Action jika belum ada
5. Pertahankan makna dan tujuan asli

Berikan HANYA caption yang sudah diperbaiki, tanpa penjelasan.";

        try {
            $response = $this->callGeminiApi($prompt);
            return response()->json([
                'success' => true,
                'improved' => trim($response)
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'error' => 'Gagal memperbaiki konten: ' . $e->getMessage()
            ], 500);
        }
    }

    /**
     * AI: Generate Hashtags
     */
    public function generateHashtags(Request $request)
    {
        $request->validate([
            'content' => 'required|string|max:2000',
            'count' => 'nullable|integer|min:3|max:30'
        ]);

        // Check and deduct balance
        try {
            AiTransaction::logAndDeduct(
                Auth::id(),
                'Generate Hashtags',
                50,
                "Count: {$request->count}"
            );
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'error' => $e->getMessage()
            ], 402);
        }

        $content = $request->content;
        $count = $request->count ?? 10;

        $prompt = "Analisis konten berikut dan berikan {$count} hashtag yang paling relevan dan trending untuk meningkatkan reach di Instagram/Facebook/TikTok:

Konten:
\"{$content}\"

Aturan:
- Berikan hashtag dalam format #hashtag
- Campurkan hashtag populer dan niche
- Pisahkan dengan spasi
- Jangan berikan penjelasan, HANYA hashtag saja

Contoh format output: #bisnis #marketing #tips #viral";

        try {
            $response = $this->callGeminiApi($prompt);
            return response()->json([
                'success' => true,
                'hashtags' => trim($response)
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'error' => 'Gagal generate hashtag: ' . $e->getMessage()
            ], 500);
        }
    }

    /**
     * AI: Generate Image using DALL-E 3
     */
    public function generateImage(Request $request)
    {
        $request->validate([
            'prompt' => 'required|string|max:1000',
        ]);

        // Check and deduct balance
        try {
            AiTransaction::logAndDeduct(
                Auth::id(),
                'Generate Image (DALL-E 3)',
                500,
                "Prompt: {$request->prompt}"
            );
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'error' => $e->getMessage()
            ], 402);
        }

        try {
            $apiKey = config('services.openai.key');
            if (!$apiKey) {
                throw new \Exception('API Key OpenAI tidak dikonfigurasi.');
            }

            $response = Http::withHeaders([
                'Content-Type' => 'application/json',
                'Authorization' => 'Bearer ' . $apiKey,
            ])->timeout(60)->post('https://api.openai.com/v1/images/generations', [
                'model' => 'dall-e-3',
                'prompt' => $request->prompt,
                'n' => 1,
                'size' => '1024x1024',
            ]);

            $result = $response->json();

            if (!isset($result['data'][0]['url'])) {
                Log::error('OpenAI Image Error', $result);
                throw new \Exception($result['error']['message'] ?? 'Gagal generate gambar.');
            }

            $imageUrl = $result['data'][0]['url'];
            
            // Optimized Download using Http client
            $dlResponse = Http::timeout(30)->get($imageUrl);
            if (!$dlResponse->successful()) {
                throw new \Exception('Gagal mendownload gambar dari OpenAI.');
            }
            
            $imageContents = $dlResponse->body();
            
            // GD Optimization: Convert to WebP for much smaller file size
            $sourceImage = imagecreatefromstring($imageContents);
            if ($sourceImage !== false) {
                $filename = 'ai-images/' . uniqid() . '.webp';
                
                // Use output buffering to capture imagewebp output
                ob_start();
                imagewebp($sourceImage, null, 80); // 80% quality is perfect balance
                $webpContents = ob_get_clean();
                imagedestroy($sourceImage);
                
                Storage::disk('public')->put($filename, $webpContents);
                $localUrl = asset('storage/' . $filename);
            } else {
                // Fallback to original PNG if GD fails
                $filename = 'ai-images/' . uniqid() . '.png';
                Storage::disk('public')->put($filename, $imageContents);
                $localUrl = asset('storage/' . $filename);
            }

            return response()->json([
                'success' => true,
                'url' => $localUrl,
                'temp_url' => $imageUrl // Return OpenAI URL for immediate display
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'error' => 'Gagal generate gambar: ' . $e->getMessage()
            ], 500);
        }
    }

    /**
     * AI: Adapt content for multiple platforms
     */
    public function adaptContent(Request $request)
    {
        $request->validate([
            'content' => 'required|string|max:2000',
            'platforms' => 'required|array'
        ]);

        // Check and deduct balance
        try {
            AiTransaction::logAndDeduct(
                Auth::id(),
                'Adapt Content',
                100,
                "Platforms: " . implode(', ', $request->platforms)
            );
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'error' => $e->getMessage()
            ], 402);
        }

        $content = $request->content;
        $platforms = implode(', ', $request->platforms);

        $prompt = "Kamu adalah social media strategist. Adaptasi konten berikut untuk masing-masing platform:

Konten asli:
\"{$content}\"

Platform target: {$platforms}

Untuk setiap platform, berikan versi yang dioptimalkan sesuai karakteristik platform:
- Facebook: Bisa lebih panjang, storytelling, minimal hashtag
- Instagram: Visual-focused, banyak hashtag (10-15), emoji
- Twitter/X: Singkat (max 280 char), catchy, 2-3 hashtag
- TikTok: Trendy, Gen-Z friendly, banyak emoji
- LinkedIn: Profesional, insight-driven

Format output (JSON):
{
  \"facebook\": \"caption untuk facebook\",
  \"instagram\": \"caption untuk instagram\",
  ...
}

Berikan HANYA JSON tanpa penjelasan.";

        try {
            $response = $this->callGeminiApi($prompt);
            // Try to parse as JSON
            $adaptedContent = json_decode($response, true);
            if (json_last_error() !== JSON_ERROR_NONE) {
                // If not valid JSON, return as-is
                return response()->json([
                    'success' => true,
                    'adapted' => ['raw' => trim($response)]
                ]);
            }
            return response()->json([
                'success' => true,
                'adapted' => $adaptedContent
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'error' => 'Gagal adaptasi konten: ' . $e->getMessage()
            ], 500);
        }
    }

    /**
     * Content Bank: Display bulk content generator page
     */
    public function contentBank()
    {
        $user = Auth::user();
        
        $accounts = SocialMediaAccount::where('user_id', $user->id)
            ->where('is_active', true)
            ->get()
            ->groupBy('platform')
            ->map(function($platformAccounts) {
                return $platformAccounts->map(function($account) {
                    return [
                        'id' => $account->id,
                        'account_name' => $account->account_name,
                    ];
                });
            });

        return Inertia::render('SocialMedia/ContentBank', [
            'accounts' => $accounts,
        ]);
    }

    /**
     * AI: Generate multiple contents for Content Bank
     */
    public function bulkGenerateContent(Request $request)
    {
        try {
            $request->validate([
                'topic' => 'required|string|max:500',
                'platform' => 'required|string',
                'count' => 'required|integer|min:1|max:30',
                'style' => 'nullable|string',
                'start_date' => 'required|date',
                'post_time' => 'required|string',
                'interval' => 'required|integer|min:1'
            ]);

            // Check and deduct balance (Rp 100 per content)
            $totalCost = $request->count * 100;
            try {
                AiTransaction::logAndDeduct(
                    Auth::id(),
                    'Bulk Generate Content',
                    $totalCost,
                    "Topic: {$request->topic}, Count: {$request->count}"
                );
            } catch (\Exception $e) {
                return response()->json([
                    'success' => false,
                    'error' => $e->getMessage()
                ], 402);
            }

            $topic = $request->topic;
            $platform = $request->platform;
            $count = $request->count;
            $style = $request->style ?? 'casual';
            $startDate = $request->start_date;
            $postTime = $request->post_time;
            $interval = $request->interval;

            $styleGuide = [
                'formal' => 'profesional dan informatif',
                'casual' => 'santai dan friendly',
                'persuasive' => 'persuasif dengan call-to-action kuat',
                'fun' => 'lucu dan menghibur dengan emoji'
            ];

            $prompt = "Kamu adalah copywriter social media profesional.

TUGAS UTAMA: Buatkan TEPAT {$count} caption Facebook yang BERBEDA tentang \"{$topic}\".

GAYA: {$styleGuide[$style]}

ATURAN:
- Buat SEMUA {$count} caption sekaligus dalam 1 respons
- Setiap caption beda angle (promo, tips, testimoni, storytelling, FOMO, dll)
- Per caption: maksimal 250 karakter + 3 hashtag
- Pakai emoji yang pas
- Tanpa tanda kutip

WAJIB TULIS SEMUA {$count} CAPTION DENGAN FORMAT INI:

1. [caption pertama dengan hashtag]

2. [caption kedua dengan hashtag]

3. [caption ketiga dengan hashtag]

4. [caption keempat dengan hashtag]

5. [caption kelima dengan hashtag]

6. [caption keenam dengan hashtag]

7. [caption ketujuh dengan hashtag]

TULIS SEMUA {$count} CAPTION SEKARANG:";

            $response = $this->callGeminiApi($prompt);
            
            Log::info("Bulk Generate Response: " . substr($response, 0, 500));
            
            // Parse numbered list format
            $captions = [];
            
            // Match patterns like "1. caption" or "1) caption" or just numbered lines
            preg_match_all('/^\s*\d+[\.\)]\s*(.+?)(?=\n\s*\d+[\.\)]|\z)/ms', $response, $matches);
            
            if (!empty($matches[1])) {
                foreach ($matches[1] as $caption) {
                    $cleanCaption = trim($caption);
                    // Remove any leading/trailing quotes or brackets
                    $cleanCaption = trim($cleanCaption, "\"'[]");
                    if (strlen($cleanCaption) > 20) {
                        $captions[] = $cleanCaption;
                    }
                }
            }
            
            // Fallback: try to split by double newlines if numbered parsing failed
            if (count($captions) < 2) {
                $parts = preg_split('/\n\s*\n/', $response);
                $captions = [];
                foreach ($parts as $part) {
                    $clean = preg_replace('/^\s*\d+[\.\)]\s*/', '', trim($part));
                    $clean = trim($clean, "\"'[]");
                    if (strlen($clean) > 20) {
                        $captions[] = $clean;
                    }
                }
            }
            
            // Last fallback: split by single newlines if content is short enough
            if (count($captions) < 2) {
                $lines = explode("\n", $response);
                $captions = [];
                foreach ($lines as $line) {
                    $clean = preg_replace('/^\s*\d+[\.\)]\s*/', '', trim($line));
                    $clean = trim($clean, "\"'[]");
                    if (strlen($clean) > 30 && strlen($clean) < 500) {
                        $captions[] = $clean;
                    }
                }
            }
            
            Log::info("Parsed captions count: " . count($captions));

            // Limit to requested count
            $captions = array_slice($captions, 0, $count);

            // Calculate schedule dates
            $contents = [];
            $currentDate = new \DateTime($startDate);
            
            foreach ($captions as $index => $caption) {
                $scheduleDateTime = clone $currentDate;
                $timeParts = explode(':', $postTime);
                $scheduleDateTime->setTime((int)$timeParts[0], (int)($timeParts[1] ?? 0));
                
                $contents[] = [
                    'text' => trim($caption),
                    'scheduledDate' => $scheduleDateTime->format('d M Y, H:i'),
                    'scheduledDateTime' => $scheduleDateTime->format('Y-m-d\TH:i'),
                    'scheduled' => false
                ];
                
                $currentDate->modify("+{$interval} days");
            }

            return response()->json([
                'success' => true,
                'contents' => $contents
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'error' => 'Gagal generate konten: ' . $e->getMessage()
            ], 500);
        }
    }

    /**
     * Schedule bulk contents from Content Bank
     */
    public function scheduleBulkContent(Request $request)
    {
        try {
            $user = Auth::user();
            $platform = $request->platform;
            $selectedAccountIds = $request->selectedAccountIds ?? [];
            $contents = $request->contents ?? [];
            $scheduledCount = 0;

            // Validate selected accounts
            if (empty($selectedAccountIds)) {
                // Fallback to first active account
                $account = SocialMediaAccount::where('user_id', $user->id)
                    ->where('platform', $platform)
                    ->where('is_active', true)
                    ->first();
                    
                if ($account) {
                    $selectedAccountIds = [$account->id];
                }
            }

            // Verify all selected accounts belong to user
            $validAccountIds = SocialMediaAccount::where('user_id', $user->id)
                ->whereIn('id', $selectedAccountIds)
                ->where('is_active', true)
                ->pluck('id')
                ->toArray();

            if (empty($validAccountIds)) {
                return response()->json([
                    'success' => false,
                    'error' => 'Tidak ada akun ' . $platform . ' yang dipilih atau terhubung.'
                ], 400);
            }

            foreach ($contents as $index => $content) {
                if (!empty($content['text']) && !empty($content['scheduledDateTime'])) {
                    $mediaUrls = [];
                    $mediaType = 'text';

                    // Handle media upload
                    if ($request->hasFile("contents.{$index}.media")) {
                        $file = $request->file("contents.{$index}.media");
                        $path = $file->store('social-media-posts/' . $user->id, 'public');
                        $mediaUrls[] = asset('storage/' . $path);
                        $mediaType = $content['mediaType'] ?? 'image';
                    } elseif (!empty($content['aiImageUrl'])) {
                        $mediaUrls[] = $content['aiImageUrl'];
                        $mediaType = 'image';
                    }

                    SocialMediaPost::create([
                        'user_id' => $user->id,
                        'title' => 'Bank Konten - ' . date('d M Y'),
                        'content' => $content['text'],
                        'media_type' => $mediaType,
                        'media_urls' => $mediaUrls,
                        'platforms' => [$platform],
                        'selected_accounts' => $validAccountIds, // Now supports multiple accounts
                        'status' => 'scheduled',
                        'scheduled_at' => \Carbon\Carbon::parse($content['scheduledDateTime']),
                    ]);
                    $scheduledCount++;
                }
            }

            $accountCount = count($validAccountIds);
            return response()->json([
                'success' => true,
                'scheduled_count' => $scheduledCount,
                'account_count' => $accountCount,
                'message' => "{$scheduledCount} konten dijadwalkan ke {$accountCount} akun"
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'error' => $e->getMessage()
            ], 500);
        }
    }

    /**
     * AI: Suggest optimal posting time
     */
    public function suggestPostingTime(Request $request)
    {
        try {
            // Check and deduct balance
            try {
                AiTransaction::logAndDeduct(
                    Auth::id(),
                    'Suggest Posting Time',
                    50,
                    "Platform: {$request->platform}"
                );
            } catch (\Exception $e) {
                return response()->json([
                    'success' => false,
                    'error' => $e->getMessage()
                ], 402);
            }

            $platform = $request->platform ?? 'facebook';

            // Best posting times based on general research
            $bestTimes = [
                'facebook' => [
                    'best_days' => ['Rabu', 'Kamis', 'Jumat'],
                    'best_days_en' => ['Wednesday', 'Thursday', 'Friday'],
                    'best_hours' => ['09:00', '13:00', '16:00'],
                    'avoid' => 'Senin pagi, weekend malam'
                ],
                'instagram' => [
                    'best_days' => ['Selasa', 'Rabu', 'Jumat'],
                    'best_days_en' => ['Tuesday', 'Wednesday', 'Friday'],
                    'best_hours' => ['11:00', '14:00', '19:00'],
                    'avoid' => 'Senin, Minggu siang'
                ],
                'twitter' => [
                    'best_days' => ['Selasa', 'Rabu', 'Kamis'],
                    'best_days_en' => ['Tuesday', 'Wednesday', 'Thursday'],
                    'best_hours' => ['08:00', '12:00', '17:00'],
                    'avoid' => 'Weekend'
                ],
                'tiktok' => [
                    'best_days' => ['Selasa', 'Kamis', 'Jumat'],
                    'best_days_en' => ['Tuesday', 'Thursday', 'Friday'],
                    'best_hours' => ['19:00', '21:00', '22:00'],
                    'avoid' => 'Pagi hari kerja'
                ],
                'linkedin' => [
                    'best_days' => ['Selasa', 'Rabu', 'Kamis'],
                    'best_days_en' => ['Tuesday', 'Wednesday', 'Thursday'],
                    'best_hours' => ['07:00', '12:00', '17:00'],
                    'avoid' => 'Weekend, malam hari'
                ]
            ];

            $suggestion = $bestTimes[$platform] ?? $bestTimes['facebook'];
            
            // Calculate next best day using English day name
            $nextDay = now()->next($suggestion['best_days_en'][0]);
            $recommendedTime = $nextDay->setTimeFromTimeString($suggestion['best_hours'][0])->format('Y-m-d H:i');

            return response()->json([
                'success' => true,
                'platform' => $platform,
                'suggestion' => [
                    'best_days' => $suggestion['best_days'],
                    'best_hours' => $suggestion['best_hours'],
                    'avoid' => $suggestion['avoid']
                ],
                'recommended_time' => $recommendedTime
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'error' => $e->getMessage()
            ], 500);
        }
    }

    /**
     * Helper: Call Gemini API with Key Rotation (same as existing system)
     */
    private function callGeminiApi(string $prompt): string
    {
        // Get all active Gemini keys, prioritized by least errors and oldest usage
        $keys = \Modules\SettingAi\Models\AiApiKey::where('provider', 'gemini')
            ->where('is_active', true)
            ->orderBy('error_count', 'asc')
            ->orderBy('last_used_at', 'asc')
            ->get();

        // Fallback to ENV key if no DB keys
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
                // Update last_used_at for rotation
                $dbKey->update([
                    'last_used_at' => now(),
                    'usage_count' => ($dbKey->usage_count ?? 0) + 1
                ]);

                $response = $this->attemptGeminiRequest($prompt, $dbKey->api_key);
                
                // Reset error_count on success
                if ($dbKey->error_count > 0) {
                    $dbKey->update(['error_count' => 0]);
                }

                return $response;
            } catch (\Exception $e) {
                $lastError = $e->getMessage();
                Log::warning("Gemini Key ID {$dbKey->id} failed for Social Media: " . $lastError);
                
                // Increment error count
                $dbKey->increment('error_count');
                
                // Try next key
                continue;
            }
        }

        throw new \Exception($lastError ?: 'Semua API Key Gemini sedang tidak tersedia. Silakan coba lagi nanti.');
    }

    /**
     * Helper: Attempt single Gemini API request
     */
    private function attemptGeminiRequest(string $prompt, string $apiKey): string
    {
        $model = 'gemini-flash-latest'; // Same model as WhatsApp system
        $url = "https://generativelanguage.googleapis.com/v1beta/models/{$model}:generateContent?key={$apiKey}";

        $response = Http::timeout(60)->withHeaders([
            'Content-Type' => 'application/json',
        ])->post($url, [
            'contents' => [
                [
                    'parts' => [
                        ['text' => $prompt]
                    ]
                ]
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

    /**
     * Display the analytics dashboard
     */
    public function analytics()
    {
        $user = Auth::user();
        $isSuperAdmin = $user->role_id == 1;

        // If Super Admin, show aggregated data or allow switching between users
        // For now, let's focus on current user's data
        $trends = PostAnalytics::getTrends($user->id);
        $bestPosts = PostAnalytics::getBestPosts($user->id);
        $breakdown = PostAnalytics::getPlatformBreakdown($user->id);

        return Inertia::render('SocialMedia/Analytics', [
            'trends' => $trends,
            'bestPosts' => $bestPosts,
            'breakdown' => $breakdown,
            'isSuperAdmin' => $isSuperAdmin
        ]);
    }

    /**
     * Display the content calendar view
     */
    public function calendar()
    {
        $user = Auth::user();
        
        // Fetch all posts (scheduled and posted) for the calendar
        $posts = SocialMediaPost::where('user_id', $user->id)
            ->select('id', 'title', 'content', 'platforms', 'status', 'scheduled_at', 'posted_at')
            ->get();

        // Format for FullCalendar
        $events = $posts->map(function($post) {
            $start = $post->status === 'scheduled' ? $post->scheduled_at : $post->posted_at;
            $platform = is_array($post->platforms) ? $post->platforms[0] : 'unknown';
            
            return [
                'id' => $post->id,
                'title' => $platform . ': ' . substr(strip_tags($post->content), 0, 30),
                'start' => $start,
                'className' => 'event-' . $platform,
                'extendedProps' => [
                    'status' => $post->status,
                    'platforms' => $post->platforms,
                    'content' => $post->content
                ]
            ];
        });

        return Inertia::render('SocialMedia/Calendar', [
            'events' => $events
        ]);
    }

    /**
     * Reschedule a post (drag-and-drop)
     */
    public function reschedulePost(Request $request, $id)
    {
        $post = SocialMediaPost::where('user_id', Auth::id())->findOrFail($id);
        
        $request->validate([
            'scheduled_at' => 'required|date'
        ]);

        $post->update([
            'scheduled_at' => $request->scheduled_at,
            'status' => 'scheduled' // Reset to scheduled if it was posted (optional logic)
        ]);

        return response()->json([
            'success' => true,
            'message' => 'Postingan berhasil dijadwal ulang'
        ]);
    }

    /**
     * Fetch/Update analytics for a post (Mock for now)
     */
    public function fetchAnalytics(Request $request, $id)
    {
        $post = SocialMediaPost::where('user_id', Auth::id())->findOrFail($id);
        
        // In a real app, we would call Facebook/Instagram API here
        // For demonstration, we'll generate random engagement
        foreach ($post->platforms as $platform) {
            PostAnalytics::updateMetrics($post->id, $platform, [
                'likes' => rand(10, 500),
                'comments' => rand(2, 50),
                'shares' => rand(0, 20),
                'views' => rand(1000, 5000),
            ]);
        }

        return redirect()->back()->with('success', 'Data statistik berhasil diperbarui');
    }

    /**
     * Upload media for social media posts
     */
    public function uploadMedia(Request $request)
    {
        $request->validate([
            'file' => 'required|file|mimes:jpg,jpeg,png,mp4|max:51200', // Max 50MB
        ]);

        try {
            $user = Auth::user();
            $file = $request->file('file');
            
            // Determine folder based on mime type
            $type = str_contains($file->getMimeType(), 'video') ? 'video' : 'image';
            $path = $file->store('social-media/' . $user->id, 'public');
            $url = asset('storage/' . $path);

            return response()->json([
                'success' => true,
                'url' => $url,
                'type' => $type,
                'path' => $path
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'error' => 'Gagal mengupload media: ' . $e->getMessage()
            ], 500);
        }
    }

    /**
     * Connect Telegram bot
     */
    public function connectTelegram(Request $request)
    {
        $validated = $request->validate([
            'bot_token' => 'required|string',
            'chat_id' => 'nullable|string', // Channel/Group ID (e.g., @channelname or -100123456789)
        ]);

        try {
            $telegramService = new \App\Services\SocialMedia\TelegramService();
            
            // Validate token and get bot info
            $botInfo = $telegramService->getBotInfo($validated['bot_token']);
            
            if (!$botInfo) {
                return response()->json([
                    'success' => false,
                    'message' => 'Token bot tidak valid. Pastikan Anda memasukkan token yang benar dari BotFather.',
                ], 400);
            }

            $user = Auth::user();

            // Check if this specific bot+channel combination already connected for this user
            $existing = SocialMediaAccount::where('user_id', $user->id)
                ->where('platform', 'telegram')
                ->where('bot_username', '@' . $botInfo['username'])
                ->where('account_id', $validated['chat_id'] ?? '')
                ->first();

            if ($existing) {
                return response()->json([
                    'success' => false,
                    'message' => 'Bot dengan channel ini sudah terhubung ke akun Anda.',
                ], 400);
            }

            // Fetch chat title and photo
            $chatName = $botInfo['first_name'];
            $profilePicture = null;
            if (!empty($validated['chat_id'])) {
                $chatInfo = $telegramService->getChatInfo($validated['bot_token'], $validated['chat_id']);
                if ($chatInfo) {
                    if (!empty($chatInfo['title'])) {
                        $chatName = $chatInfo['title'];
                    } elseif (!empty($chatInfo['first_name'])) {
                        $chatName = $chatInfo['first_name'] . (!empty($chatInfo['last_name']) ? ' ' . $chatInfo['last_name'] : '');
                    }

                    if (!empty($chatInfo['photo'])) {
                        $profilePicture = $telegramService->downloadChatPhoto($validated['bot_token'], $chatInfo['photo']);
                    }
                }
            }

            // Create account
            $account = SocialMediaAccount::create([
                'user_id' => $user->id,
                'platform' => 'telegram',
                'account_name' => $chatName,
                'account_id' => $validated['chat_id'] ?? '',
                'profile_picture' => $profilePicture,
                'bot_token' => $validated['bot_token'],
                'bot_username' => '@' . $botInfo['username'],
                'bot_name' => $botInfo['first_name'],
                'is_active' => true,
                'last_synced_at' => now(),
            ]);

            return response()->json([
                'success' => true,
                'message' => 'Bot Telegram berhasil terhubung!',
                'account' => [
                    'id' => $account->id,
                    'platform' => $account->platform,
                    'account_name' => $account->account_name,
                    'bot_username' => $account->bot_username,
                ],
            ]);
        } catch (\Exception $e) {
            Log::error('Telegram connection failed', [
                'error' => $e->getMessage(),
                'user_id' => Auth::id(),
            ]);

            return response()->json([
                'success' => false,
                'message' => 'Gagal menghubungkan bot: ' . $e->getMessage(),
            ], 500);
        }
    }

    /**
     * Disconnect Telegram bot
     */
    public function disconnectTelegram($accountId)
    {
        try {
            $user = Auth::user();
            $account = SocialMediaAccount::where('id', $accountId)
                ->where('user_id', $user->id)
                ->where('platform', 'telegram')
                ->firstOrFail();

            $account->delete();

            return response()->json([
                'success' => true,
                'message' => 'Bot Telegram berhasil diputuskan.',
            ]);
        } catch (\Exception $e) {
            Log::error('Telegram disconnection failed', [
                'account_id' => $accountId,
                'error' => $e->getMessage(),
            ]);

            return response()->json([
                'success' => false,
                'message' => 'Gagal memutuskan bot: ' . $e->getMessage(),
            ], 500);
        }
    }

    /**
     * Update Telegram channel/group ID
     */
    public function updateTelegramChannel(Request $request, $accountId)
    {
        $validated = $request->validate([
            'chat_id' => 'required|string',
        ]);

        try {
            $user = Auth::user();
            $account = SocialMediaAccount::where('id', $accountId)
                ->where('user_id', $user->id)
                ->where('platform', 'telegram')
                ->firstOrFail();

            // Fetch actual chat name and photo if possible
            $accountName = $account->bot_name;
            $profilePicture = $account->profile_picture;
            $telegramService = new \App\Services\SocialMedia\TelegramService();
            $chatInfo = $telegramService->getChatInfo($account->bot_token, $validated['chat_id']);
            
            if ($chatInfo) {
                if (!empty($chatInfo['title'])) {
                    $accountName = $chatInfo['title'];
                } elseif (!empty($chatInfo['first_name'])) {
                    $accountName = $chatInfo['first_name'] . (!empty($chatInfo['last_name']) ? ' ' . $chatInfo['last_name'] : '');
                }

                if (!empty($chatInfo['photo'])) {
                    $profilePicture = $telegramService->downloadChatPhoto($account->bot_token, $chatInfo['photo']);
                }
            }

            $account->update([
                'account_id' => $validated['chat_id'],
                'account_name' => $accountName,
                'profile_picture' => $profilePicture,
            ]);

            return response()->json([
                'success' => true,
            'message' => 'Channel/Group berhasil diperbarui.',
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Gagal memperbarui channel: ' . $e->getMessage(),
            ], 500);
        }
    } // This closing brace was missing
    /**
     * Duplicate Telegram account for another channel
     */
    public function duplicateTelegramAccount(Request $request, $accountId)
    {
        $validated = $request->validate([
            'chat_id' => 'required|string',
        ]);

        try {
            $user = Auth::user();
            $original = SocialMediaAccount::where('id', $accountId)
                ->where('user_id', $user->id)
                ->where('platform', 'telegram')
                ->firstOrFail();

            // Check if this combination already exists
            $existing = SocialMediaAccount::where('user_id', $user->id)
                ->where('platform', 'telegram')
                ->where('bot_username', $original->bot_username)
                ->where('account_id', $validated['chat_id'])
                ->first();

            if ($existing) {
                return response()->json([
                    'success' => false,
                    'message' => 'Channel ini sudah terdaftar untuk bot ini.',
                ], 400);
            }

            // Fetch actual chat name and photo for the new channel
            $accountName = $original->bot_name;
            $profilePicture = null;
            $telegramService = new \App\Services\SocialMedia\TelegramService();
            $chatInfo = $telegramService->getChatInfo($original->bot_token, $validated['chat_id']);
            
            if ($chatInfo) {
                if (!empty($chatInfo['title'])) {
                    $accountName = $chatInfo['title'];
                } elseif (!empty($chatInfo['first_name'])) {
                    $accountName = $chatInfo['first_name'] . (!empty($chatInfo['last_name']) ? ' ' . $chatInfo['last_name'] : '');
                }

                if (!empty($chatInfo['photo'])) {
                    $profilePicture = $telegramService->downloadChatPhoto($original->bot_token, $chatInfo['photo']);
                }
            }

            // Create new record inheriting bot data
            $newAccount = SocialMediaAccount::create([
                'user_id' => $user->id,
                'platform' => 'telegram',
                'account_name' => $accountName,
                'account_id' => $validated['chat_id'],
                'profile_picture' => $profilePicture,
                'bot_token' => $original->bot_token, // This will be encrypted by the model mutator
                'bot_username' => $original->bot_username,
                'bot_name' => $original->bot_name,
                'is_active' => true,
                'last_synced_at' => now(),
            ]);

            Log::info('Duplicate Telegram account result', [
                'success' => true,
                'original_account_id' => $original->id,
                'new_account_id' => $newAccount->id,
                'chat_id' => $validated['chat_id'],
                'user_id' => $user->id,
            ]);

            return response()->json([
                'success' => true,
                'message' => 'Channel tambahan berhasil didaftarkan!',
            ]);
        } catch (\Exception $e) {
            Log::error('Gagal menambah channel telegram', [
                'error' => $e->getMessage(),
                'account_id' => $accountId,
                'user_id' => Auth::id(),
            ]);

            return response()->json([
                'success' => false,
                'message' => 'Gagal menambah channel: ' . $e->getMessage(),
            ], 500);
        }
    }
}
