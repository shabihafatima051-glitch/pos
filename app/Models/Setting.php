<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Cache;

#[Fillable([
    'store_name', 'store_address', 'store_phone', 'store_logo',
    'currency_symbol', 'tax_rate', 'receipt_footer',
])]
class Setting extends Model
{
    private const CACHE_KEY = 'app_settings';

    protected function casts(): array
    {
        return ['tax_rate' => 'decimal:2'];
    }

    /**
     * The app has exactly one settings row (singleton).
     */
    public static function current(): self
    {
        try {
            return Cache::rememberForever(self::CACHE_KEY, fn () => static::firstOrFail());
        } catch (\Throwable) {
            // Stale/corrupt serialized entry — drop it and refetch.
            Cache::forget(self::CACHE_KEY);

            return static::firstOrFail();
        }
    }

    public static function flushCache(): void
    {
        Cache::forget(self::CACHE_KEY);
    }
}
