@extends('layouts.app')

@section('title', $customer->name)

@section('header')
    <x-ui.breadcrumbs :items="[['label' => 'Customers', 'href' => route('customers.index')], ['label' => $customer->name]]" />
    <h1 class="mt-1 text-lg font-semibold text-slate-900">{{ $customer->name }}</h1>
@endsection

@section('content')
<div class="grid gap-4 sm:grid-cols-3">
    <x-ui.card>
        <p class="text-xs font-medium text-slate-500">Total Spent</p>
        <p class="mt-1 text-xl font-bold tabular-nums text-slate-900">{{ money($customer->totalSpent()) }}</p>
    </x-ui.card>
    <x-ui.card>
        <p class="text-xs font-medium text-slate-500">Phone</p>
        <p class="mt-1 text-sm font-medium text-slate-900">{{ $customer->phone }}</p>
    </x-ui.card>
    <x-ui.card>
        <p class="text-xs font-medium text-slate-500">Contact</p>
        <p class="mt-1 truncate text-sm text-slate-900">{{ $customer->email ?? '—' }}</p>
        <p class="truncate text-xs text-slate-500">{{ $customer->address ?? '—' }}</p>
    </x-ui.card>
</div>

<div class="mt-6">
    <x-ui.card title="Purchase History" :padding="false">
        @if ($sales->isEmpty())
            <x-ui.empty-state icon="o-receipt-percent" title="No purchases yet"
                message="This customer's sales will appear here." />
        @else
            <x-ui.table class="rounded-none border-0 shadow-none">
                <x-slot:head>
                    <x-ui.th>Invoice</x-ui.th>
                    <x-ui.th>Date</x-ui.th>
                    <x-ui.th>Cashier</x-ui.th>
                    <x-ui.th>Payment</x-ui.th>
                    <x-ui.th>Status</x-ui.th>
                    <x-ui.th align="right">Total</x-ui.th>
                </x-slot:head>
                @foreach ($sales as $sale)
                    <tr class="hover:bg-slate-50">
                        <x-ui.td><span class="font-medium text-primary-700">{{ $sale->invoice_no }}</span></x-ui.td>
                        <x-ui.td>{{ $sale->created_at->format('d M Y, h:i A') }}</x-ui.td>
                        <x-ui.td>{{ $sale->user->name }}</x-ui.td>
                        <x-ui.td class="capitalize">{{ $sale->payment_method }}</x-ui.td>
                        <x-ui.td>
                            <x-ui.badge :variant="$sale->isReturned() ? 'danger' : 'success'">
                                {{ ucfirst($sale->status) }}
                            </x-ui.badge>
                        </x-ui.td>
                        <x-ui.td align="right" numeric class="font-medium">{{ money($sale->grand_total) }}</x-ui.td>
                    </tr>
                @endforeach
            </x-ui.table>
            <div class="border-t border-slate-200 p-4">{{ $sales->links() }}</div>
        @endif
    </x-ui.card>
</div>
@endsection
