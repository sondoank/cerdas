<?php

namespace Modules\Pos\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use App\Models\User;

class PosCart extends Model
{
    use HasFactory;

    protected $table = 'pos_carts';

    protected $fillable = [
        'pos_session_id',
        'user_id',
        'customer_name',
        'customer_phone',
        'order_channel',
        'table_number',
        'items',
        'order_notes',
        'subtotal',
        'discount_amount',
        'discount_type',
        'tax_amount',
        'total',
        'amount_tendered',
        'change_amount',
        'payment_method',
        'status',
    ];

    protected $casts = [
        'items' => 'array',
        'subtotal' => 'decimal:2',
        'discount_amount' => 'decimal:2',
        'tax_amount' => 'decimal:2',
        'total' => 'decimal:2',
    ];

    public function session(): BelongsTo
    {
        return $this->belongsTo(PosSession::class, 'pos_session_id');
    }

    public function cashier(): BelongsTo
    {
        return $this->belongsTo(User::class, 'user_id');
    }
}
