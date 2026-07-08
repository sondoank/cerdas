<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class SavedRoute extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_id',
        'name',
        'route_data',
        'algorithm',
        'total_distance',
        'total_time',
        'total_cost',
    ];

    protected $casts = [
        'route_data' => 'array',
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }
}
?>
