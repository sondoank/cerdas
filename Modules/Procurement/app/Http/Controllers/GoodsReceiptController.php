<?php

namespace Modules\Procurement\Http\Controllers;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Inertia\Inertia;

class GoodsReceiptController extends Controller
{
    public function store(Request $request)
    {
        $validated = $request->validate([
            'purchase_order_id' => 'required|exists:purchase_orders,id',
            'receive_date' => 'required|date',
            'receiver_name' => 'nullable|string|max:255',
            'notes' => 'nullable|string',
            'items' => 'required|array|min:1',
            'items.*.purchase_order_item_id' => 'required|exists:purchase_order_items,id',
            'items.*.received_quantity' => 'required|integer|min:0',
        ]);

        $receiptNumber = 'GR-' . date('Ymd') . '-' . rand(1000, 9999);

        // Start transaction
        \DB::beginTransaction();
        try {
            $goodsReceipt = \Modules\Procurement\Models\GoodsReceipt::create([
                'purchase_order_id' => $validated['purchase_order_id'],
                'receipt_number' => $receiptNumber,
                'receive_date' => $validated['receive_date'],
                'receiver_name' => $validated['receiver_name'] ?? '',
                'notes' => $validated['notes'] ?? '',
            ]);

            $allReceived = true;

            foreach ($validated['items'] as $itemData) {
                if ($itemData['received_quantity'] > 0) {
                    $goodsReceipt->items()->create([
                        'purchase_order_item_id' => $itemData['purchase_order_item_id'],
                        'received_quantity' => $itemData['received_quantity'],
                    ]);

                    // Update Inventory Stock
                    $poItem = \Modules\Procurement\Models\PurchaseOrderItem::find($itemData['purchase_order_item_id']);
                    if ($poItem && $poItem->inventoryProduct) {
                        $poItem->inventoryProduct->stock += $itemData['received_quantity'];
                        $poItem->inventoryProduct->save();
                    }
                }
            }

            // Check if PO is fully received
            $po = \Modules\Procurement\Models\PurchaseOrder::with('items')->find($validated['purchase_order_id']);
            foreach ($po->items as $poItem) {
                $totalReceived = \Modules\Procurement\Models\GoodsReceiptItem::where('purchase_order_item_id', $poItem->id)->sum('received_quantity');
                if ($totalReceived < $poItem->quantity) {
                    $allReceived = false;
                    break;
                }
            }

            if ($allReceived) {
                $po->status = 'received';
                $po->save();
            }

            \DB::commit();
            return redirect()->back()->with('success', 'Penerimaan Barang berhasil dicatat dan stok telah ditambahkan.');
        } catch (\Exception $e) {
            \DB::rollBack();
            return redirect()->back()->with('error', 'Gagal mencatat penerimaan barang: ' . $e->getMessage());
        }
    }
}
