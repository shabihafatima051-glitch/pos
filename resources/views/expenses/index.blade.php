@extends('layouts.app')

@section('title', 'Expenses')

@section('header')
    <x-ui.breadcrumbs :items="[['label' => 'Expenses']]" />
    <h1 class="mt-1 text-lg font-semibold text-slate-900">Expenses</h1>
@endsection

@section('content')
<div class="mb-4 grid gap-4 sm:grid-cols-3">
    <x-ui.card>
        <div class="flex items-center gap-3">
            <div class="rounded-lg bg-warning-50 p-2.5"><x-heroicon-o-banknotes class="h-5 w-5 text-warning-600" /></div>
            <div>
                <p class="text-xs font-medium text-slate-500">This month's expenses</p>
                <p class="mt-0.5 text-xl font-bold tabular-nums text-slate-900">{{ money($monthTotal) }}</p>
            </div>
        </div>
    </x-ui.card>
</div>

<x-ui.card :padding="false">
    <div class="flex flex-col gap-3 border-b border-slate-200 p-4 xl:flex-row xl:items-center xl:justify-between">
        <form x-validate method="GET" class="flex flex-1 flex-wrap items-center gap-2">
            <input type="date" name="start_date" value="{{ reqstr('start_date') }}"
                class="rounded-lg border border-slate-300 px-3 py-2 text-sm shadow-sm focus:border-primary-500 focus:outline-none">
            <input type="date" name="end_date" value="{{ reqstr('end_date') }}"
                class="rounded-lg border border-slate-300 px-3 py-2 text-sm shadow-sm focus:border-primary-500 focus:outline-none">
            <select name="category" class="rounded-lg border border-slate-300 px-3 py-2 text-sm shadow-sm focus:border-primary-500 focus:outline-none">
                <option value="">All categories</option>
                @foreach ($categories as $c)
                    <option value="{{ $c }}" @selected(request('category') === $c)>{{ ucfirst($c) }}</option>
                @endforeach
            </select>
            <x-ui.button type="submit" variant="secondary">Filter</x-ui.button>
        </form>
        <x-ui.button href="{{ route('expenses.create') }}"><x-heroicon-o-plus class="h-4 w-4" /> Add Expense</x-ui.button>
    </div>

    @if ($expenses->isEmpty())
        <x-ui.empty-state icon="o-banknotes" title="No expenses"
            message="Shop expenses (rent, supplies…) appear here." />
    @else
        <x-ui.table class="rounded-none border-0 shadow-none">
            <x-slot:head>
                <x-ui.th>Title</x-ui.th>
                <x-ui.th>Category</x-ui.th>
                <x-ui.th>Date</x-ui.th>
                <x-ui.th>By</x-ui.th>
                <x-ui.th align="right">Amount</x-ui.th>
                <x-ui.th align="right">Actions</x-ui.th>
            </x-slot:head>
            @foreach ($expenses as $expense)
                <tr class="hover:bg-slate-50">
                    <x-ui.td class="font-medium">{{ $expense->title }}</x-ui.td>
                    <x-ui.td><x-ui.badge variant="slate" class="capitalize">{{ $expense->category }}</x-ui.badge></x-ui.td>
                    <x-ui.td>{{ dfmt($expense->expense_date) }}</x-ui.td>
                    <x-ui.td>{{ $expense->user->name }}</x-ui.td>
                    <x-ui.td align="right" numeric class="font-medium">{{ money($expense->amount) }}</x-ui.td>
                    <x-ui.td align="right">
                        <div class="flex items-center justify-end gap-1">
                            <a href="{{ route('expenses.edit', $expense) }}" class="p-1.5 text-slate-400 hover:text-primary-600">
                                <x-heroicon-o-pencil-square class="h-4 w-4" />
                            </a>
                            <form x-validate method="POST" action="{{ route('expenses.destroy', $expense) }}" data-confirm="Delete this expense?">
                                @csrf @method('DELETE')
                                <button type="submit" class="p-1.5 text-slate-400 hover:text-danger-600">
                                    <x-heroicon-o-trash class="h-4 w-4" />
                                </button>
                            </form>
                        </div>
                    </x-ui.td>
                </tr>
            @endforeach
        </x-ui.table>
        <div class="border-t border-slate-200 p-4">{{ $expenses->links() }}</div>
    @endif
</x-ui.card>
@endsection
