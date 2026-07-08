<?php

namespace Modules\Whatsapp\Http\Controllers;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Inertia\Inertia;
use Modules\Whatsapp\Models\CrmActivityLog;

class ActivityLogController extends Controller
{
    public function index(Request $request)
    {
        $query = CrmActivityLog::where('user_id', Auth::id())->orderBy('created_at', 'desc');

        if ($request->has('type') && $request->type != '') {
            $query->where('type', $request->type);
        }

        if ($request->has('status') && $request->status != '') {
            $query->where('status', $request->status);
        }
        
        if ($request->has('search') && $request->search != '') {
            $query->where('target', 'like', '%' . $request->search . '%')
                  ->orWhere('message', 'like', '%' . $request->search . '%');
        }

        $logs = $query->paginate(20)->withQueryString();

        return Inertia::render('Whatsapp::ActivityLogIndex', [
            'logs' => $logs,
            'filters' => $request->only(['type', 'status', 'search'])
        ]);
    }
}
