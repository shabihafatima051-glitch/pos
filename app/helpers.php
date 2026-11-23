<?php

use App\Models\Setting;
use Illuminate\Support\Carbon;

if (! function_exists('money')) {
    /**
     * Format an amount with the store currency: "Rs 1,250.00".
     */
    function money(float|int|string|null $amount): string
    {
        return Setting::current()->currency_symbol.' '.number_format((float) $amount, 2);
    }
}

if (! function_exists('safestr')) {
    /**
     * Echo-safe request/old() value: arrays would crash htmlspecialchars,
     * so collapse anything non-scalar to the default.
     */
    function safestr(mixed $value, string $default = ''): string
    {
        return is_scalar($value) || $value instanceof Stringable ? (string) $value : $default;
    }
}

if (! function_exists('reqstr')) {
    /** Scalar-only accessor for request input echoed back into views. */
    function reqstr(string $key, string $default = ''): string
    {
        return safestr(request($key), $default);
    }
}

if (! function_exists('dfmt')) {
    /**
     * Consistent app date format: "23 Nov 2026".
     */
    function dfmt(DateTimeInterface|string|null $date): string
    {
        if ($date === null) {
            return '—';
        }

        return Carbon::parse($date)->format('d M Y');
    }
}
