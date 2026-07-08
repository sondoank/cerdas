<?php

namespace Modules\Whatsapp\Models;

use Illuminate\Database\Eloquent\Model;

class MetaFlow extends Model
{
    protected $table = 'meta_flows';

    protected $fillable = [
        'user_id',
        'flow_id',
        'name',
        'status',
    ];
}
