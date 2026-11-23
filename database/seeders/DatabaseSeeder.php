<?php

namespace Database\Seeders;

use App\Models\Customer;
use App\Models\Setting;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the baseline records the app cannot run without:
     * admin + cashier accounts, walk-in customer, singleton settings row.
     */
    public function run(): void
    {
        User::firstOrCreate(
            ['email' => 'admin@pos.test'],
            [
                'name' => 'Shop Admin',
                'password' => Hash::make('password'),
                'role' => User::ROLE_ADMIN,
                'is_active' => true,
            ],
        );

        User::firstOrCreate(
            ['email' => 'cashier@pos.test'],
            [
                'name' => 'Cashier',
                'password' => Hash::make('password'),
                'role' => User::ROLE_CASHIER,
                'is_active' => true,
            ],
        );

        Customer::firstOrCreate(
            ['phone' => '0000000000'],
            [
                'name' => 'Walk-in Customer',
                'email' => null,
                'address' => null,
            ],
        );

        Setting::firstOrCreate(
            ['id' => 1],
            [
                'store_name' => 'My Store',
                'currency_symbol' => 'Rs',
                'tax_rate' => 0,
                'receipt_footer' => 'Thank you, visit again!',
            ],
        );
    }
}
