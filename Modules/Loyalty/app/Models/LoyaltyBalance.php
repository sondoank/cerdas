<?php

namespace Modules\Loyalty\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;
// use Modules\Loyalty\Database\Factories\LoyaltyBalanceFactory;

class LoyaltyBalance extends Model
{
    use HasFactory;

    /**
     * The attributes that are mass assignable.
     */
    protected $guarded = [];

    public function user()
    {
        return $this->belongsTo(\App\Models\User::class);
    }

    // protected static function newFactory(): LoyaltyBalanceFactory
    // {
    //     // return LoyaltyBalanceFactory::new();
    // }
}
