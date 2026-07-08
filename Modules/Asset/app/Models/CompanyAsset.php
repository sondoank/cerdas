<?php

namespace Modules\Asset\app\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Carbon\Carbon;

class CompanyAsset extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_id',
        'asset_code',
        'name',
        'brand',
        'location',
        'category',
        'condition',
        'purchase_date',
        'purchase_price',
        'estimated_life_months',
        'salvage_value',
        'assigned_to',
        'notes',
        'photo_path',
        'receipt_path',
        'warranty_months',
        'last_audited_at',
        'audit_status',
        'status'
    ];

    protected $appends = ['current_value', 'monthly_depreciation', 'warranty_end_date', 'warranty_status'];

    public function maintenanceLogs()
    {
        return $this->hasMany(AssetMaintenanceLog::class, 'asset_id')->orderBy('maintenance_date', 'desc');
    }

    public function assignmentLogs()
    {
        return $this->hasMany(AssetAssignmentLog::class, 'asset_id')->orderBy('date_assigned', 'desc');
    }

    /**
     * Calculate Straight-Line Monthly Depreciation
     */
    public function getMonthlyDepreciationAttribute()
    {
        if ($this->estimated_life_months <= 0) {
            return 0;
        }
        $depreciableBase = $this->purchase_price - $this->salvage_value;
        if ($depreciableBase <= 0) {
            return 0;
        }
        return $depreciableBase / $this->estimated_life_months;
    }

    /**
     * Calculate Current Book Value
     */
    public function getCurrentValueAttribute()
    {
        if (!$this->purchase_date || $this->estimated_life_months <= 0) {
            return $this->purchase_price;
        }

        $purchaseDate = Carbon::parse($this->purchase_date);
        $now = Carbon::now();
        
        // Months passed since purchase
        $monthsPassed = $purchaseDate->diffInMonths($now);

        if ($monthsPassed <= 0) {
            return $this->purchase_price;
        }

        // Cap at maximum estimated life
        if ($monthsPassed > $this->estimated_life_months) {
            $monthsPassed = $this->estimated_life_months;
        }

        $accumulatedDepreciation = $this->monthly_depreciation * $monthsPassed;
        $currentValue = $this->purchase_price - $accumulatedDepreciation;

        // Ensure it doesn't go below salvage value or 0
        return max($currentValue, $this->salvage_value, 0);
    }

    public function getWarrantyEndDateAttribute()
    {
        if (!$this->purchase_date || $this->warranty_months <= 0) {
            return null;
        }
        return Carbon::parse($this->purchase_date)->addMonths($this->warranty_months)->format('Y-m-d');
    }

    public function getWarrantyStatusAttribute()
    {
        $endDate = $this->warranty_end_date;
        if (!$endDate) {
            return 'Tidak Ada Garansi';
        }

        $end = Carbon::parse($endDate);
        $now = Carbon::now();

        if ($now->greaterThan($end)) {
            return 'Kedaluwarsa';
        }

        $daysLeft = $now->diffInDays($end);
        if ($daysLeft <= 30) {
            return 'Akan Habis (' . $daysLeft . ' hari)';
        }

        return 'Aktif';
    }
}
