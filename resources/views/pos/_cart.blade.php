<div class="flex h-full flex-col rounded-xl border border-slate-200 bg-white shadow-sm">
    {{-- Customer --}}
    <div class="border-b border-slate-100 p-3">
        <div class="flex items-center gap-2">
            <select x-model.number="customerId"
                class="min-w-0 flex-1 rounded-lg border border-slate-300 px-2.5 py-2 text-sm shadow-sm focus:border-primary-500 focus:outline-none focus:ring-2 focus:ring-primary-500/20">
                <template x-for="(name, id) in customers" :key="id">
                    <option :value="parseInt(id)" x-text="name"></option>
                </template>
            </select>
            <button type="button" x-on:click="$dispatch('open-modal', 'quickCustomer')" title="Quick add customer"
                class="rounded-lg border border-slate-300 p-2 text-slate-500 hover:border-primary-400 hover:text-primary-600">
                <x-heroicon-o-user-plus class="h-5 w-5" />
            </button>
        </div>
    </div>

    {{-- Items --}}
    <div class="max-h-64 flex-1 divide-y divide-slate-100 overflow-y-auto">
        <template x-for="(item, i) in cart" :key="item.id">
            <div class="flex items-center gap-2 px-3 py-2">
                <div class="min-w-0 flex-1">
                    <p class="truncate text-sm font-medium text-slate-900" x-text="item.name"></p>
                    <p class="text-xs tabular-nums text-slate-500" x-text="fmt(item.price)"></p>
                </div>
                <div class="flex items-center rounded-lg border border-slate-200">
                    <button type="button" x-on:click="dec(i)" class="px-2 py-1 text-slate-500 hover:text-primary-600">−</button>
                    <input type="number" x-model.number="item.qty" x-on:change="setQty(i)" min="1" :max="item.stock"
                        class="w-10 border-0 py-1 text-center text-sm tabular-nums focus:outline-none focus:ring-0">
                    <button type="button" x-on:click="inc(i)" class="px-2 py-1 text-slate-500 hover:text-primary-600">+</button>
                </div>
                <span class="w-16 text-right text-sm font-medium tabular-nums" x-text="fmt(item.price * item.qty)"></span>
                <button type="button" x-on:click="remove(i)" class="text-slate-300 hover:text-danger-600">
                    <x-heroicon-o-x-mark class="h-4 w-4" />
                </button>
            </div>
        </template>
        <p x-show="cart.length === 0" class="px-3 py-8 text-center text-sm text-slate-400">Cart is empty — click products to add.</p>
    </div>

    <div class="mx-3 mt-1 flex items-center gap-3" x-show="cart.length">
        <button type="button" x-on:click="cart = []"
            class="text-xs text-slate-400 hover:text-danger-600">Clear all</button>
        <button type="button" x-on:click="holdCart()"
            class="flex items-center gap-1 text-xs text-slate-400 hover:text-primary-600">
            <x-heroicon-o-pause-circle class="h-3.5 w-3.5" /> Hold
        </button>
        <a href="{{ route('held-sales.index') }}" class="text-xs text-slate-400 hover:text-primary-600">Held list</a>
    </div>

    {{-- Discount --}}
    <div class="border-t border-slate-100 p-3">
        <div class="flex items-center gap-2">
            <select x-model="discountType"
                class="rounded-lg border border-slate-300 px-2 py-1.5 text-xs shadow-sm focus:border-primary-500 focus:outline-none">
                <option value="none">No discount</option>
                <option value="flat">Flat</option>
                <option value="percent">Percent %</option>
            </select>
            <input x-show="discountType !== 'none'" type="number" x-model.number="discountValue" min="0"
                :max="discountType === 'percent' ? 100 : subtotal()" step="0.01" placeholder="0.00"
                class="min-w-0 flex-1 rounded-lg border border-slate-300 px-2 py-1.5 text-right text-sm tabular-nums shadow-sm focus:border-primary-500 focus:outline-none focus:ring-2 focus:ring-primary-500/20">
        </div>
    </div>

    {{-- Totals --}}
    <div class="space-y-1 border-t border-slate-100 px-3 py-2.5 text-sm">
        <div class="flex justify-between"><span class="text-slate-500">Subtotal</span><span class="tabular-nums" x-text="fmt(subtotal())"></span></div>
        <div class="flex justify-between" x-show="discount() > 0"><span class="text-slate-500">Discount</span><span class="tabular-nums text-danger-600" x-text="'−' + fmt(discount())"></span></div>
        <div class="flex justify-between" x-show="taxRate > 0"><span class="text-slate-500">Tax (<span x-text="taxRate"></span>%)</span><span class="tabular-nums" x-text="fmt(tax())"></span></div>
        <div class="flex justify-between border-t border-slate-100 pt-1.5 text-base font-bold"><span>Total</span><span class="tabular-nums text-primary-700" x-text="fmt(grand())"></span></div>
    </div>

    {{-- Payment --}}
    <div class="border-t border-slate-100 p-3">
        <div class="grid grid-cols-3 gap-1.5" x-ref="payment">
            <template x-for="m in ['cash', 'card', 'mobile']" :key="m">
                <button type="button" x-on:click="paymentMethod = m"
                    :class="paymentMethod === m ? 'border-primary-500 bg-primary-50 text-primary-700 ring-1 ring-primary-500' : 'border-slate-200 text-slate-600'"
                    class="rounded-lg border px-2 py-2 text-xs font-medium capitalize" x-text="m"></button>
            </template>
        </div>
        <div x-show="paymentMethod === 'cash'" class="mt-2.5">
            <div class="flex items-center justify-between gap-2">
                <label class="text-xs font-medium text-slate-600">Cash received</label>
                <input type="number" x-model="tendered" x-ref="tendered" min="0" step="0.01" placeholder="0.00"
                    class="w-32 rounded-lg border border-slate-300 px-2.5 py-1.5 text-right text-sm tabular-nums shadow-sm focus:border-primary-500 focus:outline-none focus:ring-2 focus:ring-primary-500/20">
            </div>
            <div class="mt-1.5 flex justify-between text-sm">
                <span class="text-slate-500">Change</span>
                <span class="font-semibold tabular-nums" :class="change() > 0 ? 'text-success-700' : 'text-slate-900'" x-text="fmt(change())"></span>
            </div>
        </div>
        <x-ui.button id="chargeBtn" class="mt-3 w-full justify-center py-3 text-base" x-bind:disabled="!cart.length || checkingOut"
            x-on:click="checkout()">
            <span x-show="!checkingOut" x-text="`Charge ${fmt(grand())}`"></span>
            <span x-show="checkingOut">Processing…</span>
        </x-ui.button>
    </div>
</div>
