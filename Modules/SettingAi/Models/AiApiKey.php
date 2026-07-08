<?php

namespace Modules\SettingAi\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class AiApiKey extends Model
{
    use HasFactory;

    protected $fillable = [
        'provider',
        'api_key',
        'is_active',
        'usage_count',
        'max_usage',
        'error_count',
        'last_used_at'
    ];
}
