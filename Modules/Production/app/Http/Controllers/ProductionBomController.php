<?php

namespace Modules\Production\Http\Controllers;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Inertia\Inertia;
use Modules\Production\Models\ProductionBom;
use Modules\Production\Models\ProductionBomItem;
use Modules\Inventory\Models\InventoryProduct;
use Illuminate\Support\Facades\DB;

class ProductionBomController extends Controller
{
    public function index(Request $request)
    {
        $boms = ProductionBom::with(['product', 'items.material'])
            ->where('user_id', $request->user()->id)
            ->paginate(10);

        return Inertia::render('Production::BoM/Index', [
            'boms' => $boms
        ]);
    }

    public function create(Request $request)
    {
        $products = InventoryProduct::where('user_id', $request->user()->id)->get();
        return Inertia::render('Production::BoM/Create', [
            'products' => $products
        ]);
    }

    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'product_id' => 'required|exists:inventory_products,id',
            'notes' => 'nullable|string',
            'items' => 'required|array|min:1',
            'items.*.material_product_id' => 'required|exists:inventory_products,id|different:product_id',
            'items.*.quantity' => 'required|numeric|min:0.01'
        ]);

        try {
            DB::beginTransaction();

            $bom = ProductionBom::create([
                'user_id' => $request->user()->id,
                'name' => $request->name,
                'product_id' => $request->product_id,
                'notes' => $request->notes,
            ]);

            foreach ($request->items as $item) {
                ProductionBomItem::create([
                    'bom_id' => $bom->id,
                    'material_product_id' => $item['material_product_id'],
                    'quantity' => $item['quantity'],
                ]);
            }

            DB::commit();

            return redirect()->route('production.boms.index')->with('success', __('Resep BoM berhasil disimpan.'));
        } catch (\Exception $e) {
            DB::rollBack();
            return redirect()->back()->withErrors(['error' => __('Terjadi kesalahan: ') . $e->getMessage()]);
        }
    }
}
