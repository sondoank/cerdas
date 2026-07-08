<?php

namespace Modules\Asset\app\Models;

use Illuminate\Database\Eloquent\Model;

class AssetAssignmentLog extends Model
{
    protected $fillable = [
        'asset_id',
        'assigned_to',
        'date_assigned',
        'date_returned',
        'notes',
    ];

    public function asset()
    {
        return $this->belongsTo(CompanyAsset::class, 'asset_id');
    }
}
