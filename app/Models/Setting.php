<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Setting extends Model
{
    protected $fillable = [
        'group',
        'key',
        'value',
        'description',
    ];

    public static function get(string $key, $default = null)
    {
        $record = static::where('key', $key)->first();
        return $record ? $record->value : $default;
    }

    public static function setMany(string $group, array $pairs): void
    {
        foreach ($pairs as $key => $value) {
            static::updateOrCreate(
                ['key' => $key],
                ['group' => $group, 'value' => $value]
            );
        }
    }

    public static function set(string $key, $value, ?string $group = null): void
    {
        static::updateOrCreate(
            ['key' => $key],
            [
                'value' => $value,
                'group' => $group ?? explode('.', $key)[0] ?? 'general'
            ]
        );
    }
}

