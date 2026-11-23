<?php

namespace App\Http\Controllers;

use App\Models\Expense;
use App\Models\Product;
use App\Models\Purchase;
use App\Models\Sale;
use App\Models\SaleItem;
use App\Models\Shift;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;

class ReportController extends Controller
{
    private const REPORTS = [
        'daily-sales' => ['Daily Sales', 'Invoices, gross, discount, tax and net per day'],
        'sales-by-product' => ['Sales by Product', 'Quantity sold and revenue per product'],
        'sales-by-cashier' => ['Sales by Cashier', 'Invoices and totals per user'],
        'profit' => ['Profit (simple)', 'Revenue minus cost per product per day'],
        'stock' => ['Stock Report', 'On-hand quantities and stock value'],
        'low-stock' => ['Low Stock', 'Products at or below reorder level'],
        'purchases' => ['Purchase Report', 'Per-supplier totals, paid vs due'],
        'expenses' => ['Expense Report', 'Per-category totals in range'],
        'shifts' => ['Shift Report', 'Opening, expected, counted and difference'],
        'net-summary' => ['Net Summary', 'Net sales minus expenses'],
    ];

    public function index()
    {
        return view('reports.index', ['reports' => self::REPORTS]);
    }

    public function show(Request $request, string $report)
    {
        abort_unless(isset(self::REPORTS[$report]), 404);
        [$start, $end, $rangeError] = $this->range($request);

        return view('reports.show', [
            'rangeError' => $rangeError,
            'report' => $report,
            'title' => self::REPORTS[$report][0],
            'subtitle' => self::REPORTS[$report][1],
            'start' => $start,
            'end' => $end,
            'data' => match ($report) {
                'daily-sales' => $this->dailySales($start, $end),
                'sales-by-product' => $this->salesByProduct($start, $end, safestr($request->sort)),
                'sales-by-cashier' => $this->salesByCashier($start, $end),
                'profit' => $this->profit($start, $end),
                'stock' => $this->stock(),
                'low-stock' => $this->lowStock(),
                'purchases' => $this->purchases($start, $end),
                'expenses' => $this->expenses($start, $end),
                'shifts' => $this->shifts($start, $end),
                'net-summary' => $this->netSummary($start, $end),
            },
        ]);
    }

    /**
     * Shared date-range filter: defaults to today; validates §17 rules.
     * Invalid input falls back to today and surfaces the error inline —
     * throwing a redirect here would loop, since the params live in the URL.
     *
     * @return array{Carbon, Carbon, ?string}
     */
    private function range(Request $request): array
    {
        $validator = Validator::make($request->query(), [
            'start_date' => ['sometimes', 'required', 'date', 'before_or_equal:end_date'],
            'end_date' => ['sometimes', 'required', 'date', 'before_or_equal:today'],
        ]);

        if ($validator->fails()) {
            return [today(), today()->endOfDay(), $validator->errors()->first()];
        }

        $start = $request->filled('start_date') ? Carbon::parse($request->start_date)->startOfDay() : today();
        $end = $request->filled('end_date') ? Carbon::parse($request->end_date)->endOfDay() : today()->endOfDay();

        return [$start, $end, null];
    }

    private function dailySales(Carbon $start, Carbon $end)
    {
        return Sale::completed()
            ->whereBetween('created_at', [$start, $end])
            ->selectRaw('date(created_at) as day')
            ->selectRaw('count(*) as invoices')
            ->selectRaw('sum(subtotal) as gross')
            ->selectRaw('sum(discount_amount) as discount')
            ->selectRaw('sum(tax_amount) as tax')
            ->selectRaw('sum(grand_total) as net')
            ->groupBy('day')->orderByDesc('day')->get();
    }

    private function salesByProduct(Carbon $start, Carbon $end, ?string $sort)
    {
        return SaleItem::query()
            ->join('sales', 'sale_items.sale_id', '=', 'sales.id')
            ->join('products', 'sale_items.product_id', '=', 'products.id')
            ->where('sales.status', Sale::STATUS_COMPLETED)
            ->whereBetween('sales.created_at', [$start, $end])
            ->selectRaw('products.name, products.unit')
            ->selectRaw('sum(sale_items.quantity) as qty')
            ->selectRaw('sum(sale_items.subtotal) as revenue')
            ->groupBy('products.id', 'products.name', 'products.unit')
            ->orderByDesc($sort === 'revenue' ? 'revenue' : 'qty')
            ->get();
    }

    private function salesByCashier(Carbon $start, Carbon $end)
    {
        return Sale::completed()
            ->join('users', 'sales.user_id', '=', 'users.id')
            ->whereBetween('sales.created_at', [$start, $end])
            ->selectRaw('users.name')
            ->selectRaw('count(*) as invoices')
            ->selectRaw('sum(sales.grand_total) as total')
            ->groupBy('users.id', 'users.name')
            ->orderByDesc('total')->get();
    }

    private function profit(Carbon $start, Carbon $end)
    {
        return SaleItem::query()
            ->join('sales', 'sale_items.sale_id', '=', 'sales.id')
            ->join('products', 'sale_items.product_id', '=', 'products.id')
            ->where('sales.status', Sale::STATUS_COMPLETED)
            ->whereBetween('sales.created_at', [$start, $end])
            ->selectRaw('date(sales.created_at) as day')
            ->selectRaw('products.name')
            ->selectRaw('sum(sale_items.quantity) as qty')
            ->selectRaw('sum(sale_items.subtotal) as revenue')
            ->selectRaw('sum(sale_items.quantity * products.purchase_price) as cost')
            ->selectRaw('sum(sale_items.subtotal) - sum(sale_items.quantity * products.purchase_price) as profit')
            ->groupBy('day', 'products.id', 'products.name')
            ->orderByDesc('day')->orderBy('products.name')->get();
    }

    private function stock()
    {
        return Product::query()
            ->where('is_active', true)
            ->selectRaw('*, stock_quantity * purchase_price as cost_value')
            ->selectRaw('stock_quantity * sale_price as sale_value')
            ->orderBy('name')->get();
    }

    private function lowStock()
    {
        return Product::lowStock()->where('is_active', true)->orderBy('stock_quantity')->get();
    }

    private function purchases(Carbon $start, Carbon $end)
    {
        return Purchase::query()
            ->join('suppliers', 'purchases.supplier_id', '=', 'suppliers.id')
            ->where('purchases.status', '!=', Purchase::STATUS_CANCELLED)
            ->whereBetween('purchases.purchase_date', [$start->toDateString(), $end->toDateString()])
            ->selectRaw('suppliers.name')
            ->selectRaw('count(*) as purchases')
            ->selectRaw('sum(purchases.total) as total')
            ->selectRaw('sum(purchases.paid_amount) as paid')
            ->selectRaw('sum(purchases.total - purchases.paid_amount) as due')
            ->groupBy('suppliers.id', 'suppliers.name')
            ->orderByDesc('total')->get();
    }

    private function expenses(Carbon $start, Carbon $end)
    {
        $byCategory = Expense::query()
            ->whereBetween('expense_date', [$start->toDateString(), $end->toDateString()])
            ->selectRaw('category')->selectRaw('count(*) as entries')->selectRaw('sum(amount) as total')
            ->groupBy('category')->orderByDesc('total')->get();

        return ['byCategory' => $byCategory, 'total' => $byCategory->sum('total')];
    }

    private function shifts(Carbon $start, Carbon $end)
    {
        return Shift::query()
            ->with('user')
            ->whereBetween('opened_at', [$start, $end])
            ->latest('opened_at')->get();
    }

    private function netSummary(Carbon $start, Carbon $end): array
    {
        $netSales = (float) Sale::completed()->whereBetween('created_at', [$start, $end])->sum('grand_total');
        $expenses = (float) Expense::whereBetween('expense_date', [$start->toDateString(), $end->toDateString()])->sum('amount');

        return ['netSales' => $netSales, 'expenses' => $expenses, 'net' => round($netSales - $expenses, 2)];
    }
}
