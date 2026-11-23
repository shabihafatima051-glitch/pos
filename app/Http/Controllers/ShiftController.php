<?php

namespace App\Http\Controllers;

use App\Models\Shift;
use Illuminate\Http\Request;

class ShiftController extends Controller
{
    public function index()
    {
        $user = auth()->user();

        $shifts = Shift::query()
            ->with('user')
            ->when($user->isCashier(), fn ($q) => $q->where('user_id', $user->id))
            ->latest('opened_at')
            ->paginate(15);

        return view('shifts.index', [
            'shifts' => $shifts,
            'openShift' => $user->openShift(),
        ]);
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'opening_cash' => ['required', 'numeric', 'min:0', 'max:999999.99'],
        ]);

        if ($request->user()->openShift()) {
            return back()->with('error', 'You already have an open shift.');
        }

        Shift::create([
            'user_id' => $request->user()->id,
            'opening_cash' => $data['opening_cash'],
            'opened_at' => now(),
            'status' => Shift::STATUS_OPEN,
        ]);

        return redirect()->route('shifts.index')->with('success', 'Shift opened.');
    }

    public function show(Shift $shift)
    {
        $user = auth()->user();
        abort_unless($user->isAdmin() || $shift->user_id === $user->id, 403);

        $sales = $shift->sales()->with('customer', 'items')->latest()->paginate(15);

        return view('shifts.show', compact('shift', 'sales'));
    }

    public function close(Request $request, Shift $shift)
    {
        $user = $request->user();
        abort_unless($user->isAdmin() || $shift->user_id === $user->id, 403);

        if ($shift->status === Shift::STATUS_CLOSED) {
            return back()->with('error', 'This shift is already closed.');
        }

        $data = $request->validate([
            'counted_cash' => ['required', 'numeric', 'min:0'],
            'closing_note' => ['nullable', 'string', 'max:255'],
        ]);

        $expected = $shift->expectedCash();
        $difference = round($data['counted_cash'] - $expected, 2);

        $shift->update([
            'expected_cash' => $expected,
            'counted_cash' => $data['counted_cash'],
            'difference' => $difference,
            'closing_note' => $data['closing_note'] ?? null,
            'closed_at' => now(),
            'status' => Shift::STATUS_CLOSED,
        ]);

        return redirect()->route('shifts.show', $shift)->with('success',
            'Shift closed — difference: '.number_format($difference, 2).'.');
    }
}
