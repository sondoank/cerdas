<?php

namespace Modules\Whatsapp\Models;

use Illuminate\Database\Eloquent\Model;

class MetaCatalog extends Model
{
    protected $table = 'meta_catalogs';

    protected $fillable = [
        'user_id',
        'catalog_id',
        'name',
        'is_active',
    ];
}
