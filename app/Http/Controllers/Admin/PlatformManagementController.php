<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\PlatformProfile;
use Illuminate\Http\Request;
use Inertia\Inertia;

class PlatformManagementController extends Controller
{
    /**
     * Display list of all platforms
     */
    public function index()
    {
        $platforms = PlatformProfile::orderBy('platform_type')
            ->orderBy('platform_name')
            ->get();
        
        return Inertia::render('Admin/Platforms/Index', [
            'platforms' => $platforms
        ]);
    }
    
    /**
     * Show edit form for platform
     */
    public function edit($id)
    {
        $platform = PlatformProfile::findOrFail($id);
        
        return Inertia::render('Admin/Platforms/Edit', [
            'platform' => $platform
        ]);
    }
    
    /**
     * Update platform configuration
     */
    public function update(Request $request, $id)
    {
        $platform = PlatformProfile::findOrFail($id);
        
        $validated = $request->validate([
            'platform_name' => 'required|string|max:100',
            'is_active' => 'required|boolean',
            'content_rules' => 'required|array',
            'field_mapping' => 'nullable|array',
            'category_mapping' => 'nullable|array',
            'ai_prompt_template' => 'nullable|string'
        ]);
        
        $platform->update($validated);
        
        return redirect()->route('admin.platforms.index')
            ->with('success', 'Platform updated successfully!');
    }
    
    /**
     * Toggle platform active status
     */
    public function toggle($id)
    {
        $platform = PlatformProfile::findOrFail($id);
        $platform->is_active = !$platform->is_active;
        $platform->save();
        
        return back()->with('success', 'Platform status updated!');
    }
}
