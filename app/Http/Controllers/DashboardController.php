<?php

namespace App\Http\Controllers;

use App\Models\Expense;
use App\Models\Product;
use App\Models\Sale;
use Illuminate\Http\Request;

class DashboardController extends Controller
{
    public function index(Request $request)
    {
        $user = $request->user();
        $today = today();

        if ($user->isCashier()) {
            $ownSales = Sale::completed()->where('user_id', $user->id)->whereDate('created_at', $today);

            return view('dashboard', [
                'todaySales' => (float) $ownSales->sum('grand_total'),
                'todayInvoices' => (clone $ownSales)->count(),
                'shift' => $user->openShift(),
                'recentSales' => Sale::completed()->where('user_id', $user->id)
                    ->with('customer')->latest()->limit(5)->get(),
            ]);
        }

        return view('dashboard', [
            'todaySales' => (float) Sale::completed()->whereDate('created_at', $today)->sum('grand_total'),
            'todayInvoices' => Sale::completed()->whereDate('created_at', $today)->count(),
            'monthSales' => (float) Sale::completed()->whereMonth('created_at', $today->month)
                ->whereYear('created_at', $today->year)->sum('grand_total'),
            'todayExpenses' => (float) Expense::whereDate('expense_date', $today)->sum('amount'),
            'lowStockCount' => Product::lowStock()->count(),
            'outOfStockCount' => Product::outOfStock()->count(),
            'recentSales' => Sale::completed()->with('customer', 'user')->latest()->limit(5)->get(),
        ]);
    }
}
