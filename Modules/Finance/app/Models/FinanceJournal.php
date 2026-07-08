<?php

namespace Modules\Finance\Models;

use Illuminate\Database\Eloquent\Model;

class FinanceJournal extends Model
{
    protected $guarded = ['id'];

    public function transactions()
    {
        return $this->hasMany(FinanceTransaction::class, 'journal_id');
    }
}
