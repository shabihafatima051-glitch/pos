<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Attributes\Scope;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

#[Fillable([
    'invoice_no', 'customer_id', 'user_id', 'shift_id', 'subtotal',
    'discount_type', 'discount_value', 'discount_amount', 'tax_amount',
    'grand_total', 'payment_method', 'amount_tendered', 'change_due',
    'status', 'return_reason', 'returned_at', 'returned_by', 'note',
])]
class Sale extends Model
{
    public const STATUS_COMPLETED = 'completed';
    public const STATUS_RETURNED = 'returned';

    public const PAYMENT_CASH = 'cash';
    public const PAYMENT_CARD = 'card';
    public const PAYMENT_MOBILE = 'mobile';

    public const PAYMENT_METHODS = [self::PAYMENT_CASH, self::PAYMENT_CARD, self::PAYMENT_MOBILE];

    public const DISCOUNT_FLAT = 'flat';
    public const DISCOUNT_PERCENT = 'percent';

    protected function casts(): array
    {
        return [
            'subtotal' => 'decimal:2',
            'discount_value' => 'decimal:2',
            'discount_amount' => 'decimal:2',
            'tax_amount' => 'decimal:2',
            'grand_total' => 'decimal:2',
            'amount_tendered' => 'decimal:2',
            'change_due' => 'decimal:2',
            'returned_at' => 'datetime',
        ];
    }

    public function customer(): BelongsTo
    {
        return $this->belongsTo(Customer::class);
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function shift(): BelongsTo
    {
        return $this->belongsTo(Shift::class);
    }

    public function items(): HasMany
    {
        return $this->hasMany(SaleItem::class);
    }

    public function returnedBy(): BelongsTo
    {
        return $this->belongsTo(User::class, 'returned_by');
    }

    public function isReturned(): bool
    {
        return $this->status === self::STATUS_RETURNED;
    }

    #[Scope]
    protected function completed(Builder $query): Builder
    {
        return $query->where('status', self::STATUS_COMPLETED);
    }

    /**
     * Next sequential invoice number: INV-YYYY-NNNNNN.
     */
    public static function nextInvoiceNo(): string
    {
        $prefix = 'INV-'.now()->format('Y').'-';

        $last = static::where('invoice_no', 'like', $prefix.'%')
            ->orderByDesc('invoice_no')
            ->lockForUpdate()
            ->value('invoice_no');

        $next = $last ? ((int) substr($last, -6)) + 1 : 1;

        return $prefix.str_pad((string) $next, 6, '0', STR_PAD_LEFT);
    }
}
