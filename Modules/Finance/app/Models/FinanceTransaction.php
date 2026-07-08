<?php

namespace Modules\Finance\Models;

use Illuminate\Database\Eloquent\Model;

class FinanceTransaction extends Model
{
    protected $guarded = ['id'];

    public function account()
    {
        return $this->belongsTo(FinanceAccount::class, 'account_id');
    }

    public function journal()
    {
        return $this->belongsTo(FinanceJournal::class, 'journal_id');
    }
}
