<?php

namespace Modules\Finance\Models;

use Illuminate\Database\Eloquent\Model;

class FinanceMapping extends Model
{
    protected $guarded = ['id'];

    public function account()
    {
        return $this->belongsTo(FinanceAccount::class, 'account_id');
    }
}
