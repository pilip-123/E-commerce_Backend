<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Schema;
use Throwable;

/**
 * System-wide key/value settings (shared by every user), cached forever
 * and refreshed whenever a value is saved.
 */
class AppSetting extends Model
{
    private const CACHE_KEY = 'app_settings.all';

    protected $fillable = ['key', 'value'];

    public static function getValue(string $key, mixed $default = null): mixed
    {
        return static::allValues()[$key] ?? $default;
    }

    public static function setValue(string $key, ?string $value): void
    {
        static::updateOrCreate(['key' => $key], ['value' => $value]);
        Cache::forget(self::CACHE_KEY);
    }

    public static function forget(string $key): void
    {
        static::where('key', $key)->delete();
        Cache::forget(self::CACHE_KEY);
    }

    /** @return array<string, string|null> */
    public static function allValues(): array
    {
        try {
            return Cache::rememberForever(self::CACHE_KEY, function () {
                if (! Schema::hasTable('app_settings')) {
                    return [];
                }

                return static::pluck('value', 'key')->all();
            });
        } catch (Throwable) {
            // Settings must never take the admin panel down (e.g. before migrating).
            return [];
        }
    }
}
