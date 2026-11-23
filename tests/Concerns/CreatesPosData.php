<?php

namespace Tests\Concerns;

use App\Models\Category;
use App\Models\Customer;
use App\Models\Product;
use App\Models\Supplier;
use App\Models\User;

trait CreatesPosData
{
    protected User $admin;

    protected User $cashier;

    protected Customer $walkIn;

    protected Category $category;

    protected Product $product;

    protected function seedPos(): void
    {
        $this->seed(); // DatabaseSeeder: users, walk-in, settings

        $this->admin = User::where('email', 'admin@pos.test')->firstOrFail();
        $this->cashier = User::where('email', 'cashier@pos.test')->firstOrFail();
        $this->walkIn = Customer::walkIn();

        $this->category = Category::create(['name' => 'Beverages']);
        $this->product = $this->makeProduct();
    }

    protected function makeProduct(array $overrides = []): Product
    {
        $product = Product::create(array_merge([
            'name' => 'Cola',
            'sku' => 'COL-001',
            'category_id' => $this->category->id,
            'purchase_price' => 50,
            'sale_price' => 75,
            'reorder_level' => 5,
            'unit' => 'piece',
            'is_active' => true,
        ], $overrides));

        $product->adjustStock($overrides['stock'] ?? 20);

        return $product;
    }

    protected function makeSupplier(array $overrides = []): Supplier
    {
        return Supplier::create(array_merge([
            'name' => 'Main Supplier',
            'phone' => '03001234567',
            'is_active' => true,
        ], $overrides));
    }

    protected function makeCustomer(array $overrides = []): Customer
    {
        return Customer::create(array_merge([
            'name' => 'Regular Customer',
            'phone' => '03007654321',
        ], $overrides));
    }
}
