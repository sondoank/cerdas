<?php

namespace Modules\Whatsapp\Models;

use Illuminate\Database\Eloquent\Model;
use App\Models\User;

class MetaMedia extends Model
{
    protected $table = 'meta_media';

    protected $fillable = [
        'user_id',
        'meta_media_id',
        'file_name',
        'file_type',
        'mime_type',
        'size',
        'path',
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }
}
