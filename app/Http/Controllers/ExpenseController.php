<?php

namespace App\Http\Controllers;

use App\Http\Requests\ExpenseRequest;
use App\Models\Expense;
use Illuminate\Http\Request;

class ExpenseController extends Controller
{
    public function index(Request $request)
    {
        $expenses = Expense::query()
            ->with('user')
            ->when(safestr($request->start_date), fn ($q, $d) => $q->whereDate('expense_date', '>=', $d))
            ->when(safestr($request->end_date), fn ($q, $d) => $q->whereDate('expense_date', '<=', $d))
            ->when(safestr($request->category), fn ($q, $c) => $q->where('category', $c))
            ->latest('expense_date')
            ->paginate(15)
            ->withQueryString();

        $monthTotal = Expense::whereMonth('expense_date', now()->month)
            ->whereYear('expense_date', now()->year)
            ->sum('amount');

        return view('expenses.index', [
            'expenses' => $expenses,
            'monthTotal' => $monthTotal,
            'categories' => Expense::CATEGORIES,
        ]);
    }

    public function create()
    {
        return view('expenses.create', ['categories' => Expense::CATEGORIES]);
    }

    public function store(ExpenseRequest $request)
    {
        Expense::create($request->validated() + ['user_id' => $request->user()->id]);

        return redirect()->route('expenses.index')->with('success', 'Expense recorded.');
    }

    public function edit(Expense $expense)
    {
        return view('expenses.edit', [
            'expense' => $expense,
            'categories' => Expense::CATEGORIES,
        ]);
    }

    public function update(ExpenseRequest $request, Expense $expense)
    {
        $expense->update($request->validated());

        return redirect()->route('expenses.index')->with('success', 'Expense updated.');
    }

    public function destroy(Expense $expense)
    {
        $expense->delete();

        return redirect()->route('expenses.index')->with('success', 'Expense deleted.');
    }
}
