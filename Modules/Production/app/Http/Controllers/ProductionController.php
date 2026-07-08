<?php

namespace Modules\Production\Http\Controllers;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Inertia\Inertia;
use Modules\Production\Models\ProductionBatch;
use Modules\Production\Models\ProductionBom;
use Modules\Inventory\Models\InventoryProduct;
use Modules\Inventory\Models\InventoryTransaction;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

use Carbon\Carbon;
use Modules\Production\Jobs\SyncProductionToAdsJob;

class ProductionController extends Controller
{
    public function index(Request $request)
    {
        $user_id = $request->user()->id;

        $stats = [
            'total' => ProductionBatch::where('user_id', $user_id)->count(),
            'in_progress' => ProductionBatch::where('user_id', $user_id)->where('status', 'in_progress')->count(),
            'completed' => ProductionBatch::where('user_id', $user_id)->where('status', 'completed')->count(),
            'failed' => ProductionBatch::where('user_id', $user_id)->where('status', 'failed')->count() + ProductionBatch::where('user_id', $user_id)->sum('defective_quantity'),
        ];

        $batches = ProductionBatch::with('bom.product')
            ->where('user_id', $user_id)
            ->orderBy('created_at', 'desc')
            ->paginate(10);

        return Inertia::render('Production::Index', [
            'stats' => $stats,
            'batches' => $batches
        ]);
    }

    public function create(Request $request)
    {
        $user_id = $request->user()->id;
        $boms = ProductionBom::with('product')->where('user_id', $user_id)->get();
        return Inertia::render('Production::Create', [
            'boms' => $boms
        ]);
    }

    public function store(Request $request)
    {
        $request->validate([
            'bom_id' => 'required|exists:production_boms,id',
            'target_quantity' => 'required|numeric|min:1',
            'start_date' => 'required|date',
            'notes' => 'nullable|string'
        ]);

        $bom = ProductionBom::where('id', $request->bom_id)->where('user_id', $request->user()->id)->firstOrFail();

        $batch = ProductionBatch::create([
            'user_id' => $request->user()->id,
            'batch_number' => 'PRD-' . strtoupper(Str::random(6)),
            'bom_id' => $bom->id,
            'target_quantity' => $request->target_quantity,
            'start_date' => $request->start_date,
            'status' => 'draft',
            'notes' => $request->notes,
        ]);

        // Auto-sync after creation
        SyncProductionToAdsJob::dispatch($request->user()->id);

        return redirect()->route('production.show', $batch->id)->with('success', __('Batch produksi berhasil dibuat.'));
    }

    public function show(Request $request, $id)
    {
        $batch = ProductionBatch::with(['bom.product', 'bom.items.material'])
            ->where('id', $id)
            ->where('user_id', $request->user()->id)
            ->firstOrFail();

        return Inertia::render('Production::Show', [
            'batch' => $batch
        ]);
    }

    public function updateStatus(Request $request, $id)
    {
        $batch = ProductionBatch::with(['bom.items'])->where('id', $id)->where('user_id', $request->user()->id)->firstOrFail();

        $request->validate([
            'status' => 'required|in:in_progress,completed,failed',
            'completed_quantity' => 'required_if:status,completed|numeric|min:0',
            'defective_quantity' => 'nullable|numeric|min:0',
        ]);

        try {
            DB::beginTransaction();

            $batch->status = $request->status;

            if ($request->status === 'completed') {
                $batch->completed_quantity = $request->completed_quantity ?? 0;
                $batch->defective_quantity = $request->defective_quantity ?? 0;
                $batch->end_date = Carbon::now();

                // Inventory Integration
                // 1. Deduct raw materials based on BoM and Target/Actual Quantity
                // For simplicity, we assume raw materials were consumed based on target quantity or completed quantity.
                // Usually, materials are issued based on target, but let's use completed + defective for actual consumption.
                $total_produced = $batch->completed_quantity + $batch->defective_quantity;
                
                // If nothing was produced, we might not deduct. But if it's completed, we deduct proportional to what was attempted.
                $ratio = $total_produced > 0 ? ($total_produced / $batch->target_quantity) : 1; // Fallback to target if total is 0 but status is completed

                foreach ($batch->bom->items as $item) {
                    $material = InventoryProduct::where('id', $item->material_product_id)
                                    ->where('user_id', $request->user()->id)
                                    ->lockForUpdate()
                                    ->first();
                    if ($material) {
                        $consumed = $item->quantity * $batch->target_quantity; // Typically consumes full target
                        $material->stock -= $consumed;
                        $material->save();

                        InventoryTransaction::create([
                            'user_id' => $request->user()->id,
                            'product_id' => $material->id,
                            'type' => 'production_out',
                            'quantity' => $consumed,
                            'notes' => 'Used in Production Batch ' . $batch->batch_number,
                            'transaction_date' => Carbon::now()
                        ]);
                    }
                }

                // 2. Add Finished Goods
                if ($batch->completed_quantity > 0) {
                    $finishedGood = InventoryProduct::where('id', $batch->bom->product_id)
                                        ->where('user_id', $request->user()->id)
                                        ->lockForUpdate()
                                        ->first();
                    if ($finishedGood) {
                        $finishedGood->stock += $batch->completed_quantity;
                        $finishedGood->save();

                        InventoryTransaction::create([
                            'user_id' => $request->user()->id,
                            'product_id' => $finishedGood->id,
                            'type' => 'production_in',
                            'quantity' => $batch->completed_quantity,
                            'notes' => 'Received from Production Batch ' . $batch->batch_number,
                            'transaction_date' => Carbon::now()
                        ]);
                    }
                }

                // 3. Log Defective items (Gudang Cacat scenario)
                if ($batch->defective_quantity > 0) {
                     InventoryTransaction::create([
                        'user_id' => $request->user()->id,
                        'product_id' => $batch->bom->product_id,
                        'type' => 'production_defect',
                        'quantity' => $batch->defective_quantity,
                        'notes' => 'Defective from Production Batch ' . $batch->batch_number,
                        'transaction_date' => Carbon::now()
                    ]);
                }
            }

            $batch->save();

            DB::commit();

            // Auto-sync after status update
            SyncProductionToAdsJob::dispatch($request->user()->id);

            return redirect()->back()->with('success', __('Status batch berhasil diperbarui.'));

        } catch (\Exception $e) {
            DB::rollBack();
            return redirect()->back()->withErrors(['error' => __('Terjadi kesalahan: ') . $e->getMessage()]);
        }
    }

    public function syncToAds(Request $request)
    {
        $userId = $request->user()->id;
        SyncProductionToAdsJob::dispatch($userId);
        return redirect()->back()->with('success', __('Sinkronisasi data produksi ke AI sedang berjalan di latar belakang.'));
    }
}
