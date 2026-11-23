@extends('layouts.app')

@section('title', $supplier->name)

@section('header')
    <x-ui.breadcrumbs :items="[['label' => 'Suppliers', 'href' => route('suppliers.index')], ['label' => $supplier->name]]" />
    <div class="mt-1 flex items-center gap-3">
        <h1 class="text-lg font-semibold text-slate-900">{{ $supplier->name }}</h1>
        <x-ui.badge :variant="$supplier->is_active ? 'success' : 'danger'">
            {{ $supplier->is_active ? 'Active' : 'Inactive' }}
        </x-ui.badge>
    </div>
@endsection

@section('content')
@php $balance = $supplier->balance(); @endphp

<div class="grid gap-4 sm:grid-cols-3">
    <x-ui.card>
        <p class="text-xs font-medium text-slate-500">Balance Due</p>
        <p class="mt-1 text-xl font-bold tabular-nums {{ $balance > 0 ? 'text-warning-600' : 'text-success-600' }}">
            {{ money($balance) }}
        </p>
    </x-ui.card>
    <x-ui.card>
        <p class="text-xs font-medium text-slate-500">Phone</p>
        <p class="mt-1 text-sm font-medium text-slate-900">{{ $supplier->phone }}</p>
        <p class="text-xs text-slate-500">{{ $supplier->company ?? '' }}</p>
    </x-ui.card>
    <x-ui.card>
        <p class="text-xs font-medium text-slate-500">Contact</p>
        <p class="mt-1 truncate text-sm text-slate-900">{{ $supplier->email ?? '—' }}</p>
        <p class="truncate text-xs text-slate-500">{{ $supplier->address ?? '—' }}</p>
    </x-ui.card>
</div>

<div class="mt-6">
    <x-ui.card title="Purchase History" :padding="false">
        @if ($purchases->isEmpty())
            <x-ui.empty-state icon="o-truck" title="No purchases yet"
                message="Purchases from this supplier will appear here." />
        @else
            <x-ui.table class="rounded-none border-0 shadow-none">
                <x-slot:head>
                    <x-ui.th>Ref</x-ui.th>
                    <x-ui.th>Date</x-ui.th>
                    <x-ui.th>Recorded by</x-ui.th>
                    <x-ui.th align="right">Total</x-ui.th>
                    <x-ui.th align="right">Paid</x-ui.th>
                    <x-ui.th>Status</x-ui.th>
                </x-slot:head>
                @foreach ($purchases as $purchase)
                    <tr class="hover:bg-slate-50">
                        <x-ui.td>{{ $purchase->reference_no ?? '#'.$purchase->id }}</x-ui.td>
                        <x-ui.td>{{ dfmt($purchase->purchase_date) }}</x-ui.td>
                        <x-ui.td>{{ $purchase->user->name }}</x-ui.td>
                        <x-ui.td align="right" numeric>{{ money($purchase->total) }}</x-ui.td>
                        <x-ui.td align="right" numeric>{{ money($purchase->paid_amount) }}</x-ui.td>
                        <x-ui.td>
                            <x-ui.badge :variant="match($purchase->status) {
                                'paid' => 'success', 'partial' => 'warning',
                                'cancelled' => 'danger', default => 'slate' }">
                                {{ ucfirst($purchase->status) }}
                            </x-ui.badge>
                        </x-ui.td>
                    </tr>
                @endforeach
            </x-ui.table>
            <div class="border-t border-slate-200 p-4">{{ $purchases->links() }}</div>
        @endif
    </x-ui.card>
</div>
@endsection
