<?php

use App\Http\Controllers\Auth\SessionController;
use App\Http\Controllers\CategoryController;
use App\Http\Controllers\CustomerController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\ProductController;
use App\Http\Controllers\PurchaseController;
use App\Http\Controllers\SaleController;
use App\Http\Controllers\StockAdjustmentController;
use App\Http\Controllers\SupplierController;
use App\Http\Controllers\UserController;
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

    Route::get('pos', [SaleController::class, 'create'])->name('pos.index');
    Route::get('pos/products', [SaleController::class, 'products'])->name('pos.products');
    Route::post('sales', [SaleController::class, 'store'])->name('sales.store');
    Route::get('sales/{sale}', [SaleController::class, 'show'])->name('sales.show');
    Route::view('held-sales', 'placeholder', ['title' => 'Held Sales'])->name('held-sales.index');
    Route::view('sales', 'placeholder', ['title' => 'Sales'])->name('sales.index');
    Route::resource('customers', CustomerController::class);
    Route::view('shifts', 'placeholder', ['title' => 'Shifts'])->name('shifts.index');
    Route::view('profile', 'placeholder', ['title' => 'Profile'])->name('profile.edit');

    // Cashier can view products/stock (read-only); create/edit/delete
    // and stock adjustments live in the admin group below.
    Route::get('products', [ProductController::class, 'index'])->name('products.index');
    Route::get('products/{product}', [ProductController::class, 'show'])
        ->whereNumber('product')->name('products.show');
});

// Admin only
Route::middleware(['auth', 'role:admin'])->group(function () {
    Route::resource('categories', CategoryController::class)
        ->except(['show']);
    Route::resource('products', ProductController::class)
        ->except(['index', 'show']);
    Route::resource('stock-adjustments', StockAdjustmentController::class)
        ->only(['index', 'create', 'store']);
    Route::resource('purchases', PurchaseController::class)
        ->except(['edit', 'update', 'destroy']);
    Route::post('purchases/{purchase}/cancel', [PurchaseController::class, 'cancel'])
        ->name('purchases.cancel');
    Route::resource('suppliers', SupplierController::class);
    Route::view('expenses', 'placeholder', ['title' => 'Expenses'])->name('expenses.index');
    Route::view('reports', 'placeholder', ['title' => 'Reports'])->name('reports.index');
    Route::resource('users', UserController::class)
        ->except(['show']);
    Route::view('settings', 'placeholder', ['title' => 'Settings'])->name('settings.edit');
});
