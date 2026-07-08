<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class AiTransaction extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_id',
        'feature',
        'cost',
        'balance_before',
        'balance_after',
        'description',
    ];

    protected $casts = [
        'cost' => 'decimal:2',
        'balance_before' => 'decimal:2',
        'balance_after' => 'decimal:2',
    ];

    /**
     * Relationship with User
     */
    public function user()
    {
        return $this->belongsTo(User::class);
    }

    /**
     * Log AI transaction and deduct balance
     */
    public static function logAndDeduct($userId, $feature, $cost, $description = null)
    {
        $user = User::findOrFail($userId);
        
        // Check if user has enough balance
        if ($user->credit_balance < $cost) {
            throw new \Exception('Saldo AI tidak mencukupi. Silakan top up terlebih dahulu.');
        }

        $balanceBefore = $user->credit_balance;
        $balanceAfter = $balanceBefore - $cost;

        // Deduct balance
        $user->credit_balance = $balanceAfter;
        $user->save();

        // Log transaction
        return self::create([
            'user_id' => $userId,
            'feature' => $feature,
            'cost' => $cost,
            'balance_before' => $balanceBefore,
            'balance_after' => $balanceAfter,
            'description' => $description,
        ]);
    }
}
