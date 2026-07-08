<?php

namespace Modules\Inventory\Observers;

use Modules\Inventory\Models\InventoryProduct;
use Modules\Inventory\Jobs\SyncInventoryToAdsJob;

class InventoryProductObserver
{
    /**
     * Handle the InventoryProduct "created" event.
     */
    public function created(InventoryProduct $product): void
    {
        SyncInventoryToAdsJob::dispatch($product->user_id);
    }

    /**
     * Handle the InventoryProduct "updated" event.
     */
    public function updated(InventoryProduct $product): void
    {
        // Hanya sync jika ada perubahan pada field penting yang di-sync
        if ($product->wasChanged(['name', 'sku', 'price', 'stock', 'warehouse_location', 'description', 'category_id', 'is_visible_to_ai'])) {
            SyncInventoryToAdsJob::dispatch($product->user_id);
        }
    }

    /**
     * Handle the InventoryProduct "deleted" event.
     */
    public function deleted(InventoryProduct $product): void
    {
        SyncInventoryToAdsJob::dispatch($product->user_id);
    }
}
