<?php

namespace Modules\Whatsapp\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;
// use Modules\Whatsapp\Database\Factories\SettingAIFactory;

class SettingAI extends Model
{
    use HasFactory;

    protected $table = 'setting_ais';
    /**
     * The attributes that are mass assignable.
     */
    protected $fillable = [];

    // protected static function newFactory(): SettingAIFactory
    // {
    //     // return SettingAIFactory::new();
    // }
}
