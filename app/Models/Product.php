<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Attributes\Scope;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Support\Facades\DB;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\SoftDeletes;

#[Fillable([
    'name', 'sku', 'barcode', 'category_id', 'purchase_price', 'sale_price',
    'reorder_level', 'unit', 'image', 'description', 'is_active',
])]
class Product extends Model
{
    use SoftDeletes;

    public const UNITS = ['piece', 'kg', 'liter', 'box', 'dozen'];

    protected function casts(): array
    {
        return [
            'purchase_price' => 'decimal:2',
            'sale_price' => 'decimal:2',
            'stock_quantity' => 'integer',
            'reorder_level' => 'integer',
            'is_active' => 'boolean',
        ];
    }

    public function category(): BelongsTo
    {
        return $this->belongsTo(Category::class);
    }

    public function saleItems(): HasMany
    {
        return $this->hasMany(SaleItem::class);
    }

    public function purchaseItems(): HasMany
    {
        return $this->hasMany(PurchaseItem::class);
    }

    public function stockAdjustments(): HasMany
    {
        return $this->hasMany(StockAdjustment::class);
    }

    // Stock state helpers -------------------------------------------------

    public function isOutOfStock(): bool
    {
        return $this->stock_quantity === 0;
    }

    public function isLowStock(): bool
    {
        return ! $this->isOutOfStock() && $this->stock_quantity <= $this->reorder_level;
    }

    #[Scope]
    protected function inStock(Builder $query): Builder
    {
        return $query->where('stock_quantity', '>', 0);
    }

    #[Scope]
    protected function lowStock(Builder $query): Builder
    {
        return $query->whereColumn('stock_quantity', '<=', 'reorder_level')
            ->where('stock_quantity', '>', 0);
    }

    #[Scope]
    protected function outOfStock(Builder $query): Builder
    {
        return $query->where('stock_quantity', 0);
    }

    #[Scope]
    protected function active(Builder $query): Builder
    {
        return $query->where('is_active', true);
    }

    /**
     * Atomically change stock; refuses to go below zero.
     * Returns false when the change would make stock negative.
     */
    public function adjustStock(int $delta): bool
    {
        if ($delta < 0) {
            $affected = static::where('id', $this->id)
                ->where('stock_quantity', '>=', abs($delta))
                ->update(['stock_quantity' => DB::raw("stock_quantity + {$delta}")]);

            if ($affected === 0) {
                return false;
            }
        } else {
            static::where('id', $this->id)
                ->update(['stock_quantity' => DB::raw("stock_quantity + {$delta}")]);
        }

        $this->refresh();

        return true;
    }
}
