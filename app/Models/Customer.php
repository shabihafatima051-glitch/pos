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

    /**
     * The seeded walk-in customer's unique phone — never editable/deletable.
     */
    public const WALK_IN_PHONE = '0000000000';

    public function isWalkIn(): bool
    {
        return $this->phone === self::WALK_IN_PHONE;
    }

    public static function walkIn(): ?self
    {
        return static::where('phone', self::WALK_IN_PHONE)->first();
    }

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
