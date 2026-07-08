<?php

namespace Modules\Whatsapp\Models;

use Illuminate\Database\Eloquent\Model;

class MetaWebhookLog extends Model
{
    protected $table = 'meta_webhook_logs';

    protected $fillable = [
        'user_id',
        'type',
        'payload',
        'meta_id',
    ];

    protected $casts = [
        'payload' => 'array',
    ];
}
