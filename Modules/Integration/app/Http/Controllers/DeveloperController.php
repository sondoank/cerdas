<?php

namespace Modules\Integration\Http\Controllers;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Inertia\Inertia;
use Modules\Integration\Models\DeveloperApiKey;
use Illuminate\Support\Facades\Auth;

class DeveloperController extends Controller
{
    public function index()
    {
        $apiKeys = DeveloperApiKey::where('user_id', Auth::id())->get();
        return Inertia::render('Integration::Developer', [
            'apiKeys' => $apiKeys
        ]);
    }

    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
        ]);

        DeveloperApiKey::create([
            'user_id' => Auth::id(),
            'name' => $request->name,
            'is_active' => true,
        ]);

        return redirect()->back()->with('success', 'API Key berhasil dibuat');
    }

    public function destroy($id)
    {
        $apiKey = DeveloperApiKey::where('user_id', Auth::id())->findOrFail($id);
        $apiKey->delete();

        return redirect()->back()->with('success', 'API Key berhasil dihapus');
    }
}
