<?php

namespace Modules\Inventory\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class InventorySupplier extends Model
{
    protected $fillable = [
        'user_id',
        'code',
        'name',
        'contact_person',
        'phone',
        'email',
        'address',
        'status',
        'pic_phone',
        'salutation',
        'nickname',
        'payment_type',
        'term_days',
        'bank_name',
        'bank_account',
        'bank_account_name',
        'tax_id',
        'supplier_category',
        'lead_time_days',
        'notes',
        'document_file',
        'province_id',
        'city_id',
        'district_id'
    ];

    public function provinsi()
    {
        return $this->belongsTo(\App\Models\Provinsi::class, 'province_id');
    }

    public function kabupaten()
    {
        return $this->belongsTo(\App\Models\Kabupaten::class, 'city_id');
    }

    public function kecamatan()
    {
        return $this->belongsTo(\App\Models\Kecamatan::class, 'district_id');
    }

    public function products(): HasMany
    {
        return $this->hasMany(InventoryProduct::class, 'supplier_id');
    }
}
