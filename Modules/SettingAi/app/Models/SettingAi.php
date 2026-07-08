<?php

namespace Modules\SettingAi\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;
// use Modules\SettingAi\Database\Factories\SettingAiFactory;

class SettingAi extends Model
{
    use HasFactory;

    /**
     * The attributes that are mass assignable.
     */
    // protected $fillable = [];
    protected $table = 'setting_ais';
    protected $guarded = [];

    // protected static function newFactory(): SettingAiFactory
    // {
    //     // return SettingAiFactory::new();
    // }
}
