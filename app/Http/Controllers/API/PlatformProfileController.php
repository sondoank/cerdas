<?php

namespace App\Http\Controllers\API;

use App\Http\Controllers\Controller;
use App\Models\PlatformProfile;
use Illuminate\Http\Request;

class PlatformProfileController extends Controller
{
    /**
     * List all active platform profiles
     * 
     * GET /api/platforms
     */
    public function index(Request $request)
    {
        $query = PlatformProfile::query();
        
        // Filter by type if provided
        if ($request->has('type')) {
            $query->byType($request->type);
        }
        
        // Filter by integration method if provided
        if ($request->has('method')) {
            $query->byIntegrationMethod($request->method);
        }
        
        // Only active by default
        if (!$request->has('include_inactive')) {
            $query->active();
        }
        
        $platforms = $query->get()->map(function ($platform) {
            return [
                'key' => $platform->platform_key,
                'name' => $platform->platform_name,
                'type' => $platform->platform_type,
                'integration_method' => $platform->integration_method,
                'is_active' => $platform->is_active,
            ];
        });
        
        return response()->json([
            'success' => true,
            'data' => $platforms
        ]);
    }
    
    /**
     * Get specific platform profile
     * 
     * GET /api/platforms/{key}
     */
    public function show(string $key)
    {
        $platform = PlatformProfile::where('platform_key', $key)->first();
        
        if (!$platform) {
            return response()->json([
                'success' => false,
                'message' => 'Platform not found'
            ], 404);
        }
        
        return response()->json([
            'success' => true,
            'data' => [
                'key' => $platform->platform_key,
                'name' => $platform->platform_name,
                'type' => $platform->platform_type,
                'integration_method' => $platform->integration_method,
                'is_active' => $platform->is_active,
                'content_rules' => $platform->content_rules,
            ]
        ]);
    }
    
    /**
     * Get platform recipe for extension
     * 
     * GET /api/platforms/{key}/recipe
     */
    public function getRecipe(string $key)
    {
        $platform = PlatformProfile::where('platform_key', $key)
            ->where('is_active', true)
            ->first();
        
        if (!$platform) {
            return response()->json([
                'success' => false,
                'message' => 'Platform not found or inactive'
            ], 404);
        }
        
        // Only return recipe if platform uses extension
        if (!$platform->usesExtension()) {
            return response()->json([
                'success' => false,
                'message' => 'Platform does not use extension integration'
            ], 400);
        }
        
        return response()->json([
            'success' => true,
            'data' => [
                'platform_key' => $platform->platform_key,
                'platform_name' => $platform->platform_name,
                'field_mapping' => $platform->field_mapping,
                'category_mapping' => $platform->category_mapping,
                'content_rules' => $platform->content_rules,
            ]
        ]);
    }
}
