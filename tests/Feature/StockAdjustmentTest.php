<?php

namespace Tests\Feature;

use App\Models\StockAdjustment;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\Concerns\CreatesPosData;
use Tests\TestCase;

class StockAdjustmentTest extends TestCase
{
    use CreatesPosData, RefreshDatabase;

    public function test_subtraction_beyond_stock_rejected(): void
    {
        $this->seedPos();
        $before = $this->product->stock_quantity;

        $this->actingAs($this->admin)->post('/stock-adjustments', [
            'product_id' => $this->product->id,
            'type' => 'subtract',
            'quantity' => $before + 1,
            'reason' => 'damaged goods',
        ])->assertSessionHas('error');

        $this->assertSame($before, $this->product->fresh()->stock_quantity);
        $this->assertDatabaseCount('stock_adjustments', 0);
    }

    public function test_add_and_subtract_apply(): void
    {
        $this->seedPos();
        $before = $this->product->stock_quantity;

        $this->actingAs($this->admin)->post('/stock-adjustments', [
            'product_id' => $this->product->id, 'type' => 'add',
            'quantity' => 10, 'reason' => 'found stock',
        ])->assertSessionDoesntHaveErrors();

        $this->actingAs($this->admin)->post('/stock-adjustments', [
            'product_id' => $this->product->id, 'type' => 'subtract',
            'quantity' => 4, 'reason' => 'expired items',
        ]);

        $this->assertSame($before + 6, $this->product->fresh()->stock_quantity);
        $this->assertSame(2, StockAdjustment::count());
    }
}
