<?php

namespace Modules\Production\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Modules\Inventory\Models\InventoryProduct;

class ProductionBomItem extends Model
{
    protected $table = 'production_bom_items';

    protected $fillable = [
        'bom_id',
        'material_product_id',
        'quantity',
    ];

    public function bom(): BelongsTo
    {
        return $this->belongsTo(ProductionBom::class, 'bom_id');
    }

    public function material(): BelongsTo
    {
        return $this->belongsTo(InventoryProduct::class, 'material_product_id');
    }
}
