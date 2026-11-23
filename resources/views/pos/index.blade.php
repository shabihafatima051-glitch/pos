@extends('layouts.app')

@section('title', 'POS')

@section('content')
<div x-data="posScreen()" x-init="fetchProducts().then(() => hydrateResume())" class="relative" x-on:keydown.window="onKey($event)">

@if (! $hasOpenShift)
    <div class="mb-4 flex items-center justify-between gap-3 rounded-xl border border-warning-200 bg-warning-50 px-4 py-3 text-sm text-warning-800">
        <span class="flex items-center gap-2"><x-heroicon-o-exclamation-triangle class="h-5 w-5" />
            No open shift — cash sales won't attach to a drawer.</span>
        <a href="{{ route('shifts.index') }}" class="font-medium underline">Open shift</a>
    </div>
@endif
@if ($resume)
    <div class="mb-4 rounded-xl border border-primary-200 bg-primary-50 px-4 py-3 text-sm text-primary-800">
        Resumed held sale — review the cart and check out.
    </div>
@endif

{{-- POS body: product area + cart panel --}}
<div class="flex gap-4">
    {{-- Left: search + grid --}}
    <div class="min-w-0 flex-1">
        {{-- Sticky search --}}
        <div class="sticky top-0 z-10 -mx-1 bg-background px-1 pb-3 pt-1">
            <div class="relative">
                <x-heroicon-o-magnifying-glass class="pointer-events-none absolute left-3.5 top-1/2 h-5 w-5 -translate-y-1/2 text-slate-400" />
                <input type="text" x-model="search" x-ref="search" x-on:input.debounce.200ms="fetchProducts()"
                    x-on:keydown.enter.prevent="addFirst()"
                    placeholder="Search name, SKU or scan barcode… (Enter adds first result)"
                    class="block w-full rounded-xl border border-slate-300 py-3 pl-11 pr-4 text-sm shadow-sm focus:border-primary-500 focus:outline-none focus:ring-2 focus:ring-primary-500/20">
            </div>
            <div class="mt-3 flex gap-2 overflow-x-auto pb-1">
                <button x-on:click="setCategory(null)"
                    :class="categoryId === null ? 'bg-primary-600 text-white' : 'bg-white text-slate-600 border border-slate-200'"
                    class="shrink-0 rounded-full px-3.5 py-1.5 text-xs font-medium transition">All</button>
                @foreach ($categories as $id => $name)
                    <button x-on:click="setCategory({{ $id }})"
                        :class="categoryId === {{ $id }} ? 'bg-primary-600 text-white' : 'bg-white text-slate-600 border border-slate-200'"
                        class="shrink-0 rounded-full px-3.5 py-1.5 text-xs font-medium transition">{{ $name }}</button>
                @endforeach
            </div>
        </div>

        {{-- Product grid --}}
        <div class="grid grid-cols-2 gap-3 sm:grid-cols-3 lg:grid-cols-4">
            <template x-for="p in products" :key="p.id">
                <button type="button" x-on:click="add(p)" :disabled="p.stock < 1"
                    :class="p.stock < 1 ? 'opacity-50 cursor-not-allowed' : 'hover:border-primary-400 hover:shadow-md'"
                    class="relative rounded-xl border border-slate-200 bg-white p-3 text-left shadow-sm transition">
                    <div class="mb-2 flex h-20 items-center justify-center overflow-hidden rounded-lg bg-slate-100">
                        <template x-if="p.image"><img :src="p.image" class="h-full w-full object-cover" alt=""></template>
                        <template x-if="!p.image"><x-heroicon-o-cube class="h-8 w-8 text-slate-300" /></template>
                    </div>
                    <p class="truncate text-sm font-medium text-slate-900" x-text="p.name"></p>
                    <div class="mt-0.5 flex items-center justify-between">
                        <span class="text-sm font-semibold tabular-nums text-primary-700" x-text="fmt(p.price)"></span>
                        <span class="rounded-full px-2 py-0.5 text-[10px] font-medium"
                            :class="p.stock < 1 ? 'bg-danger-50 text-danger-700' : (p.stock <= 10 ? 'bg-warning-50 text-warning-700' : 'bg-success-50 text-success-700')"
                            x-text="p.stock < 1 ? 'Out' : p.stock + ' left'"></span>
                    </div>
                </button>
            </template>
        </div>
        <p x-show="!loading && products.length === 0" class="py-16 text-center text-sm text-slate-400">No products match your search.</p>
        <p x-show="loading" class="py-16 text-center text-sm text-slate-400">Loading…</p>
    </div>

    {{-- Right: cart (desktop) --}}
    <aside class="hidden w-80 shrink-0 xl:block">
        <div class="sticky top-4">@include('pos._cart')</div>
    </aside>
</div>

{{-- Tablet/mobile: slide-over cart --}}
<div x-show="cartOpen" class="fixed inset-0 z-40 xl:hidden" x-cloak>
    <div class="absolute inset-0 bg-slate-900/50" x-on:click="cartOpen = false"></div>
    <div class="absolute inset-y-0 right-0 w-80 max-w-[90vw] overflow-y-auto bg-white p-4 shadow-xl"
        x-show="cartOpen" x-transition:enter="transition ease-out duration-200" x-transition:enter-start="translate-x-full" x-transition:enter-end="translate-x-0">
        <div class="mb-3 flex items-center justify-between">
            <h2 class="font-semibold text-slate-900">Cart</h2>
            <button x-on:click="cartOpen = false" class="text-slate-400 hover:text-slate-600"><x-heroicon-o-x-mark class="h-5 w-5" /></button>
        </div>
        @include('pos._cart')
    </div>
</div>
<button x-show="!cartOpen" x-on:click="cartOpen = true" x-cloak
    class="fixed bottom-5 right-5 z-30 flex items-center gap-2 rounded-full bg-primary-600 px-5 py-3 text-sm font-semibold text-white shadow-lg xl:hidden">
    <x-heroicon-o-shopping-cart class="h-5 w-5" /> Cart (<span x-text="cart.length"></span>)
</button>

{{-- Quick-add customer modal --}}
<x-ui.modal name="quickCustomer" title="Quick add customer">
    <div class="space-y-4">
        <div>
            <label class="mb-1.5 block text-sm font-medium text-slate-700">Name <span class="text-danger-600">*</span></label>
            <input type="text" x-model="qc.name" class="block w-full rounded-lg border border-slate-300 px-3 py-2 text-sm shadow-sm focus:border-primary-500 focus:outline-none focus:ring-2 focus:ring-primary-500/20" placeholder="Customer name">
        </div>
        <div>
            <label class="mb-1.5 block text-sm font-medium text-slate-700">Phone</label>
            <input type="text" x-model="qc.phone" class="block w-full rounded-lg border border-slate-300 px-3 py-2 text-sm shadow-sm focus:border-primary-500 focus:outline-none focus:ring-2 focus:ring-primary-500/20" placeholder="03001234567">
        </div>
        <p x-show="qc.error" x-text="qc.error" class="text-sm text-danger-600"></p>
        <div class="flex justify-end gap-2">
            <x-ui.button variant="secondary" x-on:click="$dispatch('close-modal', 'quickCustomer')">Cancel</x-ui.button>
            <x-ui.button x-on:click="quickAddCustomer()">Add customer</x-ui.button>
        </div>
    </div>
</x-ui.modal>

{{-- Shortcut hints --}}
<div class="mt-4 hidden items-center gap-4 text-[11px] text-slate-400 lg:flex">
    <span><kbd class="rounded border border-slate-300 bg-white px-1">Enter</kbd> add first result</span>
    <span><kbd class="rounded border border-slate-300 bg-white px-1">F2</kbd> jump to payment</span>
    <span><kbd class="rounded border border-slate-300 bg-white px-1">Del</kbd> remove last line</span>
</div>
</div>

<script>
document.addEventListener('alpine:init', () => {
    Alpine.data('posScreen', () => ({
        products: [], cart: [], search: '', categoryId: null, loading: true,
        customers: @js($customers), customerId: {{ $walkInId }},
        discountType: 'none', discountValue: 0, paymentMethod: 'cash',
        tendered: '', note: '', cartOpen: false, checkingOut: false,
        taxRate: {{ $taxRate }},
        qc: { name: '', phone: '', error: '' },
        resume: @js($resume),

        async hydrateResume() {
            if (!this.resume) return;
            const ids = this.resume.items.map(i => i.product_id).join(',');
            const r = await fetch(`{{ route('pos.products') }}?ids=` + ids);
            const fresh = await r.json();
            this.cart = this.resume.items.map(i => {
                const p = fresh.find(f => f.id === i.product_id);
                return p ? { id: p.id, name: p.name, price: p.price, stock: p.stock, qty: Math.min(i.quantity, Math.max(p.stock, 1)) } : null;
            }).filter(Boolean);
            this.customerId = this.resume.customer_id || this.customerId;
            if (this.resume.discount_type) {
                this.discountType = this.resume.discount_type;
                this.discountValue = parseFloat(this.resume.discount_value) || 0;
            }
        },
        async holdCart() {
            if (!this.cart.length) { window.toast('Cart is empty', 'warning'); return; }
            const reference = window.prompt('Hold reference (optional, e.g. "customer at ATM")');
            if (reference === null) return;
            const r = await fetch('{{ route('held-sales.store') }}', {
                method: 'POST',
                headers: { 'Content-Type': 'application/json', 'Accept': 'application/json',
                    'X-CSRF-TOKEN': document.querySelector('meta[name=csrf-token]').content },
                body: JSON.stringify({
                    reference: reference || null,
                    payload: {
                        customer_id: this.customerId,
                        items: this.cart.map(i => ({ product_id: i.id, quantity: i.qty })),
                        discount_type: this.discountType === 'none' ? null : this.discountType,
                        discount_value: this.discountType === 'none' ? null : this.discountValue,
                    },
                }),
            });
            if (r.ok) {
                this.cart = []; this.discountType = 'none'; this.discountValue = 0; this.tendered = '';
                window.toast('Cart held', 'success');
            } else {
                const e = await r.json().catch(() => ({}));
                window.toast(e.errors ? Object.values(e.errors)[0][0] : 'Could not hold cart', 'error');
            }
        },

        async fetchProducts() {
            this.loading = true;
            const p = new URLSearchParams();
            if (this.search) p.set('q', this.search);
            if (this.categoryId) p.set('category_id', this.categoryId);
            const r = await fetch(`{{ route('pos.products') }}?` + p);
            this.products = await r.json();
            this.loading = false;
        },
        setCategory(id) { this.categoryId = id; this.fetchProducts(); },
        inCart(id) { return this.cart.find(i => i.id === id); },
        add(p) {
            if (p.stock < 1) return;
            const line = this.inCart(p.id);
            if (line) { if (line.qty < p.stock) line.qty++; }
            else this.cart.push({ id: p.id, name: p.name, price: p.price, stock: p.stock, qty: 1 });
        },
        addFirst() { if (this.products[0]) this.add(this.products[0]); },
        inc(i) { if (this.cart[i].qty < this.cart[i].stock) this.cart[i].qty++; },
        dec(i) { if (--this.cart[i].qty < 1) this.cart[i].qty = 1; },
        setQty(i) {
            let q = parseInt(this.cart[i].qty) || 1;
            this.cart[i].qty = Math.min(Math.max(q, 1), this.cart[i].stock);
        },
        remove(i) { this.cart.splice(i, 1); },
        subtotal() { return this.cart.reduce((s, i) => s + i.price * i.qty, 0); },
        discount() {
            if (this.discountType === 'percent') return this.subtotal() * Math.min(this.discountValue, 100) / 100;
            if (this.discountType === 'flat') return Math.min(this.discountValue, this.subtotal());
            return 0;
        },
        tax() { return (this.subtotal() - this.discount()) * this.taxRate / 100; },
        grand() { return Math.round((this.subtotal() - this.discount() + this.tax()) * 100) / 100; },
        change() { return Math.max(0, (parseFloat(this.tendered) || 0) - this.grand()); },
        fmt(n) { return '{{ $store->currency_symbol }} ' + (n || 0).toLocaleString(undefined, {minimumFractionDigits: 2, maximumFractionDigits: 2}); },

        async quickAddCustomer() {
            this.qc.error = '';
            const r = await fetch('{{ route('customers.store') }}', {
                method: 'POST',
                headers: { 'Content-Type': 'application/json', 'Accept': 'application/json',
                    'X-CSRF-TOKEN': document.querySelector('meta[name=csrf-token]').content },
                body: JSON.stringify({ name: this.qc.name, phone: this.qc.phone }),
            });
            if (r.status === 201) {
                const c = await r.json();
                this.customers[c.id] = c.name;
                this.customerId = c.id;
                this.qc = { name: '', phone: '', error: '' };
                this.$dispatch('close-modal', 'quickCustomer');
                window.toast('Customer added', 'success');
            } else {
                const e = await r.json().catch(() => ({}));
                this.qc.error = e.errors ? Object.values(e.errors)[0][0] : 'Could not add customer.';
            }
        },

        async checkout() {
            if (!this.cart.length || this.checkingOut) return;
            this.checkingOut = true;
            const body = {
                customer_id: this.customerId,
                items: this.cart.map(i => ({ product_id: i.id, quantity: i.qty })),
                discount_type: this.discountType === 'none' ? null : this.discountType,
                discount_value: this.discountType === 'none' ? null : this.discountValue,
                payment_method: this.paymentMethod,
                amount_tendered: this.paymentMethod === 'cash' ? parseFloat(this.tendered) || 0 : null,
                note: this.note || null,
            };
            const r = await fetch('{{ route('sales.store') }}', {
                method: 'POST',
                headers: { 'Content-Type': 'application/json', 'Accept': 'application/json',
                    'X-CSRF-TOKEN': document.querySelector('meta[name=csrf-token]').content },
                body: JSON.stringify(body),
            });
            const data = await r.json().catch(() => ({}));
            if (r.ok && data.redirect) {
                window.location.href = data.redirect;
            } else {
                this.checkingOut = false;
                const msg = data.errors ? Object.values(data.errors)[0][0] : (data.message || 'Checkout failed.');
                window.toast(msg, 'error');
            }
        },

        onKey(e) {
            if (e.key === 'F2') {
                e.preventDefault();
                if (window.innerWidth < 1280) this.cartOpen = true;
                this.$nextTick(() => this.$refs.tendered?.focus() || document.getElementById('chargeBtn')?.focus());
            }
            if (e.key === 'Delete' && this.cart.length
                && !['INPUT','TEXTAREA','SELECT'].includes(document.activeElement.tagName)) {
                this.remove(this.cart.length - 1);
            }
        },
    }));
});
</script>
@endsection
