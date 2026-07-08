<?php

namespace Modules\Whatsapp\Http\Controllers;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Modules\Whatsapp\Models\MetaWebhookLog;
use Inertia\Inertia;

class MetaLogController extends Controller
{
    public function index(Request $request)
    {
        $query = MetaWebhookLog::where('user_id', Auth::id())->orderBy('created_at', 'desc');

        if ($request->has('type') && $request->type != '') {
            $query->where('type', $request->type);
        }

        if ($request->has('search') && $request->search != '') {
            $query->where('meta_id', 'like', '%' . $request->search . '%');
        }

        $logs = $query->paginate(30)->withQueryString();

        return Inertia::render('Whatsapp::MetaLogIndex', [
            'logs' => $logs,
            'filters' => $request->only(['type', 'search'])
        ]);
    }

    public function show($id)
    {
        $log = MetaWebhookLog::where('user_id', Auth::id())->findOrFail($id);
        return response()->json($log);
    }
}
