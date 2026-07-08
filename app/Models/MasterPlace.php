<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class MasterPlace extends Model
{
    protected $guarded = [];

    public function userPlaces()
    {
        return $this->hasMany(UserPlace::class);
    }
}
