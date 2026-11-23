<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\SoftDeletes;

#[Fillable(['name', 'company', 'phone', 'email', 'address', 'is_active'])]
class Supplier extends Model
{
    use SoftDeletes;

    protected function casts(): array
    {
        return ['is_active' => 'boolean'];
    }

    public function purchases(): HasMany
    {
        return $this->hasMany(Purchase::class);
    }

    public function balance(): float
    {
        $totals = $this->purchases()
            ->where('status', '!=', Purchase::STATUS_CANCELLED)
            ->selectRaw('COALESCE(SUM(total), 0) as purchased, COALESCE(SUM(paid_amount), 0) as paid')
            ->first();

        return (float) $totals->purchased - (float) $totals->paid;
    }
}
