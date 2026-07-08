<?php

namespace Modules\Procurement\Http\Controllers;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Inertia\Inertia;

class ProcurementController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $totalPoAktif = \Modules\Procurement\Models\PurchaseOrder::whereIn('status', ['pending', 'approved'])->count();
        $belumDibayar = \Modules\Procurement\Models\PurchaseOrder::where('payment_status', 'unpaid')->count();
        $diterima = \Modules\Procurement\Models\PurchaseOrder::where('status', 'received')->count();
        $supplierAktif = \Modules\Procurement\Models\Supplier::where('status', true)->count();
        $purchaseOrders = \Modules\Procurement\Models\PurchaseOrder::with('supplier')->latest()->get();

        // Calculate Spend Analytics: Spend by Category
        $categorySpend = \DB::table('purchase_order_items')
            ->join('inventory_products', 'purchase_order_items.produk_id', '=', 'inventory_products.id')
            ->leftJoin('inventory_categories', 'inventory_products.category_id', '=', 'inventory_categories.id')
            ->select(\DB::raw('COALESCE(inventory_categories.name, "Lainnya") as name'), \DB::raw('SUM(purchase_order_items.subtotal) as total'))
            ->groupBy('name')
            ->get();

        // Calculate Spend Analytics: Monthly Spending Trend (last 6 months)
        $monthlySpend = \DB::table('purchase_orders')
            ->where('status', '!=', 'cancelled')
            ->select(\DB::raw('DATE_FORMAT(created_at, "%Y-%m") as month'), \DB::raw('SUM(total_amount) as total'))
            ->groupBy('month')
            ->orderBy('month', 'asc')
            ->take(6)
            ->get();

        // Calculate Spend Analytics: Top Supplier Performance
        $supplierRatings = \Modules\Procurement\Models\Supplier::where('status', true)
            ->select('name', 'rating')
            ->orderBy('rating', 'desc')
            ->take(5)
            ->get();

        // Calculate Low Stock Alerts (from inventory_products)
        $lowStockAlerts = \Modules\Inventory\Models\InventoryProduct::with('category')
            ->whereColumn('stock', '<=', 'min_stock')
            ->take(5)
            ->get();

        return Inertia::render('Procurement::Index', [
            'totalPoAktif' => $totalPoAktif,
            'belumDibayar' => $belumDibayar,
            'diterima' => $diterima,
            'supplierAktif' => $supplierAktif,
            'purchaseOrders' => $purchaseOrders,
            'categorySpend' => $categorySpend,
            'monthlySpend' => $monthlySpend,
            'supplierRatings' => $supplierRatings,
            'lowStockAlerts' => $lowStockAlerts,
        ]);
    }

    public function create()
    {
        $suppliers = \Modules\Procurement\Models\Supplier::where('status', true)->get();
        $produks = \Modules\Inventory\Models\InventoryProduct::all();
        return Inertia::render('Procurement::Create', [
            'suppliers' => $suppliers,
            'produks' => $produks
        ]);
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'supplier_id' => 'required|exists:suppliers,id',
            'notes' => 'nullable|string',
            'items' => 'required|array|min:1',
            'items.*.produk_id' => 'required|exists:inventory_products,id',
            'items.*.quantity' => 'required|integer|min:1',
            'items.*.unit_price' => 'required|numeric|min:0',
        ]);

        $poNumber = 'PO-' . date('Ymd') . '-' . rand(1000, 9999);
        $totalAmount = 0;

        foreach ($validated['items'] as $item) {
            $totalAmount += ($item['quantity'] * $item['unit_price']);
        }

        $purchaseOrder = \Modules\Procurement\Models\PurchaseOrder::create([
            'po_number' => $poNumber,
            'supplier_id' => $validated['supplier_id'],
            'total_amount' => $totalAmount,
            'notes' => $validated['notes'] ?? '',
            'status' => 'draft',
        ]);

        foreach ($validated['items'] as $item) {
            $purchaseOrder->items()->create([
                'produk_id' => $item['produk_id'],
                'quantity' => $item['quantity'],
                'unit_price' => $item['unit_price'],
                'subtotal' => $item['quantity'] * $item['unit_price'],
            ]);
        }

        return redirect()->route('procurement.index')->with('success', 'Purchase Order berhasil dibuat sebagai Draft');
    }

    public function show($id)
    {
        $purchaseOrder = \Modules\Procurement\Models\PurchaseOrder::with(['supplier', 'items.inventoryProduct', 'goodsReceipts.items.purchaseOrderItem.inventoryProduct'])->findOrFail($id);
        return Inertia::render('Procurement::Show', [
            'purchaseOrder' => $purchaseOrder
        ]);
    }

    public function edit($id)
    {
        // Edit PO might be restricted, but we can allow changing status
    }

    public function update(Request $request, $id)
    {
        $validated = $request->validate([
            'status' => 'required|in:draft,pending,approved,received,cancelled',
            'payment_status' => 'required|in:unpaid,partial,paid',
        ]);

        $purchaseOrder = \Modules\Procurement\Models\PurchaseOrder::findOrFail($id);
        $purchaseOrder->update($validated);

        return redirect()->back()->with('success', 'Status PO berhasil diperbarui');
    }

    public function destroy($id)
    {
        $purchaseOrder = \Modules\Procurement\Models\PurchaseOrder::findOrFail($id);
        $purchaseOrder->delete();

        return redirect()->back()->with('success', 'Purchase Order berhasil dihapus');
    }

    public function uploadDocuments(Request $request, $id)
    {
        $request->validate([
            'invoice_file' => 'nullable|file|mimes:pdf,jpg,jpeg,png|max:5120',
            'surat_jalan_file' => 'nullable|file|mimes:pdf,jpg,jpeg,png|max:5120',
        ]);

        $po = \Modules\Procurement\Models\PurchaseOrder::findOrFail($id);

        if ($request->hasFile('invoice_file')) {
            $file = $request->file('invoice_file');
            $fileName = time() . '_invoice_' . rand(1000, 9999) . '.' . $file->getClientOriginalExtension();
            $file->move(public_path('uploads/procurement'), $fileName);
            $po->invoice_file = '/uploads/procurement/' . $fileName;
        }

        if ($request->hasFile('surat_jalan_file')) {
            $file = $request->file('surat_jalan_file');
            $fileName = time() . '_surat_jalan_' . rand(1000, 9999) . '.' . $file->getClientOriginalExtension();
            $file->move(public_path('uploads/procurement'), $fileName);
            $po->surat_jalan_file = '/uploads/procurement/' . $fileName;
        }

        $po->save();

        return redirect()->back()->with('success', 'Dokumen berhasil diunggah');
    }

    public function approve($id)
    {
        $po = \Modules\Procurement\Models\PurchaseOrder::findOrFail($id);
        if ($po->status === 'draft') {
            $po->status = 'pending';
            $po->save();
            return redirect()->back()->with('success', 'Purchase Order berhasil disetujui');
        }
        return redirect()->back()->with('error', 'PO tidak dalam status draft');
    }
}
