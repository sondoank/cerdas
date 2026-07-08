<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Provinsi extends Model
{
    protected $table = 'provinsis';

    public function kabupatens()
    {
        return $this->hasMany(Kabupaten::class, 'province_id');
    }
}
