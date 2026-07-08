<?php
namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Template;
use Illuminate\Http\Request;
use Inertia\Inertia;

class TemplateController extends Controller
{
    public function __construct()
    {
        // Ensure only admins can access (assumes admin middleware on route group)
        $this->middleware('auth');
    }

    public function index()
    {
        $templates = Template::where('user_id', auth()->id())->paginate(10);
        return Inertia::render('Admin/Template/Index', ['templates' => $templates]);
    }

    public function create()
    {
        return Inertia::render('Admin/Template/Create');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'title' => 'required|string|max:255',
        ]);

        $validated['user_id'] = auth()->id();
        Template::create($validated);

        return redirect()->route('admin.templates.index')
            ->with('success', 'Template berhasil dibuat.');
    }

    public function edit(Template $template)
    {
        $this->authorize('view', $template); // optional policy
        return Inertia::render('Admin/Template/Edit', ['template' => $template]);
    }

    public function update(Request $request, Template $template)
    {
        $this->authorize('update', $template);
        $validated = $request->validate([
            'title' => 'required|string|max:255',
        ]);
        $template->update($validated);
        return redirect()->route('admin.templates.index')
            ->with('success', 'Template berhasil diperbarui.');
    }

    public function destroy(Template $template)
    {
        $this->authorize('delete', $template);
        $template->delete(); // soft delete
        return redirect()->route('admin.templates.index')
            ->with('success', 'Template berhasil dihapus.');
    }
}
?>
