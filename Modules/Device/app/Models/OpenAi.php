<?php

namespace Modules\Device\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;
// use Modules\Device\Database\Factories\OpenAiFactory;

class OpenAi extends Model
{
    use HasFactory;

    /**
     * The attributes that are mass assignable.
     */
    protected $fillable = [];

    // protected static function newFactory(): OpenAiFactory
    // {
    //     // return OpenAiFactory::new();
    // }
}
