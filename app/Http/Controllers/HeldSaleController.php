<?php

namespace App\Http\Controllers;

use App\Http\Requests\HeldSaleRequest;
use App\Models\HeldSale;

class HeldSaleController extends Controller
{
    public function index()
    {
        $user = auth()->user();

        $held = HeldSale::query()
            ->with('user')
            ->when($user->isCashier(), fn ($q) => $q->where('user_id', $user->id))
            ->latest()
            ->paginate(15);

        return view('held-sales.index', compact('held'));
    }

    /**
     * Park the current cart — holds NO stock, just a snapshot.
     */
    public function store(HeldSaleRequest $request)
    {
        $held = HeldSale::create([
            'user_id' => $request->user()->id,
            'reference' => $request->reference,
            'payload' => $request->payload,
        ]);

        if ($request->expectsJson()) {
            return response()->json(['id' => $held->id], 201);
        }

        return back()->with('success', 'Cart held.');
    }

    public function destroy(HeldSale $heldSale)
    {
        $this->authorizeOwn($heldSale);
        $heldSale->delete();

        return request()->expectsJson()
            ? response()->json(['ok' => true])
            : back()->with('success', 'Held sale discarded.');
    }

    private function authorizeOwn(HeldSale $held): void
    {
        $user = auth()->user();
        abort_unless($user->isAdmin() || $held->user_id === $user->id, 403);
    }
}
