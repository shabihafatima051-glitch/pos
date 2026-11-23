<?php

namespace Tests\Feature;

use App\Models\Sale;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\Concerns\CreatesPosData;
use Tests\TestCase;

class ReturnTest extends TestCase
{
    use CreatesPosData, RefreshDatabase;

    private function makeSale(): Sale
    {
        $this->actingAs($this->cashier)->postJson('/sales', [
            'customer_id' => $this->walkIn->id,
            'items' => [['product_id' => $this->product->id, 'quantity' => 3]],
            'payment_method' => 'cash',
            'amount_tendered' => 300,
        ])->assertOk();

        return Sale::latest()->first();
    }

    public function test_return_restores_stock_and_marks_sale(): void
    {
        $this->seedPos();
        $sale = $this->makeSale();
        $stockAfterSale = $this->product->fresh()->stock_quantity;

        $this->actingAs($this->admin)
            ->post("/sales/{$sale->id}/return", ['return_reason' => 'defective item'])
            ->assertRedirect();

        $sale->refresh();
        $this->assertTrue($sale->isReturned());
        $this->assertSame('defective item', $sale->return_reason);
        $this->assertSame($this->admin->id, $sale->returned_by);
        $this->assertSame($stockAfterSale + 3, $this->product->fresh()->stock_quantity);
    }

    public function test_double_return_rejected(): void
    {
        $this->seedPos();
        $sale = $this->makeSale();
        $sale->update(['status' => Sale::STATUS_RETURNED]);

        $this->actingAs($this->admin)
            ->post("/sales/{$sale->id}/return", ['return_reason' => 'again'])
            ->assertSessionHas('error');
    }

    public function test_return_requires_reason(): void
    {
        $this->seedPos();
        $sale = $this->makeSale();

        $this->actingAs($this->admin)
            ->post("/sales/{$sale->id}/return", ['return_reason' => 'x'])
            ->assertSessionHasErrors('return_reason');
    }
}
