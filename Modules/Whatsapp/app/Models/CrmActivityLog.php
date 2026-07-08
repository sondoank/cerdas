<?php

namespace Modules\Whatsapp\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class CrmActivityLog extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_id',
        'device_id',
        'target',
        'message',
        'status',
        'type'
    ];
}
