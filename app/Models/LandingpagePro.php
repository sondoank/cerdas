<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Modules\Device\Models\Device;

class LandingpagePro extends Model
{
    use HasFactory;

    protected $table = 'landingpage_pros';
    
    protected $guarded = ['id'];

    // Cast JSON columns automatically
    protected $casts = [
        'components' => 'array',
        'design' => 'array',
        'status' => 'boolean',
        'enable_auto_reply' => 'boolean',
        'enable_lead_rotator' => 'boolean',
        'rotator_numbers' => 'array',
    ];

    public function getWaNumberAttribute()
    {
        if (!empty($this->rotator_numbers) && is_array($this->rotator_numbers) && count($this->rotator_numbers) > 0) {
            return $this->rotator_numbers[0];
        }

        if (!empty($this->floating_wa_number)) {
            return $this->floating_wa_number;
        }

        if (is_array($this->components)) {
            foreach ($this->components as $comp) {
                if (($comp['type'] ?? '') === 'product_list' && !empty($comp['data']['wa_number'])) {
                    return $comp['data']['wa_number'];
                }
            }
        }
        
        return null;
    }

    public function user()
    {
        return $this->belongsTo(User::class);
    }
    
    public function device()
    {
        return $this->belongsTo(Device::class);
    }

    public function inventoryProduct()
    {
        return $this->belongsTo(\Modules\Inventory\Models\InventoryProduct::class, 'inventory_product_id');
    }
}
