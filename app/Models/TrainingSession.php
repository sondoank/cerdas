<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Carbon\Carbon;

class TrainingSession extends Model
{
    use HasFactory;

    protected $table = 'training_sessions';

    protected $guarded = [];

    protected $casts = [
        'scheduled_at' => 'datetime',
        'is_active' => 'boolean',
    ];

    /**
     * Scope: active training sessions (aktif dan belum lewat).
     */
    public function scopeActive($query)
    {
        return $query->where('is_active', true)
                     ->where('scheduled_at', '>=', now()->subHours(2)); // masih dalam 2 jam setelah jadwal
    }

    /**
     * Scope: upcoming training sessions.
     */
    public function scopeUpcoming($query)
    {
        return $query->where('is_active', true)
                     ->where('scheduled_at', '>=', now())
                     ->orderBy('scheduled_at', 'asc');
    }

    /**
     * Get the latest active training.
     */
    public static function getLatestActive()
    {
        return static::active()->orderBy('scheduled_at', 'asc')->first();
    }

    /**
     * Check if training is ongoing or upcoming.
     */
    public function getIsOngoingAttribute(): bool
    {
        $start = Carbon::parse($this->scheduled_at);
        $end = $start->copy()->addMinutes($this->duration_minutes);
        return now()->between($start, $end);
    }

    /**
     * Get formatted scheduled time.
     */
    public function getFormattedScheduledAtAttribute(): string
    {
        return Carbon::parse($this->scheduled_at)
            ->locale('id')
            ->isoFormat('dddd, D MMMM YYYY [pukul] HH:mm [WIB]');
    }
}
