<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class TumblrConnection extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_id',
        'blog_identifier',
        'consumer_key',
        'consumer_secret',
        'token',
        'token_secret',
        'is_active',
    ];

    protected $casts = [
        'consumer_secret' => 'encrypted',
        'token_secret' => 'encrypted',
        'is_active' => 'boolean',
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }
}
