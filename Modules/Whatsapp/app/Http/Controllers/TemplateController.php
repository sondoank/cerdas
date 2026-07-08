<?php

namespace Modules\Whatsapp\Http\Controllers;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Inertia\Inertia;
use Modules\Whatsapp\Models\MessageTemplate;

class TemplateController extends Controller
{
    public function index()
    {
        $templates = MessageTemplate::where('user_id', Auth::id())->orderBy('created_at', 'desc')->get();
        return Inertia::render('Whatsapp::TemplateIndex', [
            'templates' => $templates
        ]);
    }

    public function list()
    {
        $templates = MessageTemplate::where('user_id', Auth::id())->orderBy('name', 'asc')->get();
        return response()->json($templates);
    }

    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'content' => 'required|string',
        ]);

        MessageTemplate::create([
            'user_id' => Auth::id(),
            'name' => $request->name,
            'content' => $request->content,
            'type' => 'text'
        ]);

        return redirect()->back()->with('success', 'Template berhasil dibuat.');
    }

    public function update(Request $request, $id)
    {
        $template = MessageTemplate::where('id', $id)->where('user_id', Auth::id())->firstOrFail();
        
        $request->validate([
            'name' => 'required|string|max:255',
            'content' => 'required|string',
        ]);

        $template->update([
            'name' => $request->name,
            'content' => $request->content,
        ]);

        return redirect()->back()->with('success', 'Template berhasil diperbarui.');
    }

    public function destroy($id)
    {
        $template = MessageTemplate::where('id', $id)->where('user_id', Auth::id())->firstOrFail();
        $template->delete();

        return redirect()->back()->with('success', 'Template berhasil dihapus.');
    }
}
