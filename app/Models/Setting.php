<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Setting extends Model
{
    protected $primaryKey = 'key';
    public $incrementing = false;
    protected $keyType = 'string';
    public $timestamps = false;
    protected $guarded = [];

    protected static array $memo = [];

    public static function get(string $key, string $default = ''): string
    {
        if (app()->runningUnitTests()) {
            try {
                return (string) (self::query()->where('key', $key)->value('value') ?? $default);
            } catch (\Throwable $e) {
                return $default;
            }
        }

        if (!isset(self::$memo['__loaded'])) {
            try {
                self::$memo = self::pluck('value', 'key')->all() + ['__loaded' => 1];
            } catch (\Throwable $e) {
                self::$memo = ['__loaded' => 1];
            }
        }
        return (string) (self::$memo[$key] ?? $default);
    }

    public static function put(string $key, ?string $value): void
    {
        self::updateOrCreate(['key' => $key], ['value' => $value]);
        self::clearCache();
    }

    public static function clearCache(): void
    {
        self::$memo = [];
    }
}
