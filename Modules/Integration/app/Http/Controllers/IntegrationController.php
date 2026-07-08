<?php

namespace Modules\Integration\Http\Controllers;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Inertia\Inertia;
use Modules\Integration\Models\Integration;
use Illuminate\Support\Facades\Auth;

class IntegrationController extends Controller
{
    public function index()
    {
        $integrations = Integration::where('user_id', Auth::id())->get();
        return Inertia::render('Integration::Index', [
            'integrations' => $integrations
        ]);
    }

    public function store(Request $request)
    {
        $request->validate([
            'type' => 'required',
            'name' => 'required',
            'config' => 'required|array',
        ]);

        Integration::create([
            'user_id' => Auth::id(),
            'type' => $request->type,
            'name' => $request->name,
            'config' => $request->config,
            'is_active' => true,
        ]);

        return redirect()->back()->with('success', 'Integrasi berhasil ditambahkan');
    }

    public function update(Request $request, $id)
    {
        $integration = Integration::where('user_id', Auth::id())->findOrFail($id);
        $integration->update($request->only(['name', 'config', 'is_active']));

        return redirect()->back()->with('success', 'Integrasi berhasil diperbarui');
    }

    public function destroy($id)
    {
        $integration = Integration::where('user_id', Auth::id())->findOrFail($id);
        $integration->delete();

        return redirect()->back()->with('success', 'Integrasi berhasil dihapus');
    }
}
