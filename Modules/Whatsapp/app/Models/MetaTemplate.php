<?php

namespace Modules\Whatsapp\Models;

use Illuminate\Database\Eloquent\Model;

class MetaTemplate extends Model
{
    protected $fillable = [
        'user_id',
        'meta_template_id',
        'name',
        'category',
        'language',
        'status',
        'waba_id',
        'components'
    ];

    protected $casts = [
        'components' => 'array'
    ];
}
