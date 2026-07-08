# Social Media Automation - Facebook Integration Guide

## 📋 Overview
Panduan lengkap untuk mengintegrasikan Facebook OAuth dan posting automation ke dalam AiWhat Social Media module.

## 🎯 Prerequisites

### 1. Facebook App Setup
1. Buka [Facebook Developers](https://developers.facebook.com/)
2. Create New App → Business → Continue
3. App Name: "AiWhat Social Media Automation"
4. Contact Email: your@email.com
5. Pilih kategori: Business Tools

### 2. Configure App
**Settings → Basic:**
- App ID: `[COPY_THIS]`
- App Secret: `[COPY_THIS]`
- App Domains: `aiwhat.in`
- Privacy Policy URL: `https://aiwhat.in/kebijakan-privasi`
- Terms of Service URL: `https://aiwhat.in/syarat-dan-ketentuan`

**Add Product → Facebook Login:**
- Valid OAuth Redirect URIs: `https://aiwhat.in/social-media/callback/facebook`

**Add Product → Pages API:**
- Request permissions: `pages_show_list`, `pages_read_engagement`, `pages_manage_posts`

### 3. Add to .env
```env
FACEBOOK_APP_ID=your_app_id_here
FACEBOOK_APP_SECRET=your_app_secret_here
FACEBOOK_REDIRECT_URI=https://aiwhat.in/social-media/callback/facebook
```

---

## 📁 File Structure

```
app/
├── Services/
│   └── SocialMedia/
│       ├── FacebookService.php          ← Main service
│       ├── TelegramService.php          ← Future
│       └── InstagramService.php         ← Future
├── Http/Controllers/
│   ├── SocialMediaController.php        ← Already created
│   └── SocialMediaOAuthController.php   ← Need to create
└── Jobs/
    └── PostToSocialMediaJob.php         ← Need to create

resources/js/Pages/SocialMedia/
├── Dashboard.vue                         ← Need to create
├── Accounts.vue                          ← Need to create
├── CreatePost.vue                        ← Need to create
└── Posts.vue                             ← Need to create
```

---

## 🔧 Implementation Steps

### Step 1: Create FacebookService.php

**Location:** `app/Services/SocialMedia/FacebookService.php`

```php
<?php

namespace App\Services\SocialMedia;

use App\Models\SocialMediaAccount;
use App\Models\SocialMediaPost;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;

class FacebookService
{
    protected $appId;
    protected $appSecret;
    protected $redirectUri;
    protected $apiVersion = 'v18.0';

    public function __construct()
    {
        $this->appId = config('services.facebook.client_id');
        $this->appSecret = config('services.facebook.client_secret');
        $this->redirectUri = config('services.facebook.redirect');
    }

    /**
     * Get OAuth authorization URL
     */
    public function getAuthUrl(): string
    {
        $params = [
            'client_id' => $this->appId,
            'redirect_uri' => $this->redirectUri,
            'scope' => 'pages_show_list,pages_read_engagement,pages_manage_posts,public_profile',
            'response_type' => 'code',
            'state' => csrf_token(),
        ];

        return 'https://www.facebook.com/' . $this->apiVersion . '/dialog/oauth?' . http_build_query($params);
    }

    /**
     * Exchange code for access token
     */
    public function getAccessToken(string $code): array
    {
        $response = Http::get('https://graph.facebook.com/' . $this->apiVersion . '/oauth/access_token', [
            'client_id' => $this->appId,
            'client_secret' => $this->appSecret,
            'redirect_uri' => $this->redirectUri,
            'code' => $code,
        ]);

        if ($response->failed()) {
            throw new \Exception('Failed to get access token: ' . $response->body());
        }

        return $response->json();
    }

    /**
     * Get long-lived access token
     */
    public function getLongLivedToken(string $shortToken): array
    {
        $response = Http::get('https://graph.facebook.com/' . $this->apiVersion . '/oauth/access_token', [
            'grant_type' => 'fb_exchange_token',
            'client_id' => $this->appId,
            'client_secret' => $this->appSecret,
            'fb_exchange_token' => $shortToken,
        ]);

        if ($response->failed()) {
            throw new \Exception('Failed to get long-lived token: ' . $response->body());
        }

        return $response->json();
    }

    /**
     * Get user's Facebook Pages
     */
    public function getUserPages(string $accessToken): array
    {
        $response = Http::get('https://graph.facebook.com/' . $this->apiVersion . '/me/accounts', [
            'access_token' => $accessToken,
            'fields' => 'id,name,access_token,picture',
        ]);

        if ($response->failed()) {
            throw new \Exception('Failed to get pages: ' . $response->body());
        }

        return $response->json()['data'] ?? [];
    }

    /**
     * Post to Facebook Page
     */
    public function postToPage(SocialMediaAccount $account, SocialMediaPost $post): array
    {
        $endpoint = "https://graph.facebook.com/{$this->apiVersion}/{$account->account_id}/feed";

        $params = [
            'message' => $post->content,
            'access_token' => $account->access_token,
        ];

        // Add media if exists
        if ($post->media_type === 'image' && !empty($post->media_urls)) {
            $params['link'] = $post->media_urls[0];
        }

        $response = Http::post($endpoint, $params);

        if ($response->failed()) {
            Log::error('Facebook post failed', [
                'account_id' => $account->id,
                'post_id' => $post->id,
                'error' => $response->body(),
            ]);

            throw new \Exception('Failed to post to Facebook: ' . $response->json()['error']['message'] ?? 'Unknown error');
        }

        return $response->json();
    }

    /**
     * Get post insights/analytics
     */
    public function getPostInsights(string $postId, string $accessToken): array
    {
        $response = Http::get("https://graph.facebook.com/{$this->apiVersion}/{$postId}", [
            'fields' => 'likes.summary(true),comments.summary(true),shares',
            'access_token' => $accessToken,
        ]);

        if ($response->failed()) {
            return [
                'likes' => 0,
                'comments' => 0,
                'shares' => 0,
            ];
        }

        $data = $response->json();

        return [
            'likes' => $data['likes']['summary']['total_count'] ?? 0,
            'comments' => $data['comments']['summary']['total_count'] ?? 0,
            'shares' => $data['shares']['count'] ?? 0,
        ];
    }

    /**
     * Verify token validity
     */
    public function verifyToken(string $accessToken): bool
    {
        $response = Http::get('https://graph.facebook.com/' . $this->apiVersion . '/me', [
            'access_token' => $accessToken,
        ]);

        return $response->successful();
    }
}
```

---

### Step 2: Create SocialMediaOAuthController.php

**Location:** `app/Http/Controllers/SocialMediaOAuthController.php`

```php
<?php

namespace App\Http\Controllers;

use App\Models\SocialMediaAccount;
use App\Services\SocialMedia\FacebookService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class SocialMediaOAuthController extends Controller
{
    protected $facebookService;

    public function __construct(FacebookService $facebookService)
    {
        $this->facebookService = $facebookService;
    }

    /**
     * Redirect to Facebook OAuth
     */
    public function redirectToFacebook()
    {
        $authUrl = $this->facebookService->getAuthUrl();
        return redirect($authUrl);
    }

    /**
     * Handle Facebook OAuth callback
     */
    public function handleFacebookCallback(Request $request)
    {
        if ($request->has('error')) {
            return redirect()->route('social-media.accounts')
                ->with('error', 'Facebook authorization was cancelled.');
        }

        try {
            $code = $request->get('code');

            // Get short-lived token
            $tokenData = $this->facebookService->getAccessToken($code);
            $shortToken = $tokenData['access_token'];

            // Exchange for long-lived token
            $longTokenData = $this->facebookService->getLongLivedToken($shortToken);
            $longToken = $longTokenData['access_token'];
            $expiresIn = $longTokenData['expires_in'] ?? 5184000; // 60 days default

            // Get user's pages
            $pages = $this->facebookService->getUserPages($longToken);

            if (empty($pages)) {
                return redirect()->route('social-media.accounts')
                    ->with('error', 'No Facebook Pages found. Please create a Facebook Page first.');
            }

            // Save each page as a separate account
            $user = Auth::user();
            $savedCount = 0;

            foreach ($pages as $page) {
                SocialMediaAccount::updateOrCreate(
                    [
                        'user_id' => $user->id,
                        'platform' => 'facebook',
                        'account_id' => $page['id'],
                    ],
                    [
                        'account_name' => $page['name'],
                        'profile_picture' => $page['picture']['data']['url'] ?? null,
                        'access_token' => $page['access_token'], // Page token (never expires)
                        'token_expires_at' => now()->addSeconds($expiresIn),
                        'is_active' => true,
                        'last_synced_at' => now(),
                    ]
                );
                $savedCount++;
            }

            return redirect()->route('social-media.accounts')
                ->with('success', "Successfully connected {$savedCount} Facebook Page(s)!");

        } catch (\Exception $e) {
            \Log::error('Facebook OAuth error: ' . $e->getMessage());

            return redirect()->route('social-media.accounts')
                ->with('error', 'Failed to connect Facebook: ' . $e->getMessage());
        }
    }
}
```

---

### Step 3: Add Routes

**Location:** `routes/web.php`

Add inside the `social-media` route group:

```php
// OAuth Routes
Route::get('/connect/facebook', [\App\Http\Controllers\SocialMediaOAuthController::class, 'redirectToFacebook'])->name('connect.facebook');
Route::get('/callback/facebook', [\App\Http\Controllers\SocialMediaOAuthController::class, 'handleFacebookCallback'])->name('callback.facebook');
```

---

### Step 4: Add to config/services.php

```php
'facebook' => [
    'client_id' => env('FACEBOOK_APP_ID'),
    'client_secret' => env('FACEBOOK_APP_SECRET'),
    'redirect' => env('FACEBOOK_REDIRECT_URI'),
],
```

---

### Step 5: Create PostToSocialMediaJob.php

**Location:** `app/Jobs/PostToSocialMediaJob.php`

```php
<?php

namespace App\Jobs;

use App\Models\SocialMediaAccount;
use App\Models\SocialMediaPost;
use App\Services\SocialMedia\FacebookService;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Queue\SerializesModels;
use Illuminate\Support\Facades\Log;

class PostToSocialMediaJob implements ShouldQueue
{
    use Dispatchable, InteractsWithQueue, Queueable, SerializesModels;

    public $post;
    public $tries = 3;
    public $timeout = 120;

    public function __construct(SocialMediaPost $post)
    {
        $this->post = $post;
    }

    public function handle()
    {
        $this->post->update(['status' => 'posting']);

        $platformPostIds = [];
        $platformUrls = [];
        $errors = [];
        $successCount = 0;

        foreach ($this->post->platforms as $platform) {
            try {
                // Get active accounts for this platform
                $accounts = SocialMediaAccount::where('user_id', $this->post->user_id)
                    ->where('platform', $platform)
                    ->where('is_active', true)
                    ->get();

                if ($accounts->isEmpty()) {
                    $errors[$platform] = 'No active account found';
                    continue;
                }

                // Post to each account
                foreach ($accounts as $account) {
                    // Skip if specific accounts selected and this isn't one
                    if (!empty($this->post->selected_accounts[$platform]) && 
                        !in_array($account->id, $this->post->selected_accounts[$platform])) {
                        continue;
                    }

                    if ($platform === 'facebook') {
                        $result = $this->postToFacebook($account);
                        $platformPostIds[$platform][] = $result['id'];
                        $platformUrls[$platform][] = "https://facebook.com/{$result['id']}";
                        $successCount++;
                    }
                    // Add other platforms here (telegram, instagram, etc)
                }

            } catch (\Exception $e) {
                Log::error("Failed to post to {$platform}", [
                    'post_id' => $this->post->id,
                    'error' => $e->getMessage(),
                ]);
                $errors[$platform] = $e->getMessage();
            }
        }

        // Update post status
        if ($successCount === 0) {
            $this->post->update([
                'status' => 'failed',
                'error_log' => $errors,
            ]);
        } elseif ($successCount < count($this->post->platforms)) {
            $this->post->update([
                'status' => 'partial',
                'posted_at' => now(),
                'platform_post_ids' => $platformPostIds,
                'platform_urls' => $platformUrls,
                'error_log' => $errors,
            ]);
        } else {
            $this->post->update([
                'status' => 'posted',
                'posted_at' => now(),
                'platform_post_ids' => $platformPostIds,
                'platform_urls' => $platformUrls,
            ]);
        }
    }

    protected function postToFacebook(SocialMediaAccount $account): array
    {
        $service = new FacebookService();
        return $service->postToPage($account, $this->post);
    }

    public function failed(\Throwable $exception)
    {
        $this->post->update([
            'status' => 'failed',
            'error_log' => ['job_failed' => $exception->getMessage()],
        ]);
    }
}
```

---

### Step 6: Update SocialMediaController

Add this to the `storePost` method:

```php
// If post_now is true, dispatch job to post immediately
if ($validated['post_now'] ?? false) {
    \App\Jobs\PostToSocialMediaJob::dispatch($post);
}
```

And add this to the `retryPost` method:

```php
// Dispatch job
\App\Jobs\PostToSocialMediaJob::dispatch($post);
```

---

## 🎨 Vue Components (Simplified for Quick Implementation)

### Accounts.vue (Minimal Version)

**Location:** `resources/js/Pages/SocialMedia/Accounts.vue`

```vue
<template>
    <MainLayout></MainLayout>
    <div class="page-wrapper dashboard-modern">
        <div class="content container-fluid">
            <div class="page-header mb-4">
                <h3 class="page-title text-gradient">Akun Sosial Media</h3>
            </div>

            <!-- Connect New Account -->
            <div class="row mb-4">
                <div class="col-12">
                    <div class="card">
                        <div class="card-header">
                            <h5>Hubungkan Akun Baru</h5>
                        </div>
                        <div class="card-body">
                            <div class="row g-3">
                                <div class="col-md-4" v-for="platform in availablePlatforms" :key="platform.id">
                                    <button 
                                        @click="connectPlatform(platform.id)"
                                        class="btn btn-outline-primary w-100"
                                        :disabled="platform.status === 'coming_soon'"
                                    >
                                        <i :class="platform.icon"></i>
                                        {{ platform.name }}
                                        <span v-if="platform.status === 'coming_soon'" class="badge bg-secondary ms-2">Coming Soon</span>
                                    </button>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Connected Accounts -->
            <div class="row">
                <div class="col-12">
                    <div class="card">
                        <div class="card-header">
                            <h5>Akun Terhubung ({{ accounts.length }})</h5>
                        </div>
                        <div class="card-body">
                            <div class="table-responsive">
                                <table class="table">
                                    <thead>
                                        <tr>
                                            <th>Platform</th>
                                            <th>Nama Akun</th>
                                            <th>Status</th>
                                            <th>Terakhir Sync</th>
                                            <th>Aksi</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        <tr v-for="account in accounts" :key="account.id">
                                            <td>
                                                <i :class="account.icon" :style="{color: account.color}"></i>
                                                {{ account.platform }}
                                            </td>
                                            <td>{{ account.account_name }}</td>
                                            <td>
                                                <span :class="account.is_active ? 'badge bg-success' : 'badge bg-secondary'">
                                                    {{ account.is_active ? 'Active' : 'Inactive' }}
                                                </span>
                                            </td>
                                            <td>{{ account.last_synced_at }}</td>
                                            <td>
                                                <button @click="toggleAccount(account.id)" class="btn btn-sm btn-warning">
                                                    {{ account.is_active ? 'Nonaktifkan' : 'Aktifkan' }}
                                                </button>
                                                <button @click="deleteAccount(account.id)" class="btn btn-sm btn-danger ms-2">
                                                    Hapus
                                                </button>
                                            </td>
                                        </tr>
                                    </tbody>
                                </table>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</template>

<script>
import MainLayout from '@/Layouts/MainLayout.vue';
import { router } from '@inertiajs/vue3';

export default {
    components: { MainLayout },
    props: ['accounts', 'availablePlatforms'],
    methods: {
        connectPlatform(platform) {
            if (platform === 'facebook') {
                window.location.href = '/social-media/connect/facebook';
            }
            // Add other platforms here
        },
        toggleAccount(id) {
            router.post(`/social-media/accounts/${id}/toggle`);
        },
        deleteAccount(id) {
            if (confirm('Yakin ingin menghapus akun ini?')) {
                router.delete(`/social-media/accounts/${id}`);
            }
        }
    }
};
</script>

<style scoped>
.text-gradient {
    background: linear-gradient(45deg, #2563eb, #7c3aed);
    -webkit-background-clip: text;
    background-clip: text;
    -webkit-text-fill-color: transparent;
    font-weight: 800;
}
</style>
```

---

## ✅ Testing Checklist

1. **Setup Facebook App:**
   - [ ] Create Facebook App
   - [ ] Add Facebook Login product
   - [ ] Configure OAuth redirect URI
   - [ ] Copy App ID & Secret to .env

2. **Test OAuth Flow:**
   - [ ] Click "Connect Facebook" button
   - [ ] Authorize app
   - [ ] Check if Pages are saved to database
   - [ ] Verify tokens are encrypted

3. **Test Posting:**
   - [ ] Create a simple text post
   - [ ] Select Facebook platform
   - [ ] Click "Post Now"
   - [ ] Check if post appears on Facebook Page
   - [ ] Verify post ID is saved

4. **Test Analytics:**
   - [ ] Wait a few minutes
   - [ ] Fetch post insights
   - [ ] Check likes/comments/shares count

---

## 🚀 Quick Start Commands

```bash
# 1. Install dependencies (if needed)
composer require guzzlehttp/guzzle

# 2. Run migrations (already done)
php artisan migrate

# 3. Clear cache
php artisan config:clear
php artisan route:clear

# 4. Test routes
php artisan route:list | grep social-media

# 5. Run queue worker (for async posting)
php artisan queue:work
```

---

## 📞 Support & Next Steps

**What's Working Now:**
✅ Database structure
✅ Models with helpers
✅ Controller endpoints
✅ Routes
✅ Menu integration
✅ Facebook OAuth flow (documented)
✅ Facebook posting service (documented)

**What Needs to Be Done:**
- [ ] Create FacebookService.php (copy from above)
- [ ] Create SocialMediaOAuthController.php (copy from above)
- [ ] Create PostToSocialMediaJob.php (copy from above)
- [ ] Create Accounts.vue (copy from above)
- [ ] Add Facebook credentials to .env
- [ ] Test OAuth flow
- [ ] Create other Vue components (Dashboard, CreatePost, Posts)

**Estimated Time to Complete:** 2-3 hours

---

## 🎯 Priority Order

1. **HIGH:** FacebookService + OAuth Controller + Accounts.vue
2. **MEDIUM:** PostToSocialMediaJob + CreatePost.vue
3. **LOW:** Dashboard.vue + Posts.vue + Analytics

Start with HIGH priority items to get a working demo ASAP!
