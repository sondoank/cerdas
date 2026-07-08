<?php

namespace Modules\Finance\Models;

use Illuminate\Database\Eloquent\Model;

class FinanceBudget extends Model
{
    protected $guarded = ['id'];

    public function account()
    {
        return $this->belongsTo(FinanceAccount::class, 'finance_account_id');
    }
}
