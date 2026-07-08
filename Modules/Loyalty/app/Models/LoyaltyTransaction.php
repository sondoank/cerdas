<?php

namespace Modules\Loyalty\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;
// use Modules\Loyalty\Database\Factories\LoyaltyTransactionFactory;

class LoyaltyTransaction extends Model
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

    public function posCart()
    {
        return $this->belongsTo(\Modules\Pos\Models\PosCart::class);
    }

    // protected static function newFactory(): LoyaltyTransactionFactory
    // {
    //     // return LoyaltyTransactionFactory::new();
    // }
}
