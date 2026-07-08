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
        // Try to get from Database first, then fallback to .env config
        $this->appId = \App\Models\SystemSetting::where('key', 'facebook_app_id')->value('value') 
                       ?? config('services.facebook.client_id');

        $this->appSecret = \App\Models\SystemSetting::where('key', 'facebook_app_secret')->value('value') 
                           ?? config('services.facebook.client_secret');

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
            'scope' => 'pages_show_list,pages_read_engagement,pages_manage_posts,pages_manage_metadata,pages_manage_engagement,public_profile',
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
    /**
     * Post a reply to a comment
     */
    public function replyToComment(SocialMediaAccount $account, string $commentId, string $message): array
    {
        $endpoint = "https://graph.facebook.com/{$this->apiVersion}/{$commentId}/comments";

        $response = Http::post($endpoint, [
            'message' => $message,
            'access_token' => $account->access_token,
        ]);

        if ($response->failed()) {
            Log::error('Facebook comment reply failed', [
                'account_id' => $account->id,
                'comment_id' => $commentId,
                'error' => $response->body(),
            ]);

            throw new \Exception('Failed to reply to comment: ' . ($response->json()['error']['message'] ?? 'Unknown error'));
        }

        return $response->json();
    }

    /**
     * Subscribe a Page to the App (Required for webhooks)
     */
    public function subscribePageToApp(string $pageId, string $pageAccessToken): bool
    {
        $endpoint = "https://graph.facebook.com/{$this->apiVersion}/{$pageId}/subscribed_apps";

        $response = Http::post($endpoint, [
            'subscribed_fields' => 'feed',
            'access_token' => $pageAccessToken,
        ]);

        if ($response->failed()) {
            Log::error('Facebook Page subscription failed', [
                'page_id' => $pageId,
                'error' => $response->body(),
            ]);
            return false;
        }

        return $response->successful();
    }

    public function postToPage(SocialMediaAccount $account, SocialMediaPost $post): array
    {
        $isImage = $post->media_type === 'image' && !empty($post->media_urls);
        $isVideo = $post->media_type === 'video' && !empty($post->media_urls);

        if ($isVideo) {
            return $this->postVideoToPage($account, $post);
        }

        $endpoint = "https://graph.facebook.com/{$this->apiVersion}/{$account->account_id}/" . ($isImage ? 'photos' : 'feed');

        $params = [
            'access_token' => $account->access_token,
        ];

        if ($isImage) {
            $params['url'] = $post->media_urls[0];
            $params['caption'] = $post->content;
        } else {
            $params['message'] = $post->content;
        }

        $response = Http::post($endpoint, $params);

        if ($response->failed()) {
            Log::error('Facebook post failed', [
                'account_id' => $account->id,
                'post_id' => $post->id,
                'endpoint' => $endpoint,
                'error' => $response->body(),
            ]);

            throw new \Exception('Failed to post to Facebook: ' . ($response->json()['error']['message'] ?? 'Unknown error'));
        }

        return $response->json();
    }

    /**
     * Post a video to Facebook Page using native video upload
     */
    protected function postVideoToPage(SocialMediaAccount $account, SocialMediaPost $post): array
    {
        $endpoint = "https://graph-video.facebook.com/{$this->apiVersion}/{$account->account_id}/videos";

        $params = [
            'access_token' => $account->access_token,
            'file_url' => $post->media_urls[0],
            'description' => $post->content,
        ];

        $response = Http::timeout(300)->post($endpoint, $params);

        if ($response->failed()) {
            Log::error('Facebook video post failed', [
                'account_id' => $account->id,
                'post_id' => $post->id,
                'error' => $response->body(),
            ]);

            throw new \Exception('Failed to upload video to Facebook: ' . ($response->json()['error']['message'] ?? 'Unknown error'));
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
