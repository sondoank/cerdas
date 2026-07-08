<?php

namespace Modules\Pos\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use App\Models\User;

class PosSetting extends Model
{
    use HasFactory;

    /**
     * The attributes that are mass assignable.
     */
    protected $fillable = [
        'user_id',
        'store_name',
        'store_address',
        'store_logo',
        'receipt_footer',
        'receipt_template',
        'tax_percentage',
        'kitchen_token',
        'emenu_template',
        'emenu_primary_color',
        'emenu_banner',
        'emenu_auto_kitchen',
        'birthday_promo_active',
        'birthday_promo_type',
        'birthday_promo_value',
        'service_mode',
        'sku_generation_type',
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }
}
