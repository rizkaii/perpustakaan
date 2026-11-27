<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Cache;

class FineSetting extends Model
{
    protected $fillable = ['key', 'value', 'label', 'description'];

    /**
     * Get a setting value by key with an optional default.
     */
    public static function get(string $key, mixed $default = null): mixed
    {
        $setting = Cache::remember("fine_setting_{$key}", 3600, function () use ($key) {
            return static::where('key', $key)->first();
        });

        return $setting ? $setting->value : $default;
    }

    /**
     * Set a setting value and clear cache.
     */
    public static function set(string $key, mixed $value): void
    {
        static::updateOrCreate(['key' => $key], ['value' => $value]);
        Cache::forget("fine_setting_{$key}");
    }

    /**
     * Get denda per hari in Rupiah.
     */
    public static function dendaPerHari(): int
    {
        return (int) static::get('denda_per_hari', 1000);
    }

    /**
     * Get max borrowing days.
     */
    public static function maxHariPinjam(): int
    {
        return (int) static::get('max_hari_pinjam', 7);
    }

    /**
     * Get max books allowed at once.
     */
    public static function maxBukuDipinjam(): int
    {
        return (int) static::get('max_buku_dipinjam', 3);
    }

    /**
     * Get grace period days.
     */
    public static function gracePeriod(): int
    {
        return (int) static::get('grace_period', 0);
    }

    /**
     * Get max fine cap (0 = no cap).
     */
    public static function dendaMaksimal(): int
    {
        return (int) static::get('denda_maksimal', 0);
    }
}
