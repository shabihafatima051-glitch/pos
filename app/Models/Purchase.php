<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

#[Fillable([
    'supplier_id', 'reference_no', 'purchase_date', 'total', 'paid_amount',
    'note', 'status', 'user_id',
])]
class Purchase extends Model
{
    public const STATUS_PAID = 'paid';
    public const STATUS_PARTIAL = 'partial';
    public const STATUS_DUE = 'due';
    public const STATUS_CANCELLED = 'cancelled';

    protected function casts(): array
    {
        return [
            'purchase_date' => 'date',
            'total' => 'decimal:2',
            'paid_amount' => 'decimal:2',
        ];
    }

    public function supplier(): BelongsTo
    {
        return $this->belongsTo(Supplier::class);
    }

    public function items(): HasMany
    {
        return $this->hasMany(PurchaseItem::class);
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function dueAmount(): float
    {
        return (float) $this->total - (float) $this->paid_amount;
    }

    public static function statusFor(float $total, float $paid): string
    {
        if ($paid <= 0) {
            return self::STATUS_DUE;
        }

        return $paid < $total ? self::STATUS_PARTIAL : self::STATUS_PAID;
    }
}
