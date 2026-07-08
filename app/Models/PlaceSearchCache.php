<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class PlaceSearchCache extends Model
{
    /**
     * The attributes that are mass assignable.
     *
     * @var array<int, string>
     */
    protected $fillable = [
        'search_key',
        'source',
        'results',
    ];

    /**
     * The attributes that should be cast.
     *
     * @var array<string, string>
     */
    protected $casts = [
        'results' => 'array',
    ];
}
