<?php

namespace Modules\Inventory\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class InventoryProduct extends Model
{
    protected $fillable = [
        'user_id',
        'category_id',
        'supplier_id',
        'name',
        'sku',
        'description',
        'price',
        'cost_price',
        'stock',
        'min_stock',
        'unit',
        'image',
        'gallery',
        'warehouse_location',
        'is_visible_to_ai',
        'product_type',
        'batch_number',
        'expiry_date',
        'badge',
        'condition',
        'marketplace_links'
    ];

    protected $casts = [
        'is_visible_to_ai' => 'boolean',
        'price' => 'decimal:2',
        'cost_price' => 'decimal:2',
        'gallery' => 'array',
        'marketplace_links' => 'array',
    ];

    public function category(): BelongsTo
    {
        return $this->belongsTo(InventoryCategory::class, 'category_id');
    }

    public function supplier(): BelongsTo
    {
        return $this->belongsTo(InventorySupplier::class, 'supplier_id');
    }

    public function addons()
    {
        return $this->hasMany(\App\Models\PosProductAddon::class, 'product_id');
    }

    public function variants()
    {
        return $this->hasMany(InventoryProductVariant::class, 'product_id');
    }
}
