<?php

namespace Modules\Produk\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;
// use Modules\Produk\Database\Factories\ProdukFactory;

class Produk extends Model
{
    use HasFactory;

    /**
     * The attributes that are mass assignable.
     */
    protected $guarded = [];

    // protected static function newFactory(): ProdukFactory
    // {
    //     // return ProdukFactory::new();
    // }
}
