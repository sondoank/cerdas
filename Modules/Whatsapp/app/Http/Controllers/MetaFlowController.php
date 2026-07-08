<?php

namespace Modules\Whatsapp\Http\Controllers;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Modules\Whatsapp\Models\MetaFlow;
use Inertia\Inertia;

class MetaFlowController extends Controller
{
    public function index()
    {
        $flows = MetaFlow::where('user_id', Auth::id())->get();

        return Inertia::render('Whatsapp::MetaFlowIndex', [
            'flows' => $flows
        ]);
    }

    public function store(Request $request)
    {
        $request->validate([
            'flow_id' => 'required|string',
            'name' => 'required|string',
        ]);

        MetaFlow::create([
            'user_id' => Auth::id(),
            'flow_id' => $request->flow_id,
            'name' => $request->name,
            'status' => 'PUBLISHED',
        ]);

        return redirect()->back()->with('success', 'WhatsApp Flow berhasil ditambahkan.');
    }

    public function destroy($id)
    {
        $flow = MetaFlow::where('user_id', Auth::id())->findOrFail($id);
        $flow->delete();

        return redirect()->back()->with('success', 'Flow dihapus.');
    }
}
