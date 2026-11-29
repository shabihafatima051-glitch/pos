@extends('layouts.app')

@section('title', 'Purchase '.($purchase->reference_no ?? '#'.$purchase->id))

@section('header')
    <x-ui.breadcrumbs :items="[['label' => 'Purchases', 'href' => route('purchases.index')], ['label' => $purchase->reference_no ?? '#'.$purchase->id]]" />
    <div class="mt-1 flex items-center gap-3">
        <h1 class="text-lg font-semibold text-slate-900">Purchase {{ $purchase->reference_no ?? '#'.$purchase->id }}</h1>
        <x-ui.badge :variant="match($purchase->status) {
            'paid' => 'success', 'partial' => 'warning',
            'cancelled' => 'danger', default => 'slate' }">
            {{ ucfirst($purchase->status) }}
        </x-ui.badge>
    </div>
@endsection

@section('content')
<div class="grid gap-4 lg:grid-cols-3">
    <x-ui.card class="lg:col-span-2" title="Items" :padding="false">
        <x-ui.table class="rounded-none border-0 shadow-none">
            <x-slot:head>
                <x-ui.th>Product</x-ui.th>
                <x-ui.th align="right">Qty</x-ui.th>
                <x-ui.th align="right">Unit cost</x-ui.th>
                <x-ui.th align="right">Subtotal</x-ui.th>
            </x-slot:head>
            @foreach ($purchase->items as $item)
                <tr class="hover:bg-slate-50">
                    <x-ui.td>
                        <a href="{{ route('products.show', $item->product) }}" class="font-medium text-primary-700 hover:underline">
                            {{ $item->product->name }}
                        </a>
                        <span class="text-xs text-slate-500">SKU {{ $item->product->sku }}</span>
                    </x-ui.td>
                    <x-ui.td align="right" numeric>{{ $item->quantity }} {{ $item->product->unit }}</x-ui.td>
                    <x-ui.td align="right" numeric>{{ money($item->unit_cost) }}</x-ui.td>
                    <x-ui.td align="right" numeric class="font-medium">{{ money($item->subtotal) }}</x-ui.td>
                </tr>
            @endforeach
        </x-ui.table>
    </x-ui.card>

    <div class="space-y-4">
        <x-ui.card title="Summary">
            <dl class="space-y-2.5 text-sm">
                <div class="flex justify-between"><dt class="text-slate-500">Supplier</dt>
                    <dd><a href="{{ route('suppliers.show', $purchase->supplier) }}" class="font-medium text-primary-700 hover:underline">{{ $purchase->supplier->name }}</a></dd></div>
                <div class="flex justify-between"><dt class="text-slate-500">Date</dt><dd>{{ dfmt($purchase->purchase_date) }}</dd></div>
                <div class="flex justify-between"><dt class="text-slate-500">Recorded by</dt><dd>{{ $purchase->user->name }}</dd></div>
                <div class="flex justify-between border-t border-slate-100 pt-2.5"><dt class="text-slate-500">Total</dt><dd class="font-semibold tabular-nums">{{ money($purchase->total) }}</dd></div>
                <div class="flex justify-between"><dt class="text-slate-500">Paid</dt><dd class="tabular-nums">{{ money($purchase->paid_amount) }}</dd></div>
                <div class="flex justify-between font-semibold text-warning-700"><dt>Due</dt><dd class="tabular-nums">{{ money($purchase->dueAmount()) }}</dd></div>
                @if ($purchase->note)
                    <div class="border-t border-slate-100 pt-2.5 text-slate-600">{{ $purchase->note }}</div>
                @endif
            </dl>
        </x-ui.card>

        @if ($purchase->status !== 'cancelled')
            <x-ui.card>
                <p class="mb-3 text-sm text-slate-600">Cancelling reverses the stock increase and clears the supplier balance for this purchase.</p>
                <form x-validate method="POST" action="{{ route('purchases.cancel', $purchase) }}"
                      data-confirm="Cancel this purchase? Stock will be reduced by the purchased quantities.">
                    @csrf
                    <x-ui.button type="submit" variant="danger" class="w-full">
                        <x-heroicon-o-x-circle class="h-4 w-4" /> Cancel Purchase
                    </x-ui.button>
                </form>
            </x-ui.card>
        @endif
    </div>
</div>
@endsection
