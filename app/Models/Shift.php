<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Attributes\Scope;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

#[Fillable([
    'user_id', 'opening_cash', 'expected_cash', 'counted_cash',
    'difference', 'closing_note', 'opened_at', 'closed_at', 'status',
])]
class Shift extends Model
{
    public const STATUS_OPEN = 'open';
    public const STATUS_CLOSED = 'closed';

    protected function casts(): array
    {
        return [
            'opening_cash' => 'decimal:2',
            'expected_cash' => 'decimal:2',
            'counted_cash' => 'decimal:2',
            'difference' => 'decimal:2',
            'opened_at' => 'datetime',
            'closed_at' => 'datetime',
        ];
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function sales(): HasMany
    {
        return $this->hasMany(Sale::class);
    }

    public function isOpen(): bool
    {
        return $this->status === self::STATUS_OPEN;
    }

    #[Scope]
    protected function open(Builder $query): Builder
    {
        return $query->where('status', self::STATUS_OPEN);
    }

    /**
     * Expected drawer cash: opening + cash sales - cash returns for this shift.
     */
    public function expectedCash(): float
    {
        $cashSales = (float) $this->sales()
            ->where('payment_method', Sale::PAYMENT_CASH)
            ->where('status', Sale::STATUS_COMPLETED)
            ->sum('grand_total');

        $cashReturns = (float) $this->sales()
            ->where('payment_method', Sale::PAYMENT_CASH)
            ->where('status', Sale::STATUS_RETURNED)
            ->sum('grand_total');

        return (float) $this->opening_cash + $cashSales - $cashReturns;
    }
}
