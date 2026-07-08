<?php

namespace Modules\Device\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Server extends Model
{
    use HasFactory;

    protected $guarded = [];

    /**
     * Get the host URL.
     *
     * @return string
     */
    public function getHostAttribute()
    {
        return "http://{$this->domain}:{$this->port}";
    }
}
