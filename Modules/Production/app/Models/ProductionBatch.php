<?php

namespace Modules\Production\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class ProductionBatch extends Model
{
    protected $table = 'production_batches';

    protected $fillable = [
        'user_id',
        'batch_number',
        'bom_id',
        'target_quantity',
        'start_date',
        'end_date',
        'status',
        'completed_quantity',
        'defective_quantity',
        'notes',
    ];

    protected $casts = [
        'start_date' => 'date',
        'end_date' => 'date',
        'target_quantity' => 'decimal:2',
        'completed_quantity' => 'decimal:2',
        'defective_quantity' => 'decimal:2',
    ];

    public function bom(): BelongsTo
    {
        return $this->belongsTo(ProductionBom::class, 'bom_id');
    }
}
