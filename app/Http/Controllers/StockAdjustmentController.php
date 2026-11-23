<?php

namespace App\Http\Controllers;

use App\Http\Requests\StockAdjustmentRequest;
use App\Models\Product;
use App\Models\StockAdjustment;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class StockAdjustmentController extends Controller
{
    public function index(Request $request)
    {
        $adjustments = StockAdjustment::query()
            ->with('product', 'user')
            ->when(safestr($request->search), fn ($q, $s) => $q->whereHas('product',
                fn ($q) => $q->where('name', 'like', "%{$s}%")->orWhere('sku', 'like', "%{$s}%")))
            ->latest()
            ->paginate(15)
            ->withQueryString();

        return view('stock-adjustments.index', compact('adjustments'));
    }

    public function create(Request $request)
    {
        $products = Product::where('is_active', true)->orderBy('name')
            ->pluck('name', 'id');

        return view('stock-adjustments.create', [
            'products' => $products,
            'selected' => $request->product_id,
        ]);
    }

    public function store(StockAdjustmentRequest $request)
    {
        $data = $request->validated();
        $product = Product::findOrFail($data['product_id']);
        $delta = $data['type'] === StockAdjustment::TYPE_ADD
            ? (int) $data['quantity']
            : -(int) $data['quantity'];

        try {
            DB::transaction(function () use ($product, $data, $delta, $request) {
                if (! $product->adjustStock($delta)) {
                    $product->refresh();
                    throw new \DomainException(
                        "Cannot subtract {$data['quantity']} — only {$product->stock_quantity} in stock.");
                }

                StockAdjustment::create([
                    'product_id' => $product->id,
                    'type' => $data['type'],
                    'quantity' => $data['quantity'],
                    'reason' => $data['reason'],
                    'user_id' => $request->user()->id,
                ]);
            });
        } catch (\DomainException $e) {
            return back()->withInput()->with('error', $e->getMessage());
        }

        return redirect()->route('stock-adjustments.index')
            ->with('success', "Stock adjusted for \"{$product->name}\".");
    }
}
