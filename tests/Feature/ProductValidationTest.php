<?php

namespace Tests\Feature;

use App\Models\Sale;
use App\Models\SaleItem;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\Concerns\CreatesPosData;
use Tests\TestCase;

class ProductValidationTest extends TestCase
{
    use CreatesPosData, RefreshDatabase;

    private function validProduct(array $overrides = []): array
    {
        return array_merge([
            'name' => 'New Product',
            'sku' => 'NEW-001',
            'category_id' => $this->category->id,
            'purchase_price' => 10,
            'sale_price' => 15,
            'stock_quantity' => 5,
            'reorder_level' => 3,
            'unit' => 'piece',
            'is_active' => 1,
        ], $overrides);
    }

    public function test_duplicate_sku_rejected(): void
    {
        $this->seedPos();

        $this->actingAs($this->admin)
            ->post('/products', $this->validProduct(['sku' => 'COL-001']))
            ->assertSessionHasErrors('sku');
    }

    public function test_sale_price_below_purchase_price_rejected(): void
    {
        $this->seedPos();

        $this->actingAs($this->admin)
            ->post('/products', $this->validProduct(['sale_price' => 5, 'purchase_price' => 10]))
            ->assertSessionHasErrors('sale_price');
    }

    public function test_invalid_unit_and_sku_format_rejected(): void
    {
        $this->seedPos();

        $this->actingAs($this->admin)
            ->post('/products', $this->validProduct(['unit' => 'bag', 'sku' => 'bad sku!']))
            ->assertSessionHasErrors(['unit', 'sku']);
    }

    public function test_stock_quantity_cannot_be_forged_on_update(): void
    {
        $this->seedPos();
        $before = $this->product->stock_quantity;

        $this->actingAs($this->admin)
            ->put("/products/{$this->product->id}", [
                'name' => 'Cola', 'sku' => 'COL-001', 'category_id' => $this->category->id,
                'purchase_price' => 50, 'sale_price' => 75, 'reorder_level' => 5,
                'unit' => 'piece', 'stock_quantity' => 9999,
            ])->assertSessionHasErrors('stock_quantity');

        $this->assertSame($before, $this->product->fresh()->stock_quantity);
    }

    public function test_product_in_a_sale_cannot_be_deleted(): void
    {
        $this->seedPos();
        SaleItem::create([
            'sale_id' => Sale::create([
                'invoice_no' => Sale::nextInvoiceNo(),
                'customer_id' => $this->walkIn->id, 'user_id' => $this->admin->id,
                'subtotal' => 75, 'grand_total' => 75, 'payment_method' => 'cash',
            ])->id,
            'product_id' => $this->product->id, 'quantity' => 1,
            'unit_price' => 75, 'subtotal' => 75,
        ]);

        $this->actingAs($this->admin)
            ->delete("/products/{$this->product->id}")
            ->assertSessionHas('error');

        $this->assertNotNull($this->product->fresh());
    }
}
