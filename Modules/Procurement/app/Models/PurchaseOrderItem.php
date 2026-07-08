<?php

namespace Modules\Procurement\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;
// use Modules\Procurement\Database\Factories\PurchaseOrderItemFactory;

class PurchaseOrderItem extends Model
{
    use HasFactory, \Modules\Procurement\Traits\ScopedByUser;

    /**
     * The attributes that are mass assignable.
     */
    protected $guarded = [];

    public function purchaseOrder()
    {
        return $this->belongsTo(PurchaseOrder::class);
    }

    public function inventoryProduct()
    {
        return $this->belongsTo(\Modules\Inventory\Models\InventoryProduct::class, 'produk_id');
    }

    // protected static function newFactory(): PurchaseOrderItemFactory
    // {
    //     // return PurchaseOrderItemFactory::new();
    // }
}
