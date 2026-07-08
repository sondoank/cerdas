<?php

namespace App\Http\Controllers;

use App\Models\SocialMediaAccount;
use App\Services\SocialMedia\FacebookService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class SocialMediaOAuthController extends Controller
{
    protected $facebookService;
    protected $linkedinService;
    protected $googleService;

    public function __construct(
        FacebookService $facebookService, 
        \App\Services\SocialMedia\LinkedInService $linkedinService,
        \App\Services\SocialMedia\GoogleBusinessProfileService $googleService
    )
    {
        $this->facebookService = $facebookService;
        $this->linkedinService = $linkedinService;
        $this->googleService = $googleService;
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
     * Redirect to LinkedIn OAuth
     */
    public function redirectToLinkedIn()
    {
        $authUrl = $this->linkedinService->getAuthUrl();
        return redirect($authUrl);
    }

    /**
     * Redirect to Google OAuth
     */
    public function redirectToGoogle()
    {
        $authUrl = $this->googleService->getAuthUrl();
        return redirect($authUrl);
    }

    /**
     * Handle LinkedIn OAuth callback
     */
    public function handleLinkedInCallback(Request $request)
    {
        if ($request->has('error')) {
            return redirect()->route('sm_panel.accounts')
                ->with('error', 'LinkedIn authorization was cancelled: ' . $request->get('error_description'));
        }

        try {
            $code = $request->get('code');
            
            // Get access token
            $tokenData = $this->linkedinService->getAccessToken($code);
            $accessToken = $tokenData['access_token'];
            $expiresIn = $tokenData['expires_in'] ?? 5184000; // ~60 days

            // Get user info
            $userInfo = $this->linkedinService->getUserInfo($accessToken);
            
            $user = Auth::user();
            
            SocialMediaAccount::updateOrCreate(
                [
                    'user_id' => $user->id,
                    'platform' => 'linkedin',
                    'account_id' => $userInfo['sub'], // LinkedIn uses 'sub' for member URN tail in v2/userinfo
                ],
                [
                    'account_name' => $userInfo['name'],
                    'profile_picture' => $userInfo['picture'] ?? null,
                    'access_token' => $accessToken,
                    'token_expires_at' => now()->addSeconds($expiresIn),
                    'is_active' => true,
                    'last_synced_at' => now(),
                ]
            );

            return redirect()->route('sm_panel.accounts')
                ->with('success', "Successfully connected LinkedIn account: {$userInfo['name']}");

        } catch (\Exception $e) {
            \Log::error('LinkedIn OAuth error: ' . $e->getMessage());

            return redirect()->route('sm_panel.accounts')
                ->with('error', 'Failed to connect LinkedIn: ' . $e->getMessage());
        }
    }

    /**
     * Handle Facebook OAuth callback
     */
    public function handleFacebookCallback(Request $request)
    {
        if ($request->has('error')) {
            return redirect()->route('sm_panel.accounts')
                ->with('error', 'Facebook authorization was cancelled.');
        }

        try {
            \Log::info('Facebook callback hit');
            $code = $request->get('code');
            \Log::info('Code received: ' . substr($code, 0, 10) . '...');

            // Get short-lived token
            $tokenData = $this->facebookService->getAccessToken($code);
            \Log::info('Token data received', ['data' => $tokenData]);
            $shortToken = $tokenData['access_token'];

            // Exchange for long-lived token
            $longTokenData = $this->facebookService->getLongLivedToken($shortToken);
            $longToken = $longTokenData['access_token'];
            $expiresIn = $longTokenData['expires_in'] ?? 5184000; // 60 days default

            // Get user's pages
            $pages = $this->facebookService->getUserPages($longToken);
            \Log::info('Pages found', ['count' => count($pages), 'pages' => $pages]);

            if (empty($pages)) {
                return redirect()->route('sm_panel.accounts')
                    ->with('error', 'No Facebook Pages found. Please create a Facebook Page first.');
            }

            // Save each page as a separate account
            $user = Auth::user();
            \Log::info('Saving for user: ' . $user->id);
            $savedCount = 0;

            foreach ($pages as $page) {
                // Subscribe the page to the app to receive webhooks
                $this->facebookService->subscribePageToApp($page['id'], $page['access_token']);

                SocialMediaAccount::updateOrCreate(
                    [
                        'user_id' => $user->id,
                        'platform' => 'facebook',
                        'account_id' => $page['id'],
                    ],
                    [
                        'account_name' => $page['name'],
                        'profile_picture' => $page['picture']['data']['url'] ?? null,
                        'access_token' => $page['access_token'], // Page token
                        'token_expires_at' => now()->addSeconds($expiresIn),
                        'is_active' => true,
                        'last_synced_at' => now(),
                    ]
                );
                $savedCount++;
            }
            \Log::info('Saved count: ' . $savedCount);

            return redirect()->route('sm_panel.accounts')
                ->with('success', "Successfully connected {$savedCount} Facebook Page(s)!");

        } catch (\Exception $e) {
            \Log::error('Facebook OAuth error: ' . $e->getMessage());

            return redirect()->route('sm_panel.accounts')
                ->with('error', 'Failed to connect Facebook: ' . $e->getMessage());
        }
    }

    /**
     * Handle Google OAuth callback
     */
    public function handleGoogleCallback(Request $request)
    {
        if ($request->has('error')) {
            return redirect()->route('local-seo.profile')
                ->with('error', 'Google authorization was cancelled: ' . $request->get('error'));
        }

        try {
            $code = $request->get('code');
            
            \Log::info('Google OAuth Callback - Step 1: Got authorization code');
            
            // Get tokens
            $tokenData = $this->googleService->getAccessToken($code);
            $accessToken = $tokenData['access_token'];
            $refreshToken = $tokenData['refresh_token'] ?? null;
            $expiresIn = $tokenData['expires_in'] ?? 3600;

            \Log::info('Google OAuth Callback - Step 2: Got access token', [
                'has_refresh_token' => !empty($refreshToken),
                'expires_in' => $expiresIn
            ]);

            // Get accounts
            $googleAccounts = $this->googleService->getAccounts($accessToken);
            
            \Log::info('Google OAuth Callback - Step 3: Got accounts', [
                'count' => count($googleAccounts),
                'accounts' => $googleAccounts
            ]);
            
            if (empty($googleAccounts)) {
                \Log::warning('Google OAuth Callback - No accounts found');
                return redirect()->route('local-seo.profile')
                    ->with('error', 'No Google Business accounts found associated with this Google account.');
            }

            $user = Auth::user();
            $connectedCount = 0;

            foreach ($googleAccounts as $gAccount) {
                \Log::info('Google OAuth Callback - Processing account', [
                    'account_name' => $gAccount['name'] ?? 'unknown',
                    'account_display_name' => $gAccount['accountName'] ?? 'unknown'
                ]);
                
                // Fetch locations for each account
                $locations = $this->googleService->getLocations($gAccount['name'], $accessToken);
                
                \Log::info('Google OAuth Callback - Got locations for account', [
                    'account' => $gAccount['name'],
                    'location_count' => count($locations)
                ]);
                
                foreach ($locations as $location) {
                    SocialMediaAccount::updateOrCreate(
                        [
                            'user_id' => $user->id,
                            'platform' => 'google',
                            'account_id' => $location['name'], // internal name like accounts/X/locations/Y
                        ],
                        [
                            'account_name' => $location['title'],
                            'profile_picture' => null, // Google doesn't easily provide one in this list
                            'access_token' => $accessToken,
                            'refresh_token' => $refreshToken,
                            'token_expires_at' => now()->addSeconds($expiresIn),
                            'is_active' => true,
                            'last_synced_at' => now(),
                            'platform_data' => [
                                'google_account_name' => $gAccount['name'],
                                'google_account_display_name' => $gAccount['accountName'],
                                'address' => $location['storefrontAddress'] ?? null,
                            ]
                        ]
                    );
                    $connectedCount++;
                    
                    \Log::info('Google OAuth Callback - Saved location', [
                        'location_name' => $location['title']
                    ]);
                }
            }

            if ($connectedCount === 0) {
                \Log::warning('Google OAuth Callback - No locations found');
                return redirect()->route('local-seo.profile')
                    ->with('error', 'No Google Business locations found.');
            }

            \Log::info('Google OAuth Callback - Success', [
                'connected_count' => $connectedCount
            ]);

            return redirect()->route('local-seo.profile')
                ->with('success', "Successfully connected {$connectedCount} Google Business location(s)!");

        } catch (\Exception $e) {
            \Log::error('Google OAuth error: ' . $e->getMessage(), [
                'trace' => $e->getTraceAsString()
            ]);

            return redirect()->route('local-seo.profile')
                ->with('error', 'Failed to connect Google Business Profile: ' . $e->getMessage());
        }
    }
}
