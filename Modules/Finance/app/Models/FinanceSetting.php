<?php

namespace Modules\Finance\Models;

use Illuminate\Database\Eloquent\Model;

class FinanceSetting extends Model
{
    protected $guarded = ['id'];

    /**
     * Get a setting value for a user.
     */
    public static function get(int $userId, string $key, $default = null)
    {
        $setting = static::where('user_id', $userId)->where('key', $key)->first();
        return $setting ? $setting->value : $default;
    }

    /**
     * Set (insert or update) a setting value for a user.
     */
    public static function set(int $userId, string $key, $value): void
    {
        static::updateOrCreate(
            ['user_id' => $userId, 'key' => $key],
            ['value' => $value]
        );
    }
}
