<?php

namespace Modules\Asset\app\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use App\Models\User;

class AssetSetting extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_id',
        'qr_security_level',
        'qr_global_pin',
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }
}
