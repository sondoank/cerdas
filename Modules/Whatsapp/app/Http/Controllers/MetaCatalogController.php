<?php

namespace Modules\Whatsapp\Http\Controllers;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Modules\Whatsapp\Models\MetaCatalog;
use Inertia\Inertia;

class MetaCatalogController extends Controller
{
    public function index()
    {
        $catalogs = MetaCatalog::where('user_id', Auth::id())->get();

        return Inertia::render('Whatsapp::MetaCatalogIndex', [
            'catalogs' => $catalogs
        ]);
    }

    public function store(Request $request)
    {
        $request->validate([
            'catalog_id' => 'required|string',
            'name' => 'required|string',
        ]);

        MetaCatalog::create([
            'user_id' => Auth::id(),
            'catalog_id' => $request->catalog_id,
            'name' => $request->name,
            'is_active' => true,
        ]);

        return redirect()->back()->with('success', 'Katalog berhasil ditambahkan.');
    }

    public function update(Request $request, $id)
    {
        $catalog = MetaCatalog::where('user_id', Auth::id())->findOrFail($id);
        $catalog->update($request->only(['name', 'is_active']));

        return redirect()->back()->with('success', 'Katalog diperbarui.');
    }

    public function destroy($id)
    {
        $catalog = MetaCatalog::where('user_id', Auth::id())->findOrFail($id);
        $catalog->delete();

        return redirect()->back()->with('success', 'Katalog dihapus.');
    }
}
