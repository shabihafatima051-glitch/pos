@extends('layouts.app')

@section('title', 'Stock Adjustments')

@section('header')
    <x-ui.breadcrumbs :items="[['label' => 'Stock Adjustments']]" />
    <h1 class="mt-1 text-lg font-semibold text-slate-900">Stock Adjustments</h1>
@endsection

@section('content')
<x-ui.card :padding="false">
    <div class="flex flex-col gap-3 border-b border-slate-200 p-4 sm:flex-row sm:items-center sm:justify-between">
        <form x-validate method="GET" class="flex flex-1 items-center gap-2">
            <input type="search" name="search" value="{{ reqstr('search') }}"
                   placeholder="Search product or SKU…"
                   class="w-full max-w-xs rounded-lg border border-slate-300 px-3 py-2 text-sm shadow-sm focus:border-primary-500 focus:outline-none focus:ring-2 focus:ring-primary-500/20">
            <x-ui.button type="submit" variant="secondary">Search</x-ui.button>
        </form>
        <x-ui.button href="{{ route('stock-adjustments.create') }}">
            <x-heroicon-o-plus class="h-4 w-4" /> New Adjustment
        </x-ui.button>
    </div>

    @if ($adjustments->isEmpty())
        <x-ui.empty-state icon="o-arrows-right-left" title="No adjustments yet"
            message="Damaged, lost or found stock corrections appear here.">
            <x-ui.button href="{{ route('stock-adjustments.create') }}" size="sm">Make an adjustment</x-ui.button>
        </x-ui.empty-state>
    @else
        <x-ui.table class="rounded-none border-0 shadow-none">
            <x-slot:head>
                <x-ui.th>Date</x-ui.th>
                <x-ui.th>Product</x-ui.th>
                <x-ui.th>Type</x-ui.th>
                <x-ui.th align="right">Qty</x-ui.th>
                <x-ui.th>Reason</x-ui.th>
                <x-ui.th>By</x-ui.th>
            </x-slot:head>
            @foreach ($adjustments as $adj)
                <tr class="hover:bg-slate-50">
                    <x-ui.td>{{ $adj->created_at->format('d M Y, h:i A') }}</x-ui.td>
                    <x-ui.td>
                        <a href="{{ route('products.show', $adj->product) }}" class="font-medium text-primary-700 hover:underline">
                            {{ $adj->product->name }}
                        </a>
                    </x-ui.td>
                    <x-ui.td>
                        <x-ui.badge :variant="$adj->type === 'add' ? 'success' : 'danger'">
                            {{ $adj->type === 'add' ? '+ Add' : '− Subtract' }}
                        </x-ui.badge>
                    </x-ui.td>
                    <x-ui.td align="right" numeric>{{ $adj->quantity }}</x-ui.td>
                    <x-ui.td class="max-w-xs truncate">{{ $adj->reason }}</x-ui.td>
                    <x-ui.td>{{ $adj->user->name }}</x-ui.td>
                </tr>
            @endforeach
        </x-ui.table>
        <div class="border-t border-slate-200 p-4">{{ $adjustments->links() }}</div>
    @endif
</x-ui.card>
@endsection
