<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class BloggerOauthToken extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_id',
        'blog_id',
        'blog_name',
        'blog_url',
        'access_token',
        'refresh_token',
        'expires_in',
        'token_expires_at',
    ];

    protected $casts = [
        'token_expires_at' => 'datetime',
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }
}
