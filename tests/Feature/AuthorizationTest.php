<?php

namespace Tests\Feature;

use App\Models\Sale;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\Concerns\CreatesPosData;
use Tests\TestCase;

class AuthorizationTest extends TestCase
{
    use CreatesPosData, RefreshDatabase;

    public function test_cashier_forbidden_on_every_admin_route(): void
    {
        $this->seedPos();

        $adminOnly = [
            '/users', '/users/create',
            '/categories', '/categories/create',
            '/suppliers', '/suppliers/create',
            '/purchases', '/purchases/create',
            '/expenses', '/expenses/create',
            '/stock-adjustments', '/stock-adjustments/create',
            '/products/create',
            '/reports', '/reports/daily-sales', '/reports/profit', '/reports/stock',
            '/settings',
        ];

        foreach ($adminOnly as $uri) {
            $this->actingAs($this->cashier)->get($uri)
                ->assertForbidden("Cashier should not reach {$uri}");
        }
    }

    public function test_cashier_can_use_shared_routes(): void
    {
        $this->seedPos();

        foreach (['/pos', '/sales', '/customers', '/held-sales', '/shifts', '/profile', '/dashboard', '/products'] as $uri) {
            $this->actingAs($this->cashier)->get($uri)
                ->assertOk("Cashier should reach {$uri}");
        }
    }

    public function test_cashier_cannot_return_a_sale(): void
    {
        $this->seedPos();
        $sale = Sale::create([
            'invoice_no' => Sale::nextInvoiceNo(),
            'customer_id' => $this->walkIn->id,
            'user_id' => $this->cashier->id,
            'subtotal' => 75, 'grand_total' => 75,
            'payment_method' => 'cash', 'status' => 'completed',
        ]);

        $this->actingAs($this->cashier)
            ->post("/sales/{$sale->id}/return", ['return_reason' => 'test'])
            ->assertForbidden();
    }

    public function test_guest_redirected_to_login(): void
    {
        $this->get('/dashboard')->assertRedirect('/login');
        $this->get('/pos')->assertRedirect('/login');
    }
}
