<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class PosTable extends Model
{
    protected $guarded = [];

    public function scopeForUser($query, $userId)
    {
        return $query->where('user_id', $userId);
    }
}
