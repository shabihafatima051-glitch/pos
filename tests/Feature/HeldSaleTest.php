<?php

namespace Tests\Feature;

use App\Models\HeldSale;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\Concerns\CreatesPosData;
use Tests\TestCase;

class HeldSaleTest extends TestCase
{
    use CreatesPosData, RefreshDatabase;

    private function holdPayload(): array
    {
        return [
            'reference' => 'customer at ATM',
            'payload' => [
                'customer_id' => $this->walkIn->id,
                'items' => [['product_id' => $this->product->id, 'quantity' => 3]],
                'discount_type' => null,
                'discount_value' => null,
            ],
        ];
    }

    public function test_hold_saves_snapshot_and_moves_no_stock(): void
    {
        $this->seedPos();
        $before = $this->product->stock_quantity;

        $this->actingAs($this->cashier)->postJson('/held-sales', $this->holdPayload())
            ->assertCreated();

        $this->assertDatabaseCount('held_sales', 1);
        $this->assertSame($before, $this->product->fresh()->stock_quantity);
    }

    public function test_resume_restores_cart_and_deletes_hold(): void
    {
        $this->seedPos();
        $this->actingAs($this->cashier)->postJson('/held-sales', $this->holdPayload());
        $held = HeldSale::first();

        $this->actingAs($this->cashier)->get("/pos?held={$held->id}")
            ->assertOk()
            ->assertSee('Resumed held sale');

        $this->assertDatabaseCount('held_sales', 0);
    }

    public function test_cashier_sees_only_own_holds(): void
    {
        $this->seedPos();
        $this->actingAs($this->cashier)->postJson('/held-sales', $this->holdPayload());
        $this->actingAs($this->admin)->postJson('/held-sales', $this->holdPayload());

        $this->actingAs($this->cashier)->get('/held-sales')
            ->assertOk()
            ->assertDontSee('Shop Admin');
    }

    public function test_cashier_cannot_resume_others_hold(): void
    {
        $this->seedPos();
        $this->actingAs($this->admin)->postJson('/held-sales', $this->holdPayload());
        $held = HeldSale::first();

        // Cashier visiting pos?held=N does NOT consume the hold.
        $this->actingAs($this->cashier)->get("/pos?held={$held->id}")->assertOk();
        $this->assertDatabaseCount('held_sales', 1);

        $this->actingAs($this->cashier)->delete("/held-sales/{$held->id}")
            ->assertForbidden();
        $this->assertDatabaseCount('held_sales', 1);
    }
}
