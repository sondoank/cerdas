<?php

namespace Modules\Inventory\Models;

use Illuminate\Database\Eloquent\Model;

class InventoryWarehouse extends Model
{
    protected $fillable = ['user_id', 'name'];
}
