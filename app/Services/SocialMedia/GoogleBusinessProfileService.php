<?php

namespace App\Services\SocialMedia;

use App\Models\SystemSetting;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;

class GoogleBusinessProfileService
{
    protected $clientId;
    protected $clientSecret;
    protected $redirectUri;
    protected $baseUrl = 'https://mybusinessbusinessinformation.googleapis.com/v1';

    public function __construct()
    {
        $this->clientId = trim(SystemSetting::where('key', 'google_client_id')->value('value'));
        $this->clientSecret = trim(SystemSetting::where('key', 'google_client_secret')->value('value'));
        $this->redirectUri = route('sm_panel.callback.google');
    }

    public function getAuthUrl()
    {
        $params = [
            'client_id' => $this->clientId,
            'redirect_uri' => $this->redirectUri,
            'response_type' => 'code',
            'scope' => 'https://www.googleapis.com/auth/business.manage',
            'access_type' => 'offline',
            'prompt' => 'consent',
        ];

        return 'https://accounts.google.com/o/oauth2/v2/auth?' . http_build_query($params);
    }

    public function getAccessToken($code)
    {
        Log::info('GMB Token Request', [
            'url' => 'https://oauth2.googleapis.com/token',
            'client_id' => $this->clientId,
            'redirect_uri' => $this->redirectUri,
            'grant_type' => 'authorization_code',
        ]);

        $response = Http::asForm()->post('https://oauth2.googleapis.com/token', [
            'client_id' => $this->clientId,
            'client_secret' => $this->clientSecret,
            'code' => $code,
            'redirect_uri' => $this->redirectUri,
            'grant_type' => 'authorization_code',
        ]);

        if ($response->failed()) {
            Log::error('GMB Token Request Failed', [
                'status' => $response->status(),
                'body' => $response->body(),
                'headers' => $response->headers()
            ]);
            throw new \Exception('Failed to get Google access token: ' . $response->body());
        }

        return $response->json();
    }

    public function refreshAccessToken($refreshToken)
    {
        $response = Http::asForm()->post('https://oauth2.googleapis.com/token', [
            'client_id' => $this->clientId,
            'client_secret' => $this->clientSecret,
            'refresh_token' => $refreshToken,
            'grant_type' => 'refresh_token',
        ]);

        if ($response->failed()) {
            throw new \Exception('Failed to refresh Google access token: ' . $response->body());
        }

        return $response->json();
    }

    /**
     * Get list of accounts (containers for locations)
     */
    public function getAccounts($accessToken)
    {
        $response = Http::withToken($accessToken)
            ->get('https://mybusinessaccountmanagement.googleapis.com/v1/accounts');

        if ($response->failed()) {
            Log::error('GMB Accounts Fetch Failed', ['response' => $response->body()]);
            return [];
        }

        return $response->json()['accounts'] ?? [];
    }

    /**
     * Get list of locations for a specific account
     */
    public function getLocations($accountName, $accessToken)
    {
        // $accountName is in format "accounts/{accountId}"
        $response = Http::withToken($accessToken)
            ->get("{$this->baseUrl}/{$accountName}/locations", [
                'readMask' => 'name,title,storeCode,categories,storefrontAddress,websiteUri,regularHours,specialHours,serviceArea,labels,adWordsLocationExtensions,latlng,openInfo,metadata,profile,relationshipData,moreHours'
            ]);

        if ($response->failed()) {
            Log::error('GMB Locations Fetch Failed', ['account' => $accountName, 'response' => $response->body()]);
            return [];
        }

        return $response->json()['locations'] ?? [];
    }

    /**
     * Create a Local Post on GMB
     */
    public function createPost($locationName, $accessToken, $data)
    {
        // locationName is in format "locations/{locationId}"
        // But the posting API uses the older v4 endpoint usually or the new localPosts endpoint
        // New endpoint: accounts/{accountId}/locations/{locationId}/localPosts
        
        $response = Http::withToken($accessToken)
            ->post("https://mybusiness.googleapis.com/v4/{$locationName}/localPosts", $data);

        if ($response->failed()) {
            throw new \Exception('Failed to create GMB post: ' . $response->body());
        }

        return $response->json();
    }

    /**
     * Get Reviews for a location
     */
    public function getReviews($locationName, $accessToken)
    {
        $response = Http::withToken($accessToken)
            ->get("https://mybusiness.googleapis.com/v4/{$locationName}/reviews");

        if ($response->failed()) {
            Log::error('GMB Reviews Fetch Failed', ['location' => $locationName, 'response' => $response->body()]);
            return [];
        }

        return $response->json()['reviews'] ?? [];
    }

    /**
     * Reply to a review
     */
    public function replyToReview($reviewName, $accessToken, $comment)
    {
        // reviewName is format accounts/{accountId}/locations/{locationId}/reviews/{reviewId}
        $response = Http::withToken($accessToken)
            ->put("https://mybusiness.googleapis.com/v4/{$reviewName}/reply", [
                'comment' => $comment
            ]);

        if ($response->failed()) {
            throw new \Exception('Failed to reply to GMB review: ' . $response->body());
        }

        return $response->json();
    }
}
