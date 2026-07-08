<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class HeyzineConnection extends Model
{
    protected $table = 'hey_zine_connections';

    protected $fillable = [
        'user_id',
        'api_key',
        'is_active',
    ];

    protected $casts = [
        'api_key' => 'encrypted',
        'is_active' => 'boolean',
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }
}
