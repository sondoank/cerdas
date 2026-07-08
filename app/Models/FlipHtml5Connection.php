<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class FlipHtml5Connection extends Model
{
    use HasFactory;

    protected $table = 'fliphtml5_connections';

    protected $fillable = [
        'user_id',
        'api_key',
        'api_secret',
        'account_email',
        'is_active',
        'last_sync_at',
    ];

    protected $casts = [
        'is_active' => 'boolean',
        'last_sync_at' => 'datetime',
        'api_key' => 'encrypted',
        'api_secret' => 'encrypted',
    ];

    /**
     * Get the user that owns the connection.
     */
    public function user()
    {
        return $this->belongsTo(User::class);
    }
}
