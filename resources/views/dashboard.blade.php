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
        <x-ui.card>
            <div class="flex items-center gap-3">
                <div class="rounded-lg bg-success-50 p-2.5"><x-heroicon-o-clock class="h-5 w-5 text-success-600" /></div>
                <div>
                    <p class="text-xs font-medium text-slate-500">Open Shifts</p>
                    <p class="mt-0.5 text-xl font-bold tabular-nums text-slate-900">{{ $openShifts->count() }}</p>
                    <p class="text-xs text-slate-400">{{ $openShifts->pluck('user.name')->join(', ') ?: 'none' }}</p>
                </div>
            </div>
        </x-ui.card>
    </div>

    {{-- Chart + top products --}}
    <div class="mt-4 grid gap-4 xl:grid-cols-3">
        <x-ui.card class="xl:col-span-2" title="Sales — last 7 days">
            @php $max = max($chart->pluck('total')->max(), 1); @endphp
            <div class="flex h-44 items-end gap-2">
                @foreach ($chart as $day)
                    <div class="group flex flex-1 flex-col items-center gap-1.5">
                        <span class="text-[10px] tabular-nums text-slate-400 opacity-0 transition group-hover:opacity-100">
                            {{ $day['total'] ? number_format($day['total']) : '' }}
                        </span>
                        <div class="w-full rounded-t-md bg-primary-500/80 transition group-hover:bg-primary-600"
                             style="height: {{ max(round($day['total'] / $max * 130), $day['total'] > 0 ? 6 : 2) }}px; {{ $day['total'] == 0 ? 'background:rgb(226 232 240)' : '' }}"></div>
                        <span class="text-[11px] font-medium text-slate-500">{{ $day['label'] }}</span>
                    </div>
                @endforeach
            </div>
        </x-ui.card>

        <x-ui.card title="Top products · 30 days">
            @if ($topProducts->isEmpty())
                <p class="py-6 text-center text-sm text-slate-400">No sales yet this month.</p>
            @else
                <ul class="space-y-3">
                    @foreach ($topProducts as $i => $p)
                        <li class="flex items-center gap-3">
                            <span class="flex h-6 w-6 items-center justify-center rounded-full bg-primary-50 text-xs font-semibold text-primary-700">{{ $i + 1 }}</span>
                            <span class="min-w-0 flex-1 truncate text-sm font-medium text-slate-800">{{ $p->name }}</span>
                            <span class="text-xs tabular-nums text-slate-500">{{ $p->qty }} sold</span>
                            <span class="text-sm font-medium tabular-nums">{{ money($p->revenue) }}</span>
                        </li>
                    @endforeach
                </ul>
            @endif
        </x-ui.card>
    </div>
@endif

@if (! $admin)
    <div class="mt-4 grid gap-4 sm:grid-cols-2">
        <x-ui.card>
            @if ($shift)
                <div class="flex items-center gap-3">
                    <div class="rounded-lg bg-success-50 p-2.5"><x-heroicon-o-clock class="h-5 w-5 text-success-600" /></div>
                    <div>
                        <p class="text-xs font-medium text-slate-500">Your shift — open since {{ $shift->opened_at->format('h:i A') }}</p>
                        <p class="mt-0.5 text-lg font-bold tabular-nums text-slate-900">Expected {{ money($shift->expectedCash()) }}</p>
                    </div>
                </div>
                <x-ui.button variant="ghost" size="sm" href="{{ route('shifts.show', $shift) }}" class="mt-3">View / close shift</x-ui.button>
            @else
                <div class="flex items-center gap-3">
                    <div class="rounded-lg bg-warning-50 p-2.5"><x-heroicon-o-clock class="h-5 w-5 text-warning-600" /></div>
                    <div>
                        <p class="text-xs font-medium text-slate-500">No open shift</p>
                        <p class="mt-0.5 text-sm text-slate-600">Open a shift before your first sale.</p>
                    </div>
                </div>
                <x-ui.button variant="ghost" size="sm" href="{{ route('shifts.index') }}" class="mt-3">Open shift</x-ui.button>
            @endif
        </x-ui.card>
        <x-ui.card>
            <div class="flex items-center gap-3">
                <div class="rounded-lg bg-primary-50 p-2.5"><x-heroicon-o-shopping-cart class="h-5 w-5 text-primary-600" /></div>
                <div>
                    <p class="text-xs font-medium text-slate-500">Point of Sale</p>
                    <p class="mt-0.5 text-sm text-slate-600">Start ringing up customers.</p>
                </div>
            </div>
            <x-ui.button href="{{ route('pos.index') }}" class="mt-3"><x-heroicon-o-arrow-right class="h-4 w-4" /> Open POS</x-ui.button>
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
