@extends('layouts.app')

@section('title', $product->name)

@section('header')
    <x-ui.breadcrumbs :items="[['label' => 'Products', 'href' => route('products.index')], ['label' => $product->name]]" />
    <div class="mt-1 flex items-center gap-3">
        <h1 class="text-lg font-semibold text-slate-900">{{ $product->name }}</h1>
        <x-ui.badge :variant="$product->is_active ? 'success' : 'danger'">
            {{ $product->is_active ? 'Active' : 'Inactive' }}
        </x-ui.badge>
    </div>
@endsection

@section('content')
@php $admin = auth()->user()->isAdmin(); @endphp

<div class="grid gap-4 lg:grid-cols-3">
    <x-ui.card class="lg:col-span-1">
        <div class="flex items-start gap-4">
            @if ($product->image)
                <img src="{{ Storage::url($product->image) }}" class="h-20 w-20 rounded-lg border border-slate-200 object-cover" alt="">
            @else
                <div class="flex h-20 w-20 items-center justify-center rounded-lg bg-slate-100">
                    <x-heroicon-o-photo class="h-8 w-8 text-slate-300" />
                </div>
            @endif
            <div class="min-w-0">
                <p class="font-semibold text-slate-900">{{ $product->name }}</p>
                <p class="text-xs text-slate-500">SKU {{ $product->sku }}{{ $product->barcode ? " · {$product->barcode}" : '' }}</p>
                <p class="mt-1 text-sm text-slate-600">{{ $product->category->name }}</p>
            </div>
        </div>

        <dl class="mt-5 space-y-2.5 border-t border-slate-100 pt-4 text-sm">
            <div class="flex justify-between">
                <dt class="text-slate-500">Stock</dt>
                <dd class="font-semibold tabular-nums">
                    {{ $product->stock_quantity }} {{ $product->unit }}
                    @if ($product->isOutOfStock()) <x-ui.badge variant="danger">Out</x-ui.badge>
                    @elseif ($product->isLowStock()) <x-ui.badge variant="warning">Low</x-ui.badge> @endif
                </dd>
            </div>
            <div class="flex justify-between"><dt class="text-slate-500">Reorder level</dt><dd class="tabular-nums">{{ $product->reorder_level }}</dd></div>
            @if ($admin)
                <div class="flex justify-between"><dt class="text-slate-500">Purchase price</dt><dd class="tabular-nums">{{ money($product->purchase_price) }}</dd></div>
            @endif
            <div class="flex justify-between"><dt class="text-slate-500">Sale price</dt><dd class="font-medium tabular-nums">{{ money($product->sale_price) }}</dd></div>
            @if ($product->description)
                <div class="pt-1 text-slate-600">{{ $product->description }}</div>
            @endif
        </dl>

        @if ($admin)
            <div class="mt-5 flex gap-2">
                <x-ui.button variant="secondary" size="sm" href="{{ route('products.edit', $product) }}">
                    <x-heroicon-o-pencil-square class="h-4 w-4" /> Edit
                </x-ui.button>
                <x-ui.button size="sm" href="{{ route('stock-adjustments.create', ['product_id' => $product->id]) }}">
                    <x-heroicon-o-arrows-right-left class="h-4 w-4" /> Adjust Stock
                </x-ui.button>
            </div>
        @endif
    </x-ui.card>

    <x-ui.card title="Stock Adjustment History" :padding="false" class="lg:col-span-2">
        @if ($adjustments->isEmpty())
            <x-ui.empty-state icon="o-arrows-right-left" title="No adjustments"
                message="Manual stock corrections will appear here." />
        @else
            <x-ui.table class="rounded-none border-0 shadow-none">
                <x-slot:head>
                    <x-ui.th>Date</x-ui.th>
                    <x-ui.th>Type</x-ui.th>
                    <x-ui.th align="right">Qty</x-ui.th>
                    <x-ui.th>Reason</x-ui.th>
                    <x-ui.th>By</x-ui.th>
                </x-slot:head>
                @foreach ($adjustments as $adj)
                    <tr class="hover:bg-slate-50">
                        <x-ui.td>{{ $adj->created_at->format('d M Y, h:i A') }}</x-ui.td>
                        <x-ui.td>
                            <x-ui.badge :variant="$adj->type === 'add' ? 'success' : 'danger'">
                                {{ $adj->type === 'add' ? '+ Add' : '− Subtract' }}
                            </x-ui.badge>
                        </x-ui.td>
                        <x-ui.td align="right" numeric>{{ $adj->quantity }}</x-ui.td>
                        <x-ui.td>{{ $adj->reason }}</x-ui.td>
                        <x-ui.td>{{ $adj->user->name }}</x-ui.td>
                    </tr>
                @endforeach
            </x-ui.table>
            <div class="border-t border-slate-200 p-4">{{ $adjustments->links() }}</div>
        @endif
    </x-ui.card>
</div>
@endsection
