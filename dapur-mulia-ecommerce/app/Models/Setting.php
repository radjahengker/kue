<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Setting extends Model
{
    use HasFactory;

    protected $fillable = [
        'key_name',
        'value',
        'group_name',
    ];

    public static function getValue($key, $default = null)
    {
        $setting = self::where('key_name', $key)->first();
        return $setting ? $setting->value : $default;
    }

    public static function getGroup($group)
    {
        return self::where('group_name', $group)->pluck('value', 'key_name');
    }

    public static function setValue($key, $value, $group = 'general')
    {
        return self::updateOrCreate(
            ['key_name' => $key],
            ['value' => $value, 'group_name' => $group]
        );
    }
}

