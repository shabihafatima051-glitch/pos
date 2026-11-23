<?php

namespace Tests\Feature;

use App\Models\Sale;
use App\Models\Shift;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\Concerns\CreatesPosData;
use Tests\TestCase;

class ShiftTest extends TestCase
{
    use CreatesPosData, RefreshDatabase;

    public function test_only_one_open_shift_per_cashier(): void
    {
        $this->seedPos();

        $this->actingAs($this->cashier)->post('/shifts', ['opening_cash' => 500])
            ->assertRedirect();
        $this->actingAs($this->cashier)->post('/shifts', ['opening_cash' => 300])
            ->assertSessionHas('error');

        $this->assertSame(1, Shift::where('user_id', $this->cashier->id)->open()->count());
    }

    public function test_expected_cash_and_close_difference(): void
    {
        $this->seedPos();
        $this->actingAs($this->cashier)->post('/shifts', ['opening_cash' => 1000]);
        $shift = Shift::first();

        // Cash sale of 150 during the shift.
        $this->actingAs($this->cashier)->postJson('/sales', [
            'customer_id' => $this->walkIn->id,
            'items' => [['product_id' => $this->product->id, 'quantity' => 2]],
            'payment_method' => 'cash', 'amount_tendered' => 200,
        ])->assertOk();

        $this->assertSame($shift->id, Sale::latest()->first()->shift_id);
        $this->assertSame(1150.0, $shift->fresh()->expectedCash());

        // Counted 1140 → -10 short.
        $this->actingAs($this->cashier)
            ->post("/shifts/{$shift->id}/close", ['counted_cash' => 1140])
            ->assertRedirect();

        $shift->refresh();
        $this->assertSame(Shift::STATUS_CLOSED, $shift->status);
        $this->assertSame(1150.0, (float) $shift->expected_cash);
        $this->assertSame(-10.0, (float) $shift->difference);
    }

    public function test_cashier_cannot_view_other_users_shift(): void
    {
        $this->seedPos();
        $this->actingAs($this->admin)->post('/shifts', ['opening_cash' => 100]);
        $shift = Shift::first();

        $this->actingAs($this->cashier)->get("/shifts/{$shift->id}")->assertForbidden();
    }
}
