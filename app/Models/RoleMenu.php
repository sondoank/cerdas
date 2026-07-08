<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class RoleMenu extends Model
{
    //menu
    function menu()
    {
        // list of menu
        return $this->belongsTo(Menu::class);

    }
}
