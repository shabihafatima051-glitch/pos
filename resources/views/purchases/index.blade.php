@extends('layouts.app')

@section('title', 'Purchases')

@section('header')
    <x-ui.breadcrumbs :items="[['label' => 'Purchases']]" />
    <h1 class="mt-1 text-lg font-semibold text-slate-900">Purchases</h1>
@endsection

@section('content')
<x-ui.card :padding="false">
    <div class="flex flex-col gap-3 border-b border-slate-200 p-4 xl:flex-row xl:items-center xl:justify-between">
        <form x-validate method="GET" class="flex flex-1 flex-wrap items-center gap-2">
            <select name="supplier_id" class="rounded-lg border border-slate-300 px-3 py-2 text-sm shadow-sm focus:border-primary-500 focus:outline-none focus:ring-2 focus:ring-primary-500/20">
                <option value="">All suppliers</option>
                @foreach ($suppliers as $id => $name)
                    <option value="{{ $id }}" @selected((string) $id === request('supplier_id'))>{{ $name }}</option>
                @endforeach
            </select>
            <select name="status" class="rounded-lg border border-slate-300 px-3 py-2 text-sm shadow-sm focus:border-primary-500 focus:outline-none focus:ring-2 focus:ring-primary-500/20">
                <option value="">All statuses</option>
                @foreach (['paid', 'partial', 'due', 'cancelled'] as $s)
                    <option value="{{ $s }}" @selected(request('status') === $s)>{{ ucfirst($s) }}</option>
                @endforeach
            </select>
            <input type="date" name="start_date" value="{{ reqstr('start_date') }}"
                   class="rounded-lg border border-slate-300 px-3 py-2 text-sm shadow-sm focus:border-primary-500 focus:outline-none focus:ring-2 focus:ring-primary-500/20">
            <input type="date" name="end_date" value="{{ reqstr('end_date') }}"
                   class="rounded-lg border border-slate-300 px-3 py-2 text-sm shadow-sm focus:border-primary-500 focus:outline-none focus:ring-2 focus:ring-primary-500/20">
            <x-ui.button type="submit" variant="secondary">Filter</x-ui.button>
        </form>
        <x-ui.button href="{{ route('purchases.create') }}">
            <x-heroicon-o-plus class="h-4 w-4" /> New Purchase
        </x-ui.button>
    </div>

    @if ($purchases->isEmpty())
        <x-ui.empty-state icon="o-truck" title="No purchases"
            message="Stock you buy from suppliers will appear here and increase inventory.">
            <x-ui.button href="{{ route('purchases.create') }}" size="sm">Record a purchase</x-ui.button>
        </x-ui.empty-state>
    @else
        <x-ui.table class="rounded-none border-0 shadow-none">
            <x-slot:head>
                <x-ui.th>#</x-ui.th>
                <x-ui.th>Supplier</x-ui.th>
                <x-ui.th>Date</x-ui.th>
                <x-ui.th>Recorded by</x-ui.th>
                <x-ui.th align="right">Total</x-ui.th>
                <x-ui.th align="right">Paid</x-ui.th>
                <x-ui.th>Status</x-ui.th>
            </x-slot:head>
            @foreach ($purchases as $purchase)
                <tr class="hover:bg-slate-50">
                    <x-ui.td>
                        <a href="{{ route('purchases.show', $purchase) }}" class="font-medium text-primary-700 hover:underline">
                            {{ $purchase->reference_no ?? '#'.$purchase->id }}
                        </a>
                    </x-ui.td>
                    <x-ui.td>{{ $purchase->supplier->name }}</x-ui.td>
                    <x-ui.td>{{ dfmt($purchase->purchase_date) }}</x-ui.td>
                    <x-ui.td>{{ $purchase->user->name }}</x-ui.td>
                    <x-ui.td align="right" numeric class="font-medium">{{ money($purchase->total) }}</x-ui.td>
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
@endsection
