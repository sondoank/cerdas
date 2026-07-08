<?php

namespace Modules\Pos\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasOne;
use Illuminate\Support\Str;

class PosRegister extends Model
{
    use HasFactory;

    protected $table = 'pos_registers';

    protected $fillable = [
        'user_id',
        'name',
        'token',
        'pin',
        'description',
        'status',
    ];

    protected static function boot()
    {
        parent::boot();

        static::creating(function ($model) {
            if (empty($model->token)) {
                $model->token = Str::random(32);
            }
        });
    }

    /**
     * Get all sessions for this register.
     */
    public function sessions(): HasMany
    {
        return $this->hasMany(PosSession::class, 'pos_register_id');
    }

    /**
     * Get the currently active (open) session.
     */
    public function activeSession(): HasOne
    {
        return $this->hasOne(PosSession::class, 'pos_register_id')
            ->where('status', 'open')
            ->latest();
    }

    /**
     * Get all carts through sessions.
     */
    public function carts()
    {
        return $this->hasManyThrough(PosCart::class, PosSession::class, 'pos_register_id', 'pos_session_id');
    }

    /**
     * Generate a fresh token.
     */
    public function regenerateToken(): string
    {
        $this->token = Str::random(32);
        $this->save();
        return $this->token;
    }

    /**
     * Get the unique URL for this register.
     */
    public function getPosUrlAttribute(): string
    {
        return url('/pos/register/' . $this->token);
    }
}
