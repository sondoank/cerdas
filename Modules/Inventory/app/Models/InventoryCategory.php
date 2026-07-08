<?php

namespace Modules\Inventory\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class InventoryCategory extends Model
{
    protected $fillable = ['user_id', 'name', 'description'];

    public function products(): HasMany
    {
        return $this->hasMany(InventoryProduct::class, 'category_id');
    }
}
