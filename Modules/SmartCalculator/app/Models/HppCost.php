<?php

namespace Modules\SmartCalculator\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;
// use Modules\SmartCalculator\Database\Factories\HppCostFactory;

class HppCost extends Model
{
    use HasFactory;

    /**
     * The attributes that are mass assignable.
     */
    protected $fillable = [
        'hpp_project_id',
        'cost_type',
        'name',
        'unit',
        'price',
        'usage_per_product',
    ];

    public function project()
    {
        return $this->belongsTo(HppProject::class, 'hpp_project_id');
    }
}
