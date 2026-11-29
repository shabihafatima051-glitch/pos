@extends('layouts.app')

@section('title', 'Sales')

@section('header')
    <x-ui.breadcrumbs :items="[['label' => 'Sales']]" />
    <h1 class="mt-1 text-lg font-semibold text-slate-900">Sales History</h1>
@endsection

@section('content')
<x-ui.card :padding="false">
    <div class="flex flex-col gap-3 border-b border-slate-200 p-4 xl:flex-row xl:items-center">
        <form x-validate method="GET" class="flex flex-1 flex-wrap items-center gap-2">
            <input type="text" name="q" value="{{ reqstr('q') }}" placeholder="Invoice # or customer phone…"
                class="rounded-lg border border-slate-300 px-3 py-2 text-sm shadow-sm focus:border-primary-500 focus:outline-none focus:ring-2 focus:ring-primary-500/20">
            <input type="date" name="start_date" value="{{ reqstr('start_date') }}"
                class="rounded-lg border border-slate-300 px-3 py-2 text-sm shadow-sm focus:border-primary-500 focus:outline-none">
            <input type="date" name="end_date" value="{{ reqstr('end_date') }}"
                class="rounded-lg border border-slate-300 px-3 py-2 text-sm shadow-sm focus:border-primary-500 focus:outline-none">
            <select name="payment_method" class="rounded-lg border border-slate-300 px-3 py-2 text-sm shadow-sm focus:border-primary-500 focus:outline-none">
                <option value="">All payments</option>
                @foreach (['cash', 'card', 'mobile'] as $m)
                    <option value="{{ $m }}" @selected(request('payment_method') === $m)>{{ ucfirst($m) }}</option>
                @endforeach
            </select>
            <select name="status" class="rounded-lg border border-slate-300 px-3 py-2 text-sm shadow-sm focus:border-primary-500 focus:outline-none">
                <option value="">All statuses</option>
                <option value="completed" @selected(request('status') === 'completed')>Completed</option>
                <option value="returned" @selected(request('status') === 'returned')>Returned</option>
            </select>
            @if (auth()->user()->isAdmin())
                <select name="user_id" class="rounded-lg border border-slate-300 px-3 py-2 text-sm shadow-sm focus:border-primary-500 focus:outline-none">
                    <option value="">All cashiers</option>
                    @foreach ($cashiers as $id => $name)
                        <option value="{{ $id }}" @selected((string) $id === request('user_id'))>{{ $name }}</option>
                    @endforeach
                </select>
            @endif
            <x-ui.button type="submit" variant="secondary">Filter</x-ui.button>
        </form>
        <x-ui.button href="{{ route('pos.index') }}"><x-heroicon-o-plus class="h-4 w-4" /> New Sale</x-ui.button>
    </div>

    @if ($sales->isEmpty())
        <x-ui.empty-state icon="o-receipt-percent" title="No sales found"
            message="Completed sales appear here." />
    @else
        <x-ui.table class="rounded-none border-0 shadow-none">
            <x-slot:head>
                <x-ui.th>Invoice</x-ui.th>
                <x-ui.th>Date/Time</x-ui.th>
                <x-ui.th>Customer</x-ui.th>
                <x-ui.th>Cashier</x-ui.th>
                <x-ui.th align="center">Items</x-ui.th>
                <x-ui.th align="right">Total</x-ui.th>
                <x-ui.th>Payment</x-ui.th>
                <x-ui.th>Status</x-ui.th>
            </x-slot:head>
            @foreach ($sales as $sale)
                <tr class="hover:bg-slate-50">
                    <x-ui.td>
                        <a href="{{ route('sales.show', $sale) }}" class="font-medium text-primary-700 hover:underline">{{ $sale->invoice_no }}</a>
                    </x-ui.td>
                    <x-ui.td>{{ $sale->created_at->format('d M Y, h:i A') }}</x-ui.td>
                    <x-ui.td>{{ $sale->customer->name }}</x-ui.td>
                    <x-ui.td>{{ $sale->user->name }}</x-ui.td>
                    <x-ui.td align="center">{{ $sale->items_count }}</x-ui.td>
                    <x-ui.td align="right" numeric class="font-medium">{{ money($sale->grand_total) }}</x-ui.td>
                    <x-ui.td><x-ui.badge variant="slate" class="capitalize">{{ $sale->payment_method }}</x-ui.badge></x-ui.td>
                    <x-ui.td>
                        <x-ui.badge :variant="$sale->isReturned() ? 'danger' : 'success'">{{ ucfirst($sale->status) }}</x-ui.badge>
                    </x-ui.td>
                </tr>
            @endforeach
        </x-ui.table>
        <div class="border-t border-slate-200 p-4">{{ $sales->links() }}</div>
    @endif
</x-ui.card>
@endsection
