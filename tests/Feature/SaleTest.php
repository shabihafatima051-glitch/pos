<?php

namespace Tests\Feature;

use App\Models\Sale;
use App\Models\Setting;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\Concerns\CreatesPosData;
use Tests\TestCase;

class SaleTest extends TestCase
{
    use CreatesPosData, RefreshDatabase;

    private function checkout(array $overrides = [])
    {
        return $this->actingAs($this->cashier)->postJson('/sales', array_merge([
            'customer_id' => $this->walkIn->id,
            'items' => [['product_id' => $this->product->id, 'quantity' => 2]],
            'payment_method' => 'cash',
            'amount_tendered' => 200,
        ], $overrides));
    }

    public function test_successful_sale_decrements_stock_and_returns_receipt(): void
    {
        $this->seedPos();
        $before = $this->product->stock_quantity;

        $response = $this->checkout();
        $response->assertOk();
        $data = $response->json();
        $this->assertArrayHasKey('redirect', $data);

        $sale = Sale::latest()->first();
        $this->assertSame(150.0, (float) $sale->grand_total);
        $this->assertSame(50.0, (float) $sale->change_due);
        $this->assertSame($before - 2, $this->product->fresh()->stock_quantity);
        $this->assertStringStartsWith('INV-'.now()->format('Y').'-', $sale->invoice_no);
    }

    public function test_client_price_is_ignored_db_price_used(): void
    {
        $this->seedPos();

        $this->checkout(['items' => [
            ['product_id' => $this->product->id, 'quantity' => 1, 'unit_price' => 0.01],
        ]]);

        $this->assertSame(75.0, (float) Sale::latest()->first()->items->first()->unit_price);
    }

    public function test_oversell_rejected_naming_product(): void
    {
        $this->seedPos();

        $response = $this->checkout(['items' => [
            ['product_id' => $this->product->id, 'quantity' => 999],
        ], 'amount_tendered' => 999999]);

        $response->assertUnprocessable();
        $this->assertStringContainsString('Cola', json_encode($response->json('errors')));
        $this->assertDatabaseCount('sales', 0);
    }

    public function test_discount_and_tax_math(): void
    {
        $this->seedPos();
        Setting::first()->update(['tax_rate' => 10]);
        Setting::flushCache();

        $this->checkout([
            'items' => [['product_id' => $this->product->id, 'quantity' => 2]],
            'discount_type' => 'percent', 'discount_value' => 10,
            'payment_method' => 'card', 'amount_tendered' => null,
        ])->assertOk();

        $sale = Sale::latest()->first();
        // 150 − 15% = 135, tax 10% = 13.50 → 148.50
        $this->assertSame(15.0, (float) $sale->discount_amount);
        $this->assertSame(13.5, (float) $sale->tax_amount);
        $this->assertSame(148.5, (float) $sale->grand_total);
    }

    public function test_tendered_below_total_rejected(): void
    {
        $this->seedPos();

        $this->checkout(['amount_tendered' => 100])
            ->assertUnprocessable()
            ->assertJsonValidationErrors('amount_tendered');
    }

    public function test_invoices_are_sequential(): void
    {
        $this->seedPos();

        $this->checkout();
        $this->checkout();

        $numbers = Sale::latest('id')->limit(2)->pluck('invoice_no');
        $this->assertSame('INV-'.now()->format('Y').'-000002', $numbers[0]);
        $this->assertSame('INV-'.now()->format('Y').'-000001', $numbers[1]);
    }

    public function test_duplicate_product_lines_rejected(): void
    {
        $this->seedPos();

        $this->checkout(['items' => [
            ['product_id' => $this->product->id, 'quantity' => 1],
            ['product_id' => $this->product->id, 'quantity' => 1],
        ]])->assertUnprocessable();
    }

    public function test_atomic_decrement_never_goes_negative(): void
    {
        $this->seedPos();
        $product = $this->product->fresh();

        $this->assertTrue($product->adjustStock(-20));
        $this->assertFalse($product->fresh()->adjustStock(-1));
        $this->assertSame(0, $product->fresh()->stock_quantity);
    }
}
