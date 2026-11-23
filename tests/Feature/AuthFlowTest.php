<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class AuthFlowTest extends TestCase
{
    use RefreshDatabase;

    public function test_login_succeeds_and_redirects_by_role(): void
    {
        $this->seed();

        $this->post('/login', ['email' => 'admin@pos.test', 'password' => 'password'])
            ->assertRedirect('/dashboard');

        auth()->logout();
        $this->flushSession();

        $this->post('/login', ['email' => 'cashier@pos.test', 'password' => 'password'])
            ->assertRedirect('/pos');
    }

    public function test_wrong_password_shows_generic_error(): void
    {
        $this->seed();

        $this->from('/login')->post('/login', [
            'email' => 'admin@pos.test', 'password' => 'wrongpass1',
        ])->assertRedirect('/login')->assertSessionHasErrors('email');
    }

    public function test_deactivated_user_cannot_login(): void
    {
        $this->seed();
        $user = User::where('email', 'cashier@pos.test')->first();
        $user->update(['is_active' => false]);

        $this->post('/login', ['email' => 'cashier@pos.test', 'password' => 'password'])
            ->assertRedirect('/login');

        $this->assertGuest();
    }

    public function test_login_is_throttled_after_five_attempts(): void
    {
        $this->seed();

        for ($i = 0; $i < 5; $i++) {
            $this->post('/login', ['email' => 'admin@pos.test', 'password' => 'badpass1'])
                ->assertSessionHasErrors('email');
        }

        $response = $this->post('/login', ['email' => 'admin@pos.test', 'password' => 'badpass1']);
        $response->assertSessionHasErrors();
        $this->assertStringContainsString('Too many', session('errors')->first());
    }
}
