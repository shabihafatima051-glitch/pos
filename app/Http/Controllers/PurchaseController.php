<?php

namespace App\Http\Controllers;

use App\Http\Requests\PurchaseRequest;
use App\Models\Product;
use App\Models\Purchase;
use App\Models\Supplier;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class PurchaseController extends Controller
{
    public function index(Request $request)
    {
        $purchases = Purchase::query()
            ->with('supplier', 'user')
            ->when(safestr($request->supplier_id), fn ($q, $s) => $q->where('supplier_id', $s))
            ->when(safestr($request->status), fn ($q, $s) => $q->where('status', $s))
            ->when(safestr($request->start_date), fn ($q, $d) => $q->whereDate('purchase_date', '>=', $d))
            ->when(safestr($request->end_date), fn ($q, $d) => $q->whereDate('purchase_date', '<=', $d))
            ->latest()
            ->paginate(15)
            ->withQueryString();

        $suppliers = Supplier::where('is_active', true)->orderBy('name')->pluck('name', 'id');

        return view('purchases.index', compact('purchases', 'suppliers'));
    }

    public function create()
    {
        return view('purchases.create', [
            'suppliers' => Supplier::where('is_active', true)->orderBy('name')->pluck('name', 'id'),
            'products' => Product::where('is_active', true)->orderBy('name')
                ->get(['id', 'name', 'sku', 'purchase_price', 'stock_quantity', 'unit']),
        ]);
    }

    public function store(PurchaseRequest $request)
    {
        $data = $request->validated();

        $purchase = DB::transaction(function () use ($data, $request) {
            // Totals always recomputed server-side — client total is ignored.
            $total = 0;
            $items = collect($data['items'])->map(function ($i) use (&$total) {
                $subtotal = round($i['quantity'] * $i['unit_cost'], 2);
                $total += $subtotal;

                return [
                    'product_id' => $i['product_id'],
                    'quantity' => $i['quantity'],
                    'unit_cost' => $i['unit_cost'],
                    'subtotal' => $subtotal,
                ];
            });

            $purchase = Purchase::create([
                'supplier_id' => $data['supplier_id'],
                'reference_no' => $data['reference_no'] ?? null,
                'purchase_date' => $data['purchase_date'],
                'total' => $total,
                'paid_amount' => $data['paid_amount'],
                'note' => $data['note'] ?? null,
                'status' => Purchase::statusFor($total, (float) $data['paid_amount']),
                'user_id' => $request->user()->id,
            ]);

            $purchase->items()->createMany($items);

            // Increment stock atomically in the same transaction.
            foreach ($items as $item) {
                Product::findOrFail($item['product_id'])->adjustStock($item['quantity']);
            }

            return $purchase;
        });

        return redirect()->route('purchases.show', $purchase)
            ->with('success', 'Purchase recorded — stock updated.');
    }

    public function show(Purchase $purchase)
    {
        $purchase->load('supplier', 'user', 'items.product');

        return view('purchases.show', compact('purchase'));
    }

    public function cancel(Purchase $purchase)
    {
        if ($purchase->status === Purchase::STATUS_CANCELLED) {
            return back()->with('error', 'This purchase is already cancelled.');
        }

        try {
            DB::transaction(function () use ($purchase) {
                // Reverse stock; refuse if any product would go negative.
                foreach ($purchase->items as $item) {
                    $product = Product::lockForUpdate()->findOrFail($item->product_id);

                    if (! $product->adjustStock(-$item->quantity)) {
                        $product->refresh();
                        throw new \DomainException(
                            "Cannot cancel — \"{$product->name}\" only has {$product->stock_quantity} in stock (some already sold).");
                    }
                }

                $purchase->update(['status' => Purchase::STATUS_CANCELLED]);
            });
        } catch (\DomainException $e) {
            return back()->with('error', $e->getMessage());
        }

        return back()->with('success', 'Purchase cancelled — stock and supplier balance reversed.');
    }
}
