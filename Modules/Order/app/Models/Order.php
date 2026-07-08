<?php

namespace Modules\Order\Models;

use App\Models\User;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Modules\Pakets\Models\Paket;

// use Modules\Order\Database\Factories\OrderFactory;

class Order extends Model
{
    use HasFactory;

    /**
     * The attributes that are mass assignable.
     */
    protected $guarded = [];

    // protected static function newFactory(): OrderFactory
    // {
    //     // return OrderFactory::new();
    // }

    public function package()
    {
        return $this->belongsTo(Paket::class, 'produk', 'name');
    }

    public function pengundang()
    {
        return $this->belongsTo(User::class, 'referral', 'kode_referral');
    }
}
