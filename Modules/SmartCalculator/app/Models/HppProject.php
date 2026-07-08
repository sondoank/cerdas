<?php

namespace Modules\SmartCalculator\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;
// use Modules\SmartCalculator\Database\Factories\HppProjectFactory;

class HppProject extends Model
{
    use HasFactory;

    /**
     * The attributes that are mass assignable.
     */
    protected $fillable = [
        'user_id',
        'industry_category_id',
        'name',
        'ai_prompt',
        'target_production',
        'target_margin_percent',
        'competitor_price',
        'result_total_variable',
        'result_total_fixed',
        'result_hpp',
    ];

    public function user()
    {
        return $this->belongsTo(\App\Models\User::class);
    }

    public function industryCategory()
    {
        return $this->belongsTo(\App\Models\IndustryCategory::class);
    }

    public function costs()
    {
        return $this->hasMany(HppCost::class, 'hpp_project_id');
    }
}
