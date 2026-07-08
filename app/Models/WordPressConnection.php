<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use App\Models\User;

class WordPressConnection extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_id',
        'site_url',
        'username',
        'application_password',
        'is_active',
    ];

    protected $casts = [
        'application_password' => 'encrypted',
        'is_active' => 'boolean',
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }
}
