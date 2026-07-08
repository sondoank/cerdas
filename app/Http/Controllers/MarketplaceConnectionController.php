<?php

namespace App\Http\Controllers;

use App\Models\PlatformProfile;
use Illuminate\Http\Request;
use Inertia\Inertia;

class MarketplaceConnectionController extends Controller
{
    /**
     * Show connections page with categorized platforms
     */
    public function index()
    {
        // Get existing API connections (unchanged)
        $existingConnections = [
            'blogger_connected' => auth()->user()->blogger_connected ?? false,
            'wordpress' => auth()->user()->wordpressConnection,
            'heyzine' => auth()->user()->heyzineConnection,
            'ghost' => auth()->user()->ghostConnection,
            'tumblr' => auth()->user()->tumblrConnection,
            'medium' => auth()->user()->mediumConnection,
            'fliphtml5' => auth()->user()->fliphtml5Connection,
        ];
        
        // Get platform profiles (new system)
        $platformProfiles = [];
        
        if (config('platforms.platform_profiles')) {
            $platformProfiles = PlatformProfile::where('is_active', true)
                ->get()
                ->groupBy('integration_method')
                ->map(function ($platforms) {
                    return $platforms->map(function ($platform) {
                        return [
                            'key' => $platform->platform_key,
                            'name' => $platform->platform_name,
                            'type' => $platform->platform_type,
                            'integration_method' => $platform->integration_method,
                            'is_active' => $platform->is_active,
                        ];
                    });
                });
        }
        
        return Inertia::render('Marketplace/Connections', array_merge(
            $existingConnections,
            [
                'platform_profiles' => $platformProfiles,
                'extension_enabled' => config('platforms.platform_profiles'),
            ]
        ));
    }
}
