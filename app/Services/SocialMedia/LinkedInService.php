<?php

namespace App\Services\SocialMedia;

use App\Models\SocialMediaAccount;
use App\Models\SocialMediaPost;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;

class LinkedInService
{
    protected $clientId;
    protected $clientSecret;
    protected $redirectUri;

    public function __construct()
    {
        $clientId = \App\Models\SystemSetting::where('key', 'linkedin_client_id')->value('value') 
                         ?? config('services.linkedin.client_id');
        $this->clientId = trim($clientId);

        $clientSecret = \App\Models\SystemSetting::where('key', 'linkedin_client_secret')->value('value') 
                             ?? config('services.linkedin.client_secret');
        $this->clientSecret = trim($clientSecret);

        // Hardcoded to avoid http/https mismatch from route()
        $this->redirectUri = 'https://aiwhat.in/social-media-panel/auth/linkedin/callback';
    }

    /**
     * Get OAuth authorization URL
     */
    public function getAuthUrl(): string
    {
        $params = [
            'response_type' => 'code',
            'client_id' => $this->clientId,
            'redirect_uri' => $this->redirectUri,
            'state' => csrf_token(),
            'scope' => 'w_member_social profile openid email',
        ];

        return 'https://www.linkedin.com/oauth/v2/authorization?' . http_build_query($params);
    }

    /**
     * Exchange code for access token
     */
    public function getAccessToken(string $code): array
    {
        $response = Http::asForm()->post('https://www.linkedin.com/oauth/v2/accessToken', [
            'grant_type' => 'authorization_code',
            'code' => $code,
            'client_id' => $this->clientId,
            'client_secret' => $this->clientSecret,
            'redirect_uri' => $this->redirectUri,
        ]);

        if ($response->failed()) {
            throw new \Exception('Failed to get LinkedIn access token: ' . $response->body());
        }

        return $response->json();
    }

    /**
     * Get user profile information
     */
    public function getUserInfo(string $accessToken): array
    {
        $response = Http::withToken($accessToken)->get('https://api.linkedin.com/v2/userinfo');

        if ($response->failed()) {
            throw new \Exception('Failed to get LinkedIn user info: ' . $response->body());
        }

        return $response->json();
    }

    /**
     * Post content to LinkedIn
     */
    public function postToFeed(SocialMediaAccount $account, SocialMediaPost $post): array
    {
        $accessToken = $account->access_token;
        $authorUrn = "urn:li:person:" . $account->account_id;
        
        $isImage = $post->media_type === 'image' && !empty($post->media_urls);
        $isVideo = $post->media_type === 'video' && !empty($post->media_urls);

        $mediaAsset = null;
        $shareCategory = "NONE";

        if ($isImage) {
            try {
                $mediaAsset = $this->uploadImage($accessToken, $authorUrn, $post->media_urls[0]);
                $shareCategory = "IMAGE";
            } catch (\Exception $e) {
                Log::error('LinkedIn Image upload failed, falling back to text only', ['error' => $e->getMessage()]);
            }
        } elseif ($isVideo) {
            try {
                $mediaAsset = $this->uploadVideo($accessToken, $authorUrn, $post->media_urls[0]);
                $shareCategory = "VIDEO";
            } catch (\Exception $e) {
                Log::error('LinkedIn Video upload failed, falling back to text only', ['error' => $e->getMessage()]);
            }
        }

        if ($mediaAsset) {
            // Use UGC Posts API for Media (Images/Videos)
            $payload = [
                "author" => $authorUrn,
                "lifecycleState" => "PUBLISHED",
                "specificContent" => [
                    "com.linkedin.ugc.ShareContent" => [
                        "shareCommentary" => [
                            "text" => $post->content
                        ],
                        "shareMediaCategory" => $shareCategory,
                        "media" => [
                            [
                                "status" => "READY",
                                "description" => [
                                    "text" => $post->title ?? ($isVideo ? 'Video' : 'Image')
                                ],
                                "media" => $mediaAsset,
                                "title" => [
                                    "text" => $post->title ?? ($isVideo ? 'Video' : 'Image')
                                ]
                            ]
                        ]
                    ]
                ],
                "visibility" => [
                    "com.linkedin.ugc.MemberNetworkVisibility" => "PUBLIC"
                ]
            ];
            
            $endpoint = 'https://api.linkedin.com/v2/ugcPosts';
        } else {
            // Use v2/posts for Text-Only
            $payload = [
                'author' => $authorUrn,
                'commentary' => $post->content,
                'visibility' => 'PUBLIC',
                'distribution' => [
                    'feedDistribution' => 'MAIN_FEED',
                    'targetEntities' => [],
                    'thirdPartyDistributionChannels' => [],
                ],
                'lifecycleState' => 'PUBLISHED',
                'isReshareDisabledByAuthor' => false,
            ];
            $endpoint = 'https://api.linkedin.com/v2/posts';
        }

        $response = Http::withToken($accessToken)
            ->withHeaders([
                'X-Restli-Protocol-Version' => '2.0.0',
                'LinkedIn-Version' => '202306', 
            ])
            ->post($endpoint, $payload);

        if ($response->failed()) {
            Log::error('LinkedIn post failed', [
                'account_id' => $account->id,
                'error' => $response->body(),
            ]);
            throw new \Exception('Failed to post to LinkedIn: ' . ($response->json()['message'] ?? $response->body()));
        }

        $linkedinId = $response->json()['id'] ?? $response->header('x-linkedin-id');
        
        return [
            'id' => $linkedinId,
            'status' => 'success',
        ];
    }

    /**
     * Upload image to LinkedIn
     */
    protected function uploadImage(string $accessToken, string $authorUrn, string $imageUrl): string
    {
        $registerResponse = Http::withToken($accessToken)
            ->withHeaders(['X-Restli-Protocol-Version' => '2.0.0'])
            ->post('https://api.linkedin.com/v2/assets?action=registerUpload', [
                'registerUploadRequest' => [
                    'recipes' => ['urn:li:digitalmediaRecipe:feedshare-image'],
                    'owner' => $authorUrn,
                    'serviceRelationships' => [
                        [
                            'relationshipType' => 'OWNER',
                            'identifier' => 'urn:li:userGeneratedContent',
                        ],
                    ],
                ],
            ]);

        if ($registerResponse->failed()) {
            throw new \Exception('Failed to register LinkedIn image upload: ' . $registerResponse->body());
        }

        $registerData = $registerResponse->json();
        $uploadUrl = $registerData['value']['uploadMechanism']['com.linkedin.digitalmedia.uploading.MediaUploadHttpRequest']['uploadUrl'];
        $imageAsset = $registerData['value']['asset'];

        $imageContent = Http::get($imageUrl)->body();
        
        $uploadResponse = Http::withBody($imageContent, 'image/png')->put($uploadUrl);

        if ($uploadResponse->failed()) {
            throw new \Exception('Failed to upload image binary to LinkedIn: ' . $uploadResponse->body());
        }

        return $imageAsset;
    }

    /**
     * Upload video to LinkedIn (Register -> Upload -> Poll)
     */
    protected function uploadVideo(string $accessToken, string $authorUrn, string $videoUrl): string
    {
        // 1. Register Video Upload
        $registerResponse = Http::withToken($accessToken)
            ->withHeaders(['X-Restli-Protocol-Version' => '2.0.0'])
            ->post('https://api.linkedin.com/v2/assets?action=registerUpload', [
                'registerUploadRequest' => [
                    'recipes' => ['urn:li:digitalmediaRecipe:feedshare-video'],
                    'owner' => $authorUrn,
                    'serviceRelationships' => [
                        [
                            'relationshipType' => 'OWNER',
                            'identifier' => 'urn:li:userGeneratedContent',
                        ],
                    ],
                ],
            ]);

        if ($registerResponse->failed()) {
            throw new \Exception('Failed to register LinkedIn video upload: ' . $registerResponse->body());
        }

        $registerData = $registerResponse->json();
        $uploadUrl = $registerData['value']['uploadMechanism']['com.linkedin.digitalmedia.uploading.MediaUploadHttpRequest']['uploadUrl'];
        $videoAsset = $registerData['value']['asset'];

        // 2. Download from local server and Upload to LinkedIn
        // For larger files, we might need to stream this, but for 50MB, simple body should work if memory limit allows
        $videoContent = Http::timeout(300)->get($videoUrl)->body();
        
        $uploadResponse = Http::timeout(600) // 10 minutes for 50MB upload
            ->withBody($videoContent, 'video/mp4')
            ->withHeaders(['Content-Type' => 'application/octet-stream'])
            ->put($uploadUrl);

        if ($uploadResponse->failed()) {
            throw new \Exception('Failed to upload video binary to LinkedIn: ' . $uploadResponse->body());
        }

        // 3. Poll for status (LinkedIn needs time to process large videos)
        $maxTries = 30; // Increased to 30 tries (approx 90-120 seconds)
        $tries = 0;
        $isAvailable = false;

        while ($tries < $maxTries && !$isAvailable) {
            sleep(4); // Wait 4 seconds between polls
            $statusResponse = Http::timeout(60)->withToken($accessToken)
                ->get("https://api.linkedin.com/v2/assets/" . urlencode($videoAsset));
            
            if ($statusResponse->successful()) {
                $status = $statusResponse->json()['recipes'][0]['status'] ?? '';
                if ($status === 'AVAILABLE') {
                    $isAvailable = true;
                } elseif ($status === 'FAILED') {
                    throw new \Exception('LinkedIn video processing failed');
                }
            }
            $tries++;
        }

        if (!$isAvailable) {
            throw new \Exception('LinkedIn video processing timed out');
        }

        return $videoAsset;
    }
}
