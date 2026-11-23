<?php

use App\Models\Setting;

if (! function_exists('money')) {
    /**
     * Format an amount with the store currency: "Rs 1,250.00".
     */
    function money(float|int|string|null $amount): string
    {
        return Setting::current()->currency_symbol.' '.number_format((float) $amount, 2);
    }
}

if (! function_exists('dfmt')) {
    /**
     * Consistent app date format: "23 Nov 2026".
     */
    function dfmt(\DateTimeInterface|string|null $date): string
    {
        if ($date === null) {
            return '—';
        }

        return \Illuminate\Support\Carbon::parse($date)->format('d M Y');
    }
}
