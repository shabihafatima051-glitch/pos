<?php

namespace App\Http\Controllers;

use App\Http\Requests\SaleRequest;
use App\Models\Category;
use App\Models\Customer;
use App\Models\HeldSale;
use App\Models\Product;
use App\Models\Sale;
use App\Models\Setting;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class SaleController extends Controller
{
    /**
     * Sales history — cashier sees own, admin sees all (§14.1).
     */
    public function index(Request $request)
    {
        $user = $request->user();

        $sales = Sale::query()
            ->with('customer', 'user')->withCount('items')
            ->when($user->isCashier(), fn ($q) => $q->where('user_id', $user->id))
            ->when(safestr($request->start_date), fn ($q, $d) => $q->whereDate('created_at', '>=', $d))
            ->when(safestr($request->end_date), fn ($q, $d) => $q->whereDate('created_at', '<=', $d))
            ->when(safestr($request->payment_method), fn ($q, $m) => $q->where('payment_method', $m))
            ->when(safestr($request->status), fn ($q, $s) => $q->where('status', $s))
            ->when($user->isAdmin() && $request->user_id, fn ($q, $u) => $q->where('user_id', $u))
            ->when(safestr($request->q), function ($q, $term) {
                $q->where('invoice_no', 'like', "%{$term}%")
                    ->orWhereHas('customer', fn ($c) => $c->where('phone', 'like', "%{$term}%"));
            })
            ->latest()
            ->paginate(15)
            ->withQueryString();

        $cashiers = $user->isAdmin()
            ? User::orderBy('name')->pluck('name', 'id')
            : collect();

        return view('sales.index', compact('sales', 'cashiers'));
    }

    public function create(Request $request)
    {
        $resume = null;
        if ($request->held) {
            $held = HeldSale::find($request->held);
            if ($held && ($request->user()->isAdmin() || $held->user_id === $request->user()->id)) {
                $resume = $held->payload;
                $held->delete(); // resume deletes the hold (§13)
            }
        }

        return view('pos.index', [
            'categories' => Category::orderBy('name')->pluck('name', 'id'),
            'customers' => Customer::orderByRaw('phone = ? DESC', [Customer::WALK_IN_PHONE])
                ->orderBy('name')->pluck('name', 'id'),
            'walkInId' => Customer::walkIn()?->id ?? 0,
            'taxRate' => (float) Setting::current()->tax_rate,
            'resume' => $resume,
            'hasOpenShift' => $request->user()->openShift() !== null,
        ]);
    }

    /**
     * JSON product search for the POS grid (name/SKU/barcode + category).
     */
    public function products(Request $request)
    {
        $products = Product::query()
            ->where('is_active', true)
            ->when(safestr($request->ids), fn ($q, $ids) => $q->whereIn('id', explode(',', $ids)))
            ->when(safestr($request->category_id), fn ($q, $c) => $q->where('category_id', $c))
            ->when(safestr($request->q), function ($q, $term) {
                $q->where(function ($w) use ($term) {
                    $w->where('name', 'like', "%{$term}%")
                        ->orWhere('sku', 'like', "%{$term}%")
                        ->orWhere('barcode', 'like', "%{$term}%");
                });
            })
            ->orderBy('name')
            ->limit(48)
            ->get(['id', 'name', 'sku', 'sale_price', 'stock_quantity', 'image', 'unit']);

        return response()->json($products->map(fn ($p) => [
            'id' => $p->id,
            'name' => $p->name,
            'sku' => $p->sku,
            'price' => (float) $p->sale_price,
            'stock' => $p->stock_quantity,
            'unit' => $p->unit,
            'image' => $p->image ? asset('storage/'.$p->image) : null,
        ]));
    }

    public function store(SaleRequest $request)
    {
        $data = $request->validated();

        try {
            $sale = DB::transaction(function () use ($data, $request) {
                $products = Product::whereIn('id', collect($data['items'])->pluck('product_id'))
                    ->lockForUpdate()->get()->keyBy('id');

                // Re-check stock under lock — names the product on failure (§12.5).
                $items = [];
                $subtotal = 0;
                foreach ($data['items'] as $item) {
                    $product = $products->get((int) $item['product_id']);
                    if ($product->stock_quantity < $item['quantity']) {
                        throw new \DomainException(
                            "\"{$product->name}\" only has {$product->stock_quantity} in stock — cart was out of date.");
                    }
                    $line = round($item['quantity'] * (float) $product->sale_price, 2);
                    $subtotal += $line;
                    $items[] = [
                        'product' => $product,
                        'quantity' => $item['quantity'],
                        'unit_price' => $product->sale_price,
                        'subtotal' => $line,
                    ];
                }

                $discountAmount = 0;
                if ($data['discount_type'] ?? null) {
                    $discountAmount = $data['discount_type'] === Sale::DISCOUNT_PERCENT
                        ? round($subtotal * $data['discount_value'] / 100, 2)
                        : (float) $data['discount_value'];
                }
                $taxRate = (float) Setting::current()->tax_rate;
                $tax = round(($subtotal - $discountAmount) * $taxRate / 100, 2);
                $grand = round($subtotal - $discountAmount + $tax, 2);

                $tendered = $data['payment_method'] === Sale::PAYMENT_CASH
                    ? (float) $data['amount_tendered'] : null;

                $sale = Sale::create([
                    'invoice_no' => Sale::nextInvoiceNo(),
                    'customer_id' => $data['customer_id'],
                    'user_id' => $request->user()->id,
                    'shift_id' => $request->user()->openShift()?->id,
                    'subtotal' => $subtotal,
                    'discount_type' => $data['discount_type'] ?? null,
                    'discount_value' => $data['discount_value'] ?? 0,
                    'discount_amount' => $discountAmount,
                    'tax_amount' => $tax,
                    'grand_total' => $grand,
                    'payment_method' => $data['payment_method'],
                    'amount_tendered' => $tendered,
                    'change_due' => $tendered !== null ? round($tendered - $grand, 2) : null,
                    'note' => $data['note'] ?? null,
                ]);

                $sale->items()->createMany(collect($items)->map(fn ($i) => [
                    'product_id' => $i['product']->id,
                    'quantity' => $i['quantity'],
                    'unit_price' => $i['unit_price'],
                    'subtotal' => $i['subtotal'],
                ]));

                // Atomic guarded decrement — second safety net after the lock check.
                foreach ($items as $item) {
                    $item['product']->adjustStock(-$item['quantity']);
                }

                return $sale;
            });
        } catch (\DomainException $e) {
            return $request->expectsJson()
                ? response()->json(['message' => $e->getMessage()], 422)
                : back()->with('error', $e->getMessage());
        }

        return $request->expectsJson()
            ? response()->json(['redirect' => route('sales.show', $sale)])
            : redirect()->route('sales.show', $sale)->with('success', "Sale {$sale->invoice_no} completed.");
    }

    public function show(Sale $sale)
    {
        abort_unless(auth()->user()->isAdmin() || $sale->user_id === auth()->id(), 403);

        $sale->load('customer', 'user', 'items.product');

        return view('sales.show', [
            'sale' => $sale,
            'store' => Setting::current(),
            'paper' => request('paper', '80mm'),
        ]);
    }

    /**
     * Full-sale return, admin only (§14.3): marks returned + restores stock.
     */
    public function returnSale(Request $request, Sale $sale)
    {
        if ($sale->isReturned()) {
            return back()->with('error', 'This sale has already been returned.');
        }

        $data = $request->validate([
            'return_reason' => ['required', 'string', 'min:3', 'max:255'],
        ]);

        DB::transaction(function () use ($sale, $data, $request) {
            $sale->load('items');

            foreach ($sale->items as $item) {
                Product::lockForUpdate()->findOrFail($item->product_id)
                    ->adjustStock($item->quantity);
            }

            $sale->update([
                'status' => Sale::STATUS_RETURNED,
                'return_reason' => $data['return_reason'],
                'returned_at' => now(),
                'returned_by' => $request->user()->id,
            ]);
        });

        return back()->with('success', "Sale {$sale->invoice_no} returned — stock restored.");
    }
}
