<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Support\Facades\Crypt;

class SocialMediaAccount extends Model
{
    protected $fillable = [
        'user_id',
        'platform',
        'account_name',
        'account_id',
        'profile_picture',
        'access_token',
        'refresh_token',
        'token_expires_at',
        'platform_data',
        'is_active',
        'last_synced_at',
        'bot_token',
        'bot_username',
        'bot_name',
    ];

    protected $casts = [
        'platform_data' => 'array',
        'is_active' => 'boolean',
        'token_expires_at' => 'datetime',
        'last_synced_at' => 'datetime',
    ];

    protected $hidden = [
        'access_token',
        'refresh_token',
        'bot_token',
    ];

    // Relationships
    public function user(): BelongsTo
    {
        return $this->belongsTo(\App\Models\User::class);
    }

    // Accessors & Mutators for Token Encryption
    public function setAccessTokenAttribute($value)
    {
        $this->attributes['access_token'] = $value ? Crypt::encryptString($value) : null;
    }

    public function getAccessTokenAttribute($value)
    {
        return $value ? Crypt::decryptString($value) : null;
    }

    public function setRefreshTokenAttribute($value)
    {
        $this->attributes['refresh_token'] = $value ? Crypt::encryptString($value) : null;
    }

    public function getRefreshTokenAttribute($value)
    {
        return $value ? Crypt::decryptString($value) : null;
    }

    public function setBotTokenAttribute($value)
    {
        $this->attributes['bot_token'] = $value ? Crypt::encryptString($value) : null;
    }

    public function getBotTokenAttribute($value)
    {
        return $value ? Crypt::decryptString($value) : null;
    }

    // Helper Methods
    public function isTokenExpired(): bool
    {
        if (!$this->token_expires_at) {
            return false;
        }
        return now()->greaterThan($this->token_expires_at);
    }

    public function getPlatformIcon(): string
    {
        $icons = [
            'facebook' => 'fab fa-facebook',
            'instagram' => 'fab fa-instagram',
            'twitter' => 'fab fa-twitter',
            'tiktok' => 'fab fa-tiktok',
            'youtube' => 'fab fa-youtube',
            'telegram' => 'fab fa-telegram',
            'linkedin' => 'fab fa-linkedin',
            'google' => 'fab fa-google',
        ];

        return $icons[$this->platform] ?? 'fas fa-share-alt';
    }

    public function getPlatformColor(): string
    {
        $colors = [
            'facebook' => '#1877F2',
            'instagram' => '#E4405F',
            'twitter' => '#1DA1F2',
            'tiktok' => '#000000',
            'youtube' => '#FF0000',
            'telegram' => '#0088CC',
            'linkedin' => '#0A66C2',
            'google' => '#4285F4',
        ];

        return $colors[$this->platform] ?? '#6B7280';
    }
}
