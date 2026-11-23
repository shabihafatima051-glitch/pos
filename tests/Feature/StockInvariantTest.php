<?php

namespace Tests\Feature;

use App\Models\Purchase;
use App\Models\Sale;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\Concerns\CreatesPosData;
use Tests\TestCase;

/**
 * The stock invariant: current stock always equals
 * opening + purchases + adjustments − sales + returns (§25).
 */
class StockInvariantTest extends TestCase
{
    use CreatesPosData, RefreshDatabase;

    public function test_stock_matches_ledger_after_mixed_operations(): void
    {
        $this->seedPos();
        $supplier = $this->makeSupplier();
        $p = $this->product;
        $opening = $p->stock_quantity;

        // +10 purchase
        $this->actingAs($this->admin)->post('/purchases', [
            'supplier_id' => $supplier->id, 'purchase_date' => today()->toDateString(),
            'paid_amount' => 400,
            'items' => [['product_id' => $p->id, 'quantity' => 10, 'unit_cost' => 40]],
        ]);

        // +5 adjustment
        $this->actingAs($this->admin)->post('/stock-adjustments', [
            'product_id' => $p->id, 'type' => 'add', 'quantity' => 5, 'reason' => 'found',
        ]);

        // −3 sale
        $this->actingAs($this->cashier)->postJson('/sales', [
            'customer_id' => $this->walkIn->id,
            'items' => [['product_id' => $p->id, 'quantity' => 3]],
            'payment_method' => 'cash', 'amount_tendered' => 300,
        ]);

        // +3 return
        $sale = Sale::latest()->first();
        $this->actingAs($this->admin)
            ->post("/sales/{$sale->id}/return", ['return_reason' => 'defective']);

        // −2 adjustment
        $this->actingAs($this->admin)->post('/stock-adjustments', [
            'product_id' => $p->id, 'type' => 'subtract', 'quantity' => 2, 'reason' => 'broken',
        ]);

        // Ledger check: opening(20) +10 +5 −3 +3 −2 = 33
        $expected = $opening + 10 + 5 - 3 + 3 - 2;
        $this->assertSame($expected, $p->fresh()->stock_quantity);
    }
}
