<?php

namespace App\Http\Controllers;

use App\Models\Expense;
use App\Models\Product;
use App\Models\Sale;
use App\Models\SaleItem;
use App\Models\Shift;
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

        // 7-day sales series for the chart.
        $byDay = Sale::completed()
            ->where('created_at', '>=', $today->copy()->subDays(6)->startOfDay())
            ->selectRaw('date(created_at) as day, sum(grand_total) as total')
            ->groupBy('day')->pluck('total', 'day');

        $chart = collect(range(6, 0))->map(fn ($d) => [
            'label' => $today->copy()->subDays($d)->format('D'),
            'date' => $today->copy()->subDays($d)->toDateString(),
            'total' => (float) ($byDay[$today->copy()->subDays($d)->toDateString()] ?? 0),
        ]);

        return view('dashboard', [
            'todaySales' => (float) Sale::completed()->whereDate('created_at', $today)->sum('grand_total'),
            'todayInvoices' => Sale::completed()->whereDate('created_at', $today)->count(),
            'monthSales' => (float) Sale::completed()->whereMonth('created_at', $today->month)
                ->whereYear('created_at', $today->year)->sum('grand_total'),
            'todayExpenses' => (float) Expense::whereDate('expense_date', $today)->sum('amount'),
            'lowStockCount' => Product::lowStock()->count(),
            'outOfStockCount' => Product::outOfStock()->count(),
            'openShifts' => Shift::open()->with('user')->get(),
            'topProducts' => SaleItem::query()
                ->join('sales', 'sale_items.sale_id', '=', 'sales.id')
                ->join('products', 'sale_items.product_id', '=', 'products.id')
                ->where('sales.status', Sale::STATUS_COMPLETED)
                ->where('sales.created_at', '>=', $today->copy()->subDays(30))
                ->selectRaw('products.name, sum(sale_items.quantity) as qty, sum(sale_items.subtotal) as revenue')
                ->groupBy('products.id', 'products.name')
                ->orderByDesc('qty')->limit(5)->get(),
            'chart' => $chart,
            'recentSales' => Sale::completed()->with('customer', 'user')->latest()->limit(5)->get(),
        ]);
    }
}
