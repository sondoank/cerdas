<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class MobileAgent extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_id',
        'agent_token',
        'device_name',
        'device_model',
        'is_online',
        'last_seen_at',
    ];
}
