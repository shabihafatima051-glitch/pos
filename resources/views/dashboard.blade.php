@extends('layouts.app')

@section('title', 'Dashboard')

@section('header')
    <h1 class="text-lg font-semibold text-slate-900">Dashboard</h1>
@endsection

@section('content')
@php $admin = auth()->user()->isAdmin(); @endphp

{{-- Stat cards --}}
<div class="grid grid-cols-2 gap-4 xl:grid-cols-4">
    <x-ui.card>
        <div class="flex items-center gap-3">
            <div class="rounded-lg bg-primary-50 p-2.5"><x-heroicon-o-banknotes class="h-5 w-5 text-primary-600" /></div>
            <div>
                <p class="text-xs font-medium text-slate-500">{{ $admin ? "Today's Sales" : 'My Sales Today' }}</p>
                <p class="mt-0.5 text-xl font-bold tabular-nums text-slate-900">{{ money($todaySales) }}</p>
            </div>
        </div>
    </x-ui.card>

    <x-ui.card>
        <div class="flex items-center gap-3">
            <div class="rounded-lg bg-success-50 p-2.5"><x-heroicon-o-receipt-percent class="h-5 w-5 text-success-600" /></div>
            <div>
                <p class="text-xs font-medium text-slate-500">Invoices Today</p>
                <p class="mt-0.5 text-xl font-bold tabular-nums text-slate-900">{{ $todayInvoices }}</p>
            </div>
        </div>
    </x-ui.card>

    @if ($admin)
        <x-ui.card>
            <div class="flex items-center gap-3">
                <div class="rounded-lg bg-primary-50 p-2.5"><x-heroicon-o-chart-bar class="h-5 w-5 text-primary-600" /></div>
                <div>
                    <p class="text-xs font-medium text-slate-500">This Month</p>
                    <p class="mt-0.5 text-xl font-bold tabular-nums text-slate-900">{{ money($monthSales) }}</p>
                </div>
            </div>
        </x-ui.card>

        <x-ui.card>
            <div class="flex items-center gap-3">
                <div class="rounded-lg bg-danger-50 p-2.5"><x-heroicon-o-arrow-trending-down class="h-5 w-5 text-danger-600" /></div>
                <div>
                    <p class="text-xs font-medium text-slate-500">Today's Expenses</p>
                    <p class="mt-0.5 text-xl font-bold tabular-nums text-slate-900">{{ money($todayExpenses) }}</p>
                </div>
            </div>
        </x-ui.card>
    @endif
</div>

@if ($admin)
    <div class="mt-4 grid grid-cols-2 gap-4 xl:grid-cols-4">
        <x-ui.card>
            <div class="flex items-center gap-3">
                <div class="rounded-lg bg-warning-50 p-2.5"><x-heroicon-o-exclamation-triangle class="h-5 w-5 text-warning-600" /></div>
                <div>
                    <p class="text-xs font-medium text-slate-500">Low Stock</p>
                    <p class="mt-0.5 text-xl font-bold tabular-nums text-slate-900">{{ $lowStockCount }}</p>
                </div>
            </div>
        </x-ui.card>
        <x-ui.card>
            <div class="flex items-center gap-3">
                <div class="rounded-lg bg-danger-50 p-2.5"><x-heroicon-o-x-circle class="h-5 w-5 text-danger-600" /></div>
                <div>
                    <p class="text-xs font-medium text-slate-500">Out of Stock</p>
                    <p class="mt-0.5 text-xl font-bold tabular-nums text-slate-900">{{ $outOfStockCount }}</p>
                </div>
            </div>
        </x-ui.card>
    </div>
@endif

{{-- Recent sales --}}
<div class="mt-6">
    <x-ui.card title="Recent Sales" :padding="false">
        <x-slot:actions>
            <x-ui.button variant="ghost" size="sm" href="{{ route('sales.index') }}">View all</x-ui.button>
        </x-slot:actions>

        @if ($recentSales->isEmpty())
            <x-ui.empty-state
                icon="o-receipt-percent"
                title="No sales yet"
                message="Sales you make at the POS will appear here." />
        @else
            <div class="overflow-x-auto">
                <table class="min-w-full divide-y divide-slate-200">
                    <thead class="bg-slate-50">
                        <tr>
                            <x-ui.th>Invoice</x-ui.th>
                            <x-ui.th>Customer</x-ui.th>
                            @if ($admin)<x-ui.th>Cashier</x-ui.th>@endif
                            <x-ui.th>Date</x-ui.th>
                            <x-ui.th align="right">Total</x-ui.th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-100">
                        @foreach ($recentSales as $sale)
                            <tr class="hover:bg-slate-50">
                                <x-ui.td><span class="font-medium text-primary-700">{{ $sale->invoice_no }}</span></x-ui.td>
                                <x-ui.td>{{ $sale->customer->name }}</x-ui.td>
                                @if ($admin)<x-ui.td>{{ $sale->user->name }}</x-ui.td>@endif
                                <x-ui.td>{{ dfmt($sale->created_at) }}</x-ui.td>
                                <x-ui.td align="right" numeric class="font-medium">{{ money($sale->grand_total) }}</x-ui.td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        @endif
    </x-ui.card>
</div>
@endsection
