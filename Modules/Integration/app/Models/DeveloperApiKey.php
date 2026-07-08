<?php

namespace Modules\Integration\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Str;

class DeveloperApiKey extends Model
{
    protected $fillable = [
        'user_id',
        'name',
        'api_key',
        'last_used_at',
        'is_active',
    ];

    protected static function boot()
    {
        parent::boot();
        static::creating(function ($model) {
            if (empty($model->api_key)) {
                $model->api_key = 'sk_' . Str::random(40);
            }
        });
    }

    public function user()
    {
        return $this->belongsTo(\App\Models\User::class);
    }
}
