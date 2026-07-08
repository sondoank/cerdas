<?php

namespace Modules\Whatsapp\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;
// use Modules\Whatsapp\Database\Factories\BerkalaFactory;

class Berkala extends Model
{
    use HasFactory;

    /**
     * The attributes that are mass assignable.
     */
    // protected $fillable = [];
    protected $table = 'berkala';
    protected $guarded = [];

    // protected static function newFactory(): BerkalaFactory
    // {
    //     // return BerkalaFactory::new();
    // }
}
