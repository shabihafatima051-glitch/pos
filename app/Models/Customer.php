<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\SoftDeletes;

#[Fillable(['name', 'phone', 'email', 'address'])]
class Customer extends Model
{
    use SoftDeletes;

    public function sales(): HasMany
    {
        return $this->hasMany(Sale::class);
    }

    public function totalSpent(): float
    {
        return (float) $this->sales()
            ->where('status', Sale::STATUS_COMPLETED)
            ->sum('grand_total');
    }
}
