<?php

namespace Modules\Device\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Modules\Whatsapp\Models\SettingAI;

// use Modules\Device\Database\Factories\DeviceFactory;

class Device extends Model
{
    use HasFactory;

    /**
     * The attributes that are mass assignable.
     */
    protected $guarded = [];

    // protected static function newFactory(): DeviceFactory
    // {
    //     // return DeviceFactory::new();
    // }

    public function server()
    {
        return $this->belongsTo(Server::class);
    }

    // AI
    public function ai()
    {
        return $this->belongsTo(SettingAI::class);
    }

    public function user()
    {
        return $this->belongsTo(\App\Models\User::class);
    }
}

