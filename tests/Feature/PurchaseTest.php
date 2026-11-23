<?php

namespace Tests\Feature;

use App\Models\Purchase;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\Concerns\CreatesPosData;
use Tests\TestCase;

class PurchaseTest extends TestCase
{
    use CreatesPosData, RefreshDatabase;

    public function test_purchase_increments_stock_and_derives_status(): void
    {
        $this->seedPos();
        $supplier = $this->makeSupplier();
        $before = $this->product->stock_quantity;

        $this->actingAs($this->admin)->post('/purchases', [
            'supplier_id' => $supplier->id,
            'purchase_date' => today()->toDateString(),
            'paid_amount' => 100,
            'items' => [['product_id' => $this->product->id, 'quantity' => 10, 'unit_cost' => 40]],
        ])->assertRedirect();

        $purchase = Purchase::latest()->first();
        $this->assertSame(400.0, (float) $purchase->total);
        $this->assertSame('partial', $purchase->status);
        $this->assertSame($before + 10, $this->product->fresh()->stock_quantity);
        $this->assertSame(300.0, $supplier->fresh()->balance());
    }

    public function test_paid_more_than_total_rejected(): void
    {
        $this->seedPos();
        $supplier = $this->makeSupplier();

        $this->actingAs($this->admin)->post('/purchases', [
            'supplier_id' => $supplier->id,
            'purchase_date' => today()->toDateString(),
            'paid_amount' => 999,
            'items' => [['product_id' => $this->product->id, 'quantity' => 1, 'unit_cost' => 40]],
        ])->assertSessionHasErrors('paid_amount');

        $this->assertDatabaseCount('purchases', 0);
    }

    public function test_cancel_reverses_stock_and_balance(): void
    {
        $this->seedPos();
        $supplier = $this->makeSupplier();

        $this->actingAs($this->admin)->post('/purchases', [
            'supplier_id' => $supplier->id,
            'purchase_date' => today()->toDateString(),
            'paid_amount' => 0,
            'items' => [['product_id' => $this->product->id, 'quantity' => 10, 'unit_cost' => 40]],
        ]);

        $purchase = Purchase::latest()->first();
        $before = $this->product->fresh()->stock_quantity;

        $this->actingAs($this->admin)->post("/purchases/{$purchase->id}/cancel")->assertRedirect();

        $this->assertSame('cancelled', $purchase->fresh()->status);
        $this->assertSame($before - 10, $this->product->fresh()->stock_quantity);
        $this->assertSame(0.0, $supplier->fresh()->balance());
    }

    public function test_cancel_blocked_when_stock_already_sold(): void
    {
        $this->seedPos();
        $supplier = $this->makeSupplier();

        $this->actingAs($this->admin)->post('/purchases', [
            'supplier_id' => $supplier->id,
            'purchase_date' => today()->toDateString(),
            'paid_amount' => 0,
            'items' => [['product_id' => $this->product->id, 'quantity' => 10, 'unit_cost' => 40]],
        ]);

        $purchase = Purchase::latest()->first();
        $this->product->fresh()->adjustStock(-18); // stock now 12 < 10? no: 20+10-18=12 >10
        $this->product->fresh()->adjustStock(-5);  // stock now 7 < 10 → cancel must fail

        $this->actingAs($this->admin)->post("/purchases/{$purchase->id}/cancel")
            ->assertSessionHas('error');

        $this->assertNotSame('cancelled', $purchase->fresh()->status);
    }
}
