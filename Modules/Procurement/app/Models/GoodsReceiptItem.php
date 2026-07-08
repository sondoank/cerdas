<?php

namespace Modules\Procurement\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;
// use Modules\Procurement\Database\Factories\GoodsReceiptItemFactory;

class GoodsReceiptItem extends Model
{
    use HasFactory, \Modules\Procurement\Traits\ScopedByUser;

    /**
     * The attributes that are mass assignable.
     */
    protected $guarded = [];

    public function goodsReceipt()
    {
        return $this->belongsTo(GoodsReceipt::class);
    }

    public function purchaseOrderItem()
    {
        return $this->belongsTo(PurchaseOrderItem::class);
    }

    // protected static function newFactory(): GoodsReceiptItemFactory
    // {
    //     // return GoodsReceiptItemFactory::new();
    // }
}
