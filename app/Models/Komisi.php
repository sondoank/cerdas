<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Modules\Order\Models\Order;
use Modules\Pakets\Models\Paket;

class Komisi extends Model
{
    protected $table = 'komisis';

    protected $guarded = [];

    public function pengundang()
    {
        return $this->belongsTo(User::class, 'kode_referral', 'kode_referral');
    }

    public function produk()
    {
        return $this->belongsTo(Paket::class);
    }

    public function order()
    {
        return $this->belongsTo(Order::class, 'order_id', 'id');
    }
}
