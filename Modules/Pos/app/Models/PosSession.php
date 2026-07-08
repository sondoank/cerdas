<?php

namespace Modules\Pos\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use App\Models\User;

class PosSession extends Model
{
    use HasFactory;

    protected $table = 'pos_sessions';

    protected $fillable = [
        'pos_register_id',
        'user_id',
        'cashier_name',
        'opened_at',
        'closed_at',
        'opening_amount',
        'closing_amount',
        'expected_amount',
        'notes',
        'status',
    ];

    protected $casts = [
        'opened_at' => 'datetime',
        'closed_at' => 'datetime',
        'opening_amount' => 'decimal:2',
        'closing_amount' => 'decimal:2',
        'expected_amount' => 'decimal:2',
    ];

    public function register(): BelongsTo
    {
        return $this->belongsTo(PosRegister::class, 'pos_register_id');
    }

    public function cashier(): BelongsTo
    {
        return $this->belongsTo(User::class, 'user_id');
    }

    public function carts(): HasMany
    {
        return $this->hasMany(PosCart::class, 'pos_session_id');
    }

    /**
     * Total sales in this session.
     */
    public function getTotalSalesAttribute(): float
    {
        return (float) $this->carts()->where('status', 'checked_out')->sum('total');
    }

    /**
     * Number of transactions in this session.
     */
    public function getTransactionCountAttribute(): int
    {
        return $this->carts()->where('status', 'checked_out')->count();
    }
}
