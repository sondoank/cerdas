<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Kecamatan extends Model
{
    protected $table = 'kecamatans';

    public function kabupaten()
    {
        return $this->belongsTo(Kabupaten::class, 'regency_id');
    }
}
