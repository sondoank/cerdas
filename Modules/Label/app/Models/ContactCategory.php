<?php

namespace Modules\Label\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;
// use Modules\Label\Database\Factories\ContactCategoryFactory;

class ContactCategory extends Model
{
    use HasFactory;

    protected $table = 'contact_categories';

    /**
     * The attributes that are mass assignable.
     */
    protected $guarded = [];

    // protected static function newFactory(): ContactCategoryFactory
    // {
    //     // return ContactCategoryFactory::new();
    // }
}
