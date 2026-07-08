<?php

namespace Modules\Finance\Models;

use Illuminate\Database\Eloquent\Model;

class FinanceBankStatement extends Model
{
    protected $guarded = ['id'];

    public function user()
    {
        return $this->belongsTo(\App\Models\User::class);
    }

    public function journal()
    {
        return $this->belongsTo(FinanceJournal::class, 'matched_journal_id');
    }
}
