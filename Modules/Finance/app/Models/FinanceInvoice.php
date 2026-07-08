<?php

namespace Modules\Finance\Models;

use Illuminate\Database\Eloquent\Model;
use App\Models\User;

class FinanceInvoice extends Model
{
    protected $guarded = ['id'];

    public function user()
    {
        return $this->belongsTo(User::class);
    }
}
