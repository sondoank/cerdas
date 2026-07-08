<?php

namespace Modules\Tutorial\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;
// use Modules\Tutorial\Database\Factories\TutorialFactory;

class Tutorial extends Model
{
    use HasFactory;
    protected $table = 'tutorials';

    /**
     * The attributes that are mass assignable.
     */
    protected $guarded = [];

    // protected static function newFactory(): TutorialFactory
    // {
    //     // return TutorialFactory::new();
    // }
}
