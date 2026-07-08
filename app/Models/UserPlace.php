<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class UserPlace extends Model
{
    protected $guarded = [];

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function masterPlace()
    {
        return $this->belongsTo(MasterPlace::class);
    }

    public function visits()
    {
        return $this->hasMany(Visit::class);
    }
}
