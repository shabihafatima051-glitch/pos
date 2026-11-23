<?php

namespace Database\Seeders;

use App\Models\Category;
use App\Models\Customer;
use App\Models\Expense;
use App\Models\Product;
use App\Models\Purchase;
use App\Models\Sale;
use App\Models\Setting;
use App\Models\Shift;
use App\Models\Supplier;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

/**
 * Full demo dataset for presentation/QA (§24):
 * 6 categories, 24 products (3 low / 1 out), 3 suppliers,
 * 5 customers + walk-in, purchases, ~20 sales over 7 days,
 * 2 expenses, 1 closed + 1 open shift.
 */
class DemoSeeder extends Seeder
{
    public function run(): void
    {
        $admin = User::where('email', 'admin@pos.test')->firstOrFail();
        $cashier = User::where('email', 'cashier@pos.test')->firstOrFail();
        $walkIn = Customer::walkIn();

        $categories = collect(['Beverages', 'Snacks', 'Dairy', 'Bakery', 'Household', 'Personal Care'])
            ->mapWithKeys(fn ($n) => [$n => Category::firstOrCreate(['name' => $n])]);

        $catalog = [
            ['Cola 330ml', 'COL-330', 'Beverages', 45, 65, 40], ['Pepsi 500ml', 'PEP-500', 'Beverages', 55, 75, 30],
            ['Mineral Water 1L', 'WTR-1L', 'Beverages', 20, 35, 50], ['Mango Juice 250ml', 'JUC-M250', 'Beverages', 30, 50, 2],
            ['Green Tea 25 bags', 'TEA-G25', 'Beverages', 120, 180, 15], ['Energy Drink', 'NRG-250', 'Beverages', 90, 140, 0],
            ['Potato Chips 40g', 'CHP-40', 'Snacks', 20, 35, 60], ['Salted Peanuts 100g', 'PNT-100', 'Snacks', 40, 70, 25],
            ['Chocolate Bar', 'CHO-STD', 'Snacks', 60, 95, 35], ['Instant Noodles', 'NDL-STD', 'Snacks', 25, 45, 3],
            ['Full Cream Milk 1L', 'MLK-1L', 'Dairy', 95, 130, 20], ['Yogurt Cup', 'YOG-CUP', 'Dairy', 35, 55, 18],
            ['Cheddar Cheese 200g', 'CHS-200', 'Dairy', 180, 260, 12], ['Butter 100g', 'BTR-100', 'Dairy', 110, 160, 14],
            ['White Bread', 'BRD-WHT', 'Bakery', 50, 80, 22], ['Croissant', 'CRS-PLN', 'Bakery', 45, 75, 16],
            ['Chocolate Muffin', 'MUF-CHO', 'Bakery', 55, 90, 10], ['Dish Soap 500ml', 'DSH-500', 'Household', 80, 120, 26],
            ['Laundry Detergent 1kg', 'LND-1KG', 'Household', 220, 320, 15], ['Paper Towels', 'PTW-2PK', 'Household', 90, 140, 20],
            ['Toothpaste 100g', 'TPA-100', 'Personal Care', 70, 110, 24], ['Shampoo 350ml', 'SHM-350', 'Personal Care', 150, 230, 11],
            ['Hand Soap', 'HSP-STD', 'Personal Care', 45, 70, 28], ['Face Wash 100ml', 'FWS-100', 'Personal Care', 130, 195, 4],
        ];

        $products = collect();
        foreach ($catalog as [$name, $sku, $cat, $cost, $price, $stock]) {
            $p = Product::firstOrCreate(['sku' => $sku], [
                'name' => $name, 'category_id' => $categories[$cat]->id,
                'purchase_price' => $cost, 'sale_price' => $price,
                'reorder_level' => 5, 'unit' => 'piece', 'is_active' => true,
            ]);
            // Set initial stock via the guarded path.
            if ($p->stock_quantity !== $stock) {
                $p->adjustStock($stock - $p->stock_quantity);
            }
            $products->push($p);
        }

        $suppliers = collect([
            ['Fresh Foods Ltd', '03011111111'], ['Daily Supplies Co', '03022222222'], ['Metro Distributors', '03033333333'],
        ])->map(fn ($s) => Supplier::firstOrCreate(['phone' => $s[1]], ['name' => $s[0], 'is_active' => true]));

        foreach (['Ali Raza|03044444444', 'Fatima Khan|03055555555', 'Usman Malik|03066666666',
            'Ayesha Siddiqui|03077777777', 'Bilal Ahmed|03088888888'] as $c) {
            [$name, $phone] = explode('|', $c);
            Customer::firstOrCreate(['phone' => $phone], ['name' => $name]);
        }
        $customers = Customer::whereNot('phone', Customer::WALK_IN_PHONE)->get();

        // 3 purchases over past week.
        foreach ([6, 4, 2] as $daysAgo) {
            DB::transaction(function () use ($suppliers, $products, $admin, $daysAgo) {
                $items = $products->random(3)->map(fn ($p) => [
                    'product_id' => $p->id, 'quantity' => rand(8, 20),
                    'unit_cost' => $p->purchase_price,
                ]);
                $items->transform(fn ($i) => $i + ['subtotal' => $i['quantity'] * $i['unit_cost']]);
                $total = $items->sum('subtotal');
                $paid = $daysAgo === 2 ? $total * 0.5 : $total;

                $purchase = Purchase::create([
                    'supplier_id' => $suppliers->random()->id,
                    'purchase_date' => now()->subDays($daysAgo)->toDateString(),
                    'total' => $total, 'paid_amount' => $paid,
                    'status' => Purchase::statusFor($total, $paid),
                    'user_id' => $admin->id,
                ]);
                $purchase->items()->createMany($items);
                foreach ($items as $i) {
                    Product::find($i['product_id'])->adjustStock($i['quantity']);
                }
            });
        }

        // Closed shift (yesterday) + open shift (today) for cashier.
        $closed = Shift::firstOrCreate(
            ['user_id' => $cashier->id, 'status' => Shift::STATUS_CLOSED],
            ['opening_cash' => 1000, 'opened_at' => now()->subDay()->setHour(9)]
        );
        $open = Shift::firstOrCreate(
            ['user_id' => $cashier->id, 'status' => Shift::STATUS_OPEN],
            ['opening_cash' => 1500, 'opened_at' => now()->setHour(9)]
        );

        // ~20 sales spread over 7 days, mostly in the open shift today.
        $methods = ['cash', 'cash', 'cash', 'card', 'mobile'];
        for ($i = 0; $i < 20; $i++) {
            $daysAgo = $i < 8 ? 0 : rand(1, 6);
            $method = $methods[array_rand($methods)];

            DB::transaction(function () use ($customers, $walkIn, $cashier, $closed, $open, $daysAgo, $method) {
                // Only sell products that actually have stock right now.
                $sellable = Product::where('stock_quantity', '>', 0)->inRandomOrder()->limit(rand(1, 3))->get();
                if ($sellable->isEmpty()) {
                    return;
                }
                $items = $sellable->map(function ($p) {
                    $qty = rand(1, 3);

                    return [
                        'product_id' => $p->id,
                        'quantity' => min($qty, $p->stock_quantity),
                        'unit_price' => $p->sale_price,
                    ];
                })->filter(fn ($i) => $i['quantity'] > 0);
                $items->transform(fn ($i) => $i + ['subtotal' => $i['quantity'] * $i['unit_price']]);
                $subtotal = $items->sum('subtotal');
                $grand = round($subtotal, 2);
                $tendered = $method === 'cash' ? ceil($grand / 50) * 50 : null;

                $sale = Sale::create([
                    'invoice_no' => Sale::nextInvoiceNo(),
                    'customer_id' => rand(0, 2) ? $walkIn->id : $customers->random()->id,
                    'user_id' => $cashier->id,
                    'shift_id' => $daysAgo === 0 ? $open->id : $closed->id,
                    'subtotal' => $subtotal, 'discount_value' => 0, 'discount_amount' => 0,
                    'tax_amount' => 0, 'grand_total' => $grand,
                    'payment_method' => $method, 'amount_tendered' => $tendered,
                    'change_due' => $tendered !== null ? round($tendered - $grand, 2) : null,
                    'created_at' => now()->subDays($daysAgo)->setTime(rand(9, 20), rand(0, 59)),
                ]);
                $sale->items()->createMany($items);
                foreach ($items as $i) {
                    Product::find($i['product_id'])->adjustStock(-$i['quantity']);
                }
            });
        }

        // Close yesterday's shift with reconciliation.
        $expected = $closed->expectedCash();
        $closed->update([
            'expected_cash' => $expected, 'counted_cash' => $expected - 25,
            'difference' => -25, 'closing_note' => 'Short — counted twice',
            'closed_at' => now()->subDay()->setHour(21), 'status' => Shift::STATUS_CLOSED,
        ]);

        Expense::firstOrCreate(['title' => 'Monthly rent'], [
            'category' => 'rent', 'amount' => 15000,
            'expense_date' => now()->subDays(5)->toDateString(), 'user_id' => $admin->id,
        ]);
        Expense::firstOrCreate(['title' => 'Electricity bill'], [
            'category' => 'utilities', 'amount' => 3200,
            'expense_date' => now()->subDays(3)->toDateString(), 'user_id' => $admin->id,
        ]);

        Setting::first()->update(['store_name' => 'My Store']);
        Setting::flushCache();
    }
}
