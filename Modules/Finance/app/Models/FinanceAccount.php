<?php

namespace Modules\Finance\Models;

use Illuminate\Database\Eloquent\Model;

class FinanceAccount extends Model
{
    protected $guarded = ['id'];

    public function transactions()
    {
        return $this->hasMany(FinanceTransaction::class, 'account_id');
    }

    public function getBalanceAttribute()
    {
        $debit = $this->transactions()->sum('debit');
        $credit = $this->transactions()->sum('kredit');

        // Untuk Asset dan Expense, Saldo Normal adalah Debit (Debit - Credit)
        // Untuk Liability, Equity, dan Revenue, Saldo Normal adalah Credit (Credit - Debit)
        if (in_array($this->type, ['asset', 'expense'])) {
            return $debit - $credit;
        }

        return $credit - $debit;
    }
}
