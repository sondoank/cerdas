<?php

namespace Modules\Finance\Models;

use Illuminate\Database\Eloquent\Model;

class FinanceInvoicePayment extends Model
{
    protected $guarded = ['id'];
    
    protected $casts = [
        'payment_date' => 'date',
    ];

    public function invoice()
    {
        return $this->belongsTo(FinanceInvoice::class, 'finance_invoice_id');
    }

    public function journal()
    {
        return $this->belongsTo(FinanceJournal::class, 'finance_journal_id');
    }
}
