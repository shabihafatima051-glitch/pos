<?php

namespace Tests\Feature;

use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\Concerns\CreatesPosData;
use Tests\TestCase;

class ExpenseTest extends TestCase
{
    use CreatesPosData, RefreshDatabase;

    public function test_expense_validation_rules(): void
    {
        $this->seedPos();

        $this->actingAs($this->admin)->post('/expenses', [
            'title' => 'ab',
            'category' => 'bogus',
            'amount' => -5,
            'expense_date' => '2099-01-01',
        ])->assertSessionHasErrors(['title', 'category', 'amount', 'expense_date']);

        $this->assertDatabaseCount('expenses', 0);
    }

    public function test_valid_expense_created(): void
    {
        $this->seedPos();

        $this->actingAs($this->admin)->post('/expenses', [
            'title' => 'Monthly rent',
            'category' => 'rent',
            'amount' => 5000,
            'expense_date' => today()->toDateString(),
        ])->assertSessionDoesntHaveErrors();

        $this->assertDatabaseHas('expenses', ['title' => 'Monthly rent', 'amount' => 5000]);
    }
}
