@extends('layouts.app')

@section('title', 'New Purchase')

@section('header')
    <x-ui.breadcrumbs :items="[['label' => 'Purchases', 'href' => route('purchases.index')], ['label' => 'New']]" />
    <h1 class="mt-1 text-lg font-semibold text-slate-900">New Purchase</h1>
@endsection

@section('content')
<div x-data="purchaseForm(@js($products))">

<x-ui.card>
    @if ($errors->any())
        <div class="mb-5 rounded-lg border border-danger-100 bg-danger-50 p-3.5">
            <ul class="list-inside list-disc space-y-0.5 text-sm text-danger-700">
                @foreach ($errors->all() as $error)<li>{{ $error }}</li>@endforeach
            </ul>
        </div>
    @endif

    <form method="POST" action="{{ route('purchases.store') }}" x-on:submit="if (!items.length) { $event.preventDefault(); window.toast('Add at least one item', 'warning'); }">
        @csrf

        <div class="grid gap-5 sm:grid-cols-3">
            <x-ui.select label="Supplier" name="supplier_id" required
                :options="$suppliers" placeholder="Select supplier" />
            <x-ui.input label="Purchase date" name="purchase_date" type="date" required
                :value="date('Y-m-d')" :max="date('Y-m-d')" />
            <x-ui.input label="Supplier invoice #" name="reference_no"
                placeholder="Optional" />
        </div>

        {{-- Items --}}
        <div class="mt-6">
            <div class="mb-2 flex items-center justify-between">
                <h3 class="text-sm font-semibold text-slate-900">Items <span class="text-danger-600">*</span></h3>
                <x-ui.button type="button" variant="secondary" size="sm" x-on:click="addRow()">
                    <x-heroicon-o-plus class="h-4 w-4" /> Add row
                </x-ui.button>
            </div>

            <div class="overflow-visible rounded-xl border border-slate-200">
                <table class="min-w-full">
                    <thead class="bg-slate-50">
                        <tr>
                            <x-ui.th>Product</x-ui.th>
                            <x-ui.th align="right" class="w-28">Qty</x-ui.th>
                            <x-ui.th align="right" class="w-36">Unit cost</x-ui.th>
                            <x-ui.th align="right" class="w-32">Subtotal</x-ui.th>
                            <x-ui.th class="w-12"></x-ui.th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-100">
                        <template x-for="(item, i) in items" :key="item.key">
                            <tr>
                                <td class="relative px-4 py-2.5">
                                    <input type="hidden" :name="`items[${i}][product_id]`" :value="item.product_id">
                                    <template x-if="!item.product_id">
                                        <div class="relative">
                                            <input type="text" x-model="item.query"
                                                x-on:input="item.open = true"
                                                x-on:focus="item.open = true"
                                                x-on:keydown.escape="item.open = false"
                                                placeholder="Search product by name or SKU…"
                                                class="block w-full rounded-lg border border-slate-300 px-3 py-2 text-sm shadow-sm focus:border-primary-500 focus:outline-none focus:ring-2 focus:ring-primary-500/20">
                                            <div x-show="item.open" x-on:click.outside="item.open = false" x-cloak
                                                class="absolute z-20 mt-1 max-h-56 w-full overflow-y-auto rounded-lg border border-slate-200 bg-white shadow-lg">
                                                <template x-for="p in search(item.query)" :key="p.id">
                                                    <button type="button" x-on:click="pick(i, p)"
                                                        class="flex w-full items-center justify-between px-3 py-2 text-left text-sm hover:bg-primary-50">
                                                        <span x-text="p.name"></span>
                                                        <span class="text-xs text-slate-400" x-text="p.sku"></span>
                                                    </button>
                                                </template>
                                                <p x-show="search(item.query).length === 0" class="px-3 py-2 text-sm text-slate-400">No match</p>
                                            </div>
                                        </div>
                                    </template>
                                    <template x-if="item.product_id">
                                        <div class="flex items-center justify-between">
                                            <span class="text-sm font-medium" x-text="item.name"></span>
                                            <button type="button" x-on:click="clearPick(i)" class="text-slate-400 hover:text-danger-600">
                                                <x-heroicon-o-x-mark class="h-4 w-4" />
                                            </button>
                                        </div>
                                    </template>
                                </td>
                                <td class="px-4 py-2.5 text-right">
                                    <input type="number" min="1" max="99999" step="1" required
                                        :name="`items[${i}][quantity]`" x-model.number="item.quantity"
                                        class="w-full rounded-lg border border-slate-300 px-2 py-1.5 text-right text-sm tabular-nums shadow-sm focus:border-primary-500 focus:outline-none focus:ring-2 focus:ring-primary-500/20">
                                </td>
                                <td class="px-4 py-2.5 text-right">
                                    <input type="number" min="0" max="999999.99" step="0.01" required
                                        :name="`items[${i}][unit_cost]`" x-model.number="item.unit_cost"
                                        class="w-full rounded-lg border border-slate-300 px-2 py-1.5 text-right text-sm tabular-nums shadow-sm focus:border-primary-500 focus:outline-none focus:ring-2 focus:ring-primary-500/20">
                                </td>
                                <td class="px-4 py-2.5 text-right text-sm font-medium tabular-nums text-slate-900"
                                    x-text="fmt(item.quantity * item.unit_cost)"></td>
                                <td class="px-3 py-2.5 text-center">
                                    <button type="button" x-on:click="items.splice(i, 1)" x-show="items.length > 1"
                                        class="text-slate-400 hover:text-danger-600">
                                        <x-heroicon-o-trash class="h-4 w-4" />
                                    </button>
                                </td>
                            </tr>
                        </template>
                    </tbody>
                </table>
            </div>
            @error('items')<p class="mt-1.5 text-sm text-danger-600">{{ $message }}</p>@enderror
        </div>

        {{-- Totals footer --}}
        <div class="mt-5 grid gap-5 border-t border-slate-200 pt-5 sm:grid-cols-3">
            <x-ui.input label="Paid amount" name="paid_amount" type="number" required
                value="0" step="0.01" min="0" x-model.number="paid"
                hint="Leave 0 for full credit" />
            <x-ui.input label="Note" name="note" placeholder="Optional" />
            <div class="rounded-xl bg-slate-50 p-4 text-sm">
                <div class="flex justify-between"><span class="text-slate-500">Items</span><span class="tabular-nums" x-text="items.length"></span></div>
                <div class="mt-1 flex justify-between font-semibold"><span>Total</span><span class="tabular-nums" x-text="fmt(total())"></span></div>
                <div class="mt-1 flex justify-between text-warning-700"><span>Due</span><span class="tabular-nums" x-text="fmt(Math.max(total() - paid, 0))"></span></div>
            </div>
        </div>

        <div class="mt-6 flex justify-end gap-2">
            <x-ui.button variant="secondary" href="{{ route('purchases.index') }}">Cancel</x-ui.button>
            <x-ui.button type="submit" loading="Saving…">Save Purchase</x-ui.button>
        </div>
    </form>
</x-ui.card>
</div>

<script>
    document.addEventListener('alpine:init', () => {
        Alpine.data('purchaseForm', (products) => ({
            items: [],
            paid: 0,
            keySeq: 0,
            init() { this.addRow(); },
            addRow() {
                this.items.push({ key: ++this.keySeq, product_id: null, name: '', query: '', open: false, quantity: 1, unit_cost: 0 });
            },
            search(q) {
                q = (q || '').toLowerCase();
                return products.filter(p => !q || p.name.toLowerCase().includes(q) || p.sku.toLowerCase().includes(q)).slice(0, 12);
            },
            pick(i, p) {
                this.items[i].product_id = p.id;
                this.items[i].name = p.name;
                this.items[i].unit_cost = parseFloat(p.purchase_price);
                this.items[i].open = false;
            },
            clearPick(i) {
                this.items[i].product_id = null;
                this.items[i].name = '';
                this.items[i].query = '';
            },
            total() {
                return this.items.reduce((s, it) => s + (it.quantity || 0) * (it.unit_cost || 0), 0);
            },
            fmt(n) {
                return '{{ $store->currency_symbol }} ' + (n || 0).toLocaleString(undefined, { minimumFractionDigits: 2, maximumFractionDigits: 2 });
            },
        }));
    });
</script>
@endsection
