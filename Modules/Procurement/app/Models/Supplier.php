<?php

namespace Modules\Procurement\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Supplier extends Model
{
    use HasFactory, \Modules\Procurement\Traits\ScopedByUser;

    protected $guarded = [];

    protected $casts = [
        'status' => 'boolean',
        'credit_limit' => 'decimal:2',
        'rating' => 'integer',
        'product_categories' => 'array',
        'partnership_since' => 'date',
    ];

    public function purchaseOrders()
    {
        return $this->hasMany(PurchaseOrder::class);
    }
}
