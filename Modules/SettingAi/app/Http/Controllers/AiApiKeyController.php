<?php

namespace Modules\SettingAi\Http\Controllers;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Inertia\Inertia;
use Modules\SettingAi\Models\AiApiKey;
use Illuminate\Support\Facades\Auth;

class AiApiKeyController extends Controller
{
    public function index()
    {
        // Only Admin
        if (Auth::user()->role_id != 1) {
            return redirect()->back()->with('error', 'Unauthorized');
        }

        // Auto-sync from ENV if DB is empty for a provider
        $this->syncEnvKeys();

        $keys = AiApiKey::orderBy('created_at', 'desc')->get();

        return Inertia::render('SettingAi::AiApiKeyIndex', [
            'keys' => ['data' => $keys]
        ]);
    }

    private function syncEnvKeys()
    {
        $providers = [
            'openai' => config('services.openai.key'),
            'gemini' => config('services.gemini.key'),
        ];

        foreach ($providers as $provider => $key) {
            if ($key && AiApiKey::where('provider', $provider)->count() === 0) {
                AiApiKey::create([
                    'provider' => $provider,
                    'api_key' => $key,
                    'is_active' => true,
                    'max_usage' => $provider === 'openai' ? 1000000 : 1500, // Default estimates
                    'usage_count' => 0,
                    'error_count' => 0,
                ]);
            }
        }
    }

    public function create()
    {
        if (Auth::user()->role_id != 1) abort(403);
        return Inertia::render('SettingAi::AiApiKeyCreate');
    }

    public function store(Request $request)
    {
        if (Auth::user()->role_id != 1) abort(403);

        $request->validate([
            'provider' => 'required|string',
            'api_key' => 'required|string|unique:ai_api_keys,api_key',
            'max_usage' => 'integer|min:1',
            'is_active' => 'boolean'
        ]);

        AiApiKey::create($request->all());

        return redirect()->route('aiapikey.index')->with('success', 'API Key added successfully');
    }

    public function edit($id)
    {
        if (Auth::user()->role_id != 1) abort(403);
        $apiKeyData = AiApiKey::findOrFail($id);
        return Inertia::render('SettingAi::AiApiKeyEdit', ['apiKeyData' => $apiKeyData]);
    }

    public function update(Request $request, $id)
    {
        if (Auth::user()->role_id != 1) abort(403);
        
        $key = AiApiKey::findOrFail($id);
        
        $request->validate([
            'provider' => 'required|string',
            'api_key' => 'required|string|unique:ai_api_keys,api_key,' . $id,
            'max_usage' => 'integer|min:1',
            'is_active' => 'boolean'
        ]);

        $key->update($request->all());

        return redirect()->route('aiapikey.index')->with('success', 'API Key updated successfully');
    }

    public function destroy($id)
    {
        if (Auth::user()->role_id != 1) abort(403);
        
        AiApiKey::findOrFail($id)->delete();
        
        return redirect()->route('aiapikey.index')->with('success', 'API Key deleted');
    }
}
