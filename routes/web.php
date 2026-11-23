<?php

use App\Http\Controllers\Auth\SessionController;
use App\Http\Controllers\DashboardController;
use Illuminate\Support\Facades\Route;

Route::redirect('/', '/dashboard');

// Guest
Route::middleware('guest')->group(function () {
    Route::get('login', [SessionController::class, 'create'])->name('login');
    Route::post('login', [SessionController::class, 'store']);
});
Route::post('logout', [SessionController::class, 'destroy'])
    ->middleware('auth')->name('logout');

// Shared: admin + cashier
Route::middleware(['auth', 'role:admin,cashier'])->group(function () {
    Route::get('dashboard', [DashboardController::class, 'index'])->name('dashboard');

    Route::view('pos', 'placeholder', ['title' => 'POS'])->name('pos.index');
    Route::view('held-sales', 'placeholder', ['title' => 'Held Sales'])->name('held-sales.index');
    Route::view('sales', 'placeholder', ['title' => 'Sales'])->name('sales.index');
    Route::view('customers', 'placeholder', ['title' => 'Customers'])->name('customers.index');
    Route::view('shifts', 'placeholder', ['title' => 'Shifts'])->name('shifts.index');
    Route::view('profile', 'placeholder', ['title' => 'Profile'])->name('profile.edit');

    // Cashier can view products/stock but not manage them (index only here;
    // create/edit/delete are registered under the admin group later).
    Route::view('products', 'placeholder', ['title' => 'Products'])->name('products.index');
});

// Admin only
Route::middleware(['auth', 'role:admin'])->group(function () {
    Route::view('categories', 'placeholder', ['title' => 'Categories'])->name('categories.index');
    Route::view('stock-adjustments', 'placeholder', ['title' => 'Stock Adjustments'])->name('stock-adjustments.index');
    Route::view('purchases', 'placeholder', ['title' => 'Purchases'])->name('purchases.index');
    Route::view('suppliers', 'placeholder', ['title' => 'Suppliers'])->name('suppliers.index');
    Route::view('expenses', 'placeholder', ['title' => 'Expenses'])->name('expenses.index');
    Route::view('reports', 'placeholder', ['title' => 'Reports'])->name('reports.index');
    Route::resource('users', \App\Http\Controllers\UserController::class)
        ->except(['show']);
    Route::view('settings', 'placeholder', ['title' => 'Settings'])->name('settings.edit');
});
