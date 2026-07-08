<?php

namespace Modules\Procurement\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;
// use Modules\Procurement\Database\Factories\GoodsReceiptFactory;

class GoodsReceipt extends Model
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

    public function items()
    {
        return $this->hasMany(GoodsReceiptItem::class);
    }

    // protected static function newFactory(): GoodsReceiptFactory
    // {
    //     // return GoodsReceiptFactory::new();
    // }
}
