<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class BlogArticle extends Model
{
    protected $guarded = ['id'];
    protected $casts = [
        'published_at' => 'datetime',
        'is_notified' => 'boolean',
        'notification_sent_at' => 'datetime',
    ];
}
