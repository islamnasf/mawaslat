<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Setting extends Model
{
    protected $fillable = ['key', 'value'];

    public static array $defaults = [
        'base_fare' => 14,
        'per_km' => 3.7,
        'per_min' => 0.66,
        'min_fare' => 23,
        'commission_pct' => 10,
        'booking_fee' => 2,
        'max_surge' => 1.5,
        'daily_cap' => 50,
        'peak_surge' => 1.3,
    ];

    public static function get(string $key, $default = null)
    {
        $fallback = $default ?? (self::$defaults[$key] ?? null);
        $row = static::query()->where('key', $key)->first();

        return $row ? (float) $row->value : $fallback;
    }

    public static function text(string $key, string $default = ''): string
    {
        $row = static::query()->where('key', $key)->first();

        return $row ? (string) $row->value : $default;
    }

    public static function put(string $key, $value): void
    {
        static::updateOrCreate(['key' => $key], ['value' => (string) $value]);
    }

    public static function allValues(): array
    {
        $out = self::$defaults;
        foreach (static::query()->get() as $row) {
            $out[$row->key] = (float) $row->value;
        }

        return $out;
    }
}
