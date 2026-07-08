<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class GhostConnection extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_id',
        'admin_api_url',
        'admin_api_key',
        'is_active',
    ];

    protected $casts = [
        'admin_api_key' => 'encrypted',
        'is_active' => 'boolean',
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }
}
