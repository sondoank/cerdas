<?php

namespace Modules\Pakets\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;
// use Modules\Pakets\Database\Factories\PaketFactory;

class Paket extends Model
{
    use HasFactory;
    protected $table = 'pakets';

    /**
     * The attributes that are mass assignable.
     */
    protected $guarded = [];

    // protected static function newFactory(): PaketFactory
    // {
    //     // return PaketFactory::new();
    // }
}
