@extends('layouts.app')

@section('title', 'Receipt '.$sale->invoice_no)

@section('header')
    <x-ui.breadcrumbs :items="[['label' => 'Sales', 'href' => route('sales.index')], ['label' => $sale->invoice_no]]" />
    <div class="mt-1 flex items-center gap-3">
        <h1 class="text-lg font-semibold text-slate-900">{{ $sale->invoice_no }}</h1>
        <x-ui.badge :variant="$sale->isReturned() ? 'danger' : 'success'">
            {{ ucfirst($sale->status) }}
        </x-ui.badge>
    </div>
@endsection

@section('content')
<div class="print:hidden mb-4 flex flex-wrap items-center gap-2">
    <x-ui.button onclick="window.print()"><x-heroicon-o-printer class="h-4 w-4" /> Print</x-ui.button>
    <a href="{{ route('sales.show', ['sale' => $sale, 'paper' => $paper === 'a4' ? '80mm' : 'a4']) }}"
       class="text-sm text-primary-700 hover:underline">
        Switch to {{ $paper === 'a4' ? '80mm thermal' : 'A4' }} layout
    </a>
    <x-ui.button variant="secondary" href="{{ route('pos.index') }}">New sale</x-ui.button>
</div>

@if (auth()->user()->isAdmin())
    <x-ui.card class="print:hidden mb-4">
        @if ($sale->isReturned())
            <p class="text-sm text-slate-600">
                Returned by {{ $sale->returnedBy?->name }} on {{ $sale->returned_at?->format('d M Y, h:i A') }}
                — {{ $sale->return_reason }}
            </p>
        @else
            <form x-validate method="POST" action="{{ route('sales.return', $sale) }}" class="flex flex-wrap items-end gap-3"
                  data-confirm="Return this sale? All items will be restocked.">
                @csrf
                <div class="min-w-64 flex-1">
                    <x-ui.input label="Return reason" name="return_reason" required placeholder="e.g. defective item" />
                </div>
                <x-ui.button type="submit" variant="danger">Return Sale</x-ui.button>
            </form>
        @endif
    </x-ui.card>
@endif

@if ($paper === 'a4')
    {{-- ================= A4 invoice ================= --}}
    <div class="mx-auto max-w-3xl rounded-xl border border-slate-200 bg-white p-10 shadow-sm print:rounded-none print:border-0 print:shadow-none">
        <div class="flex items-start justify-between border-b-2 border-slate-800 pb-6">
            <div>
                <h2 class="text-2xl font-bold text-slate-900">{{ $store->store_name }}</h2>
                @if ($store->store_address)<p class="text-sm text-slate-600">{{ $store->store_address }}</p>@endif
                @if ($store->store_phone)<p class="text-sm text-slate-600">{{ $store->store_phone }}</p>@endif
            </div>
            <div class="text-right text-sm">
                <p class="text-lg font-bold">INVOICE</p>
                <p class="font-medium text-primary-700">{{ $sale->invoice_no }}</p>
                <p class="text-slate-600">{{ $sale->created_at->format('d M Y, h:i A') }}</p>
            </div>
        </div>
        <div class="mt-4 grid grid-cols-2 gap-4 text-sm">
            <div><span class="text-slate-500">Customer:</span> <span class="font-medium">{{ $sale->customer->name }}</span></div>
            <div class="text-right"><span class="text-slate-500">Cashier:</span> <span class="font-medium">{{ $sale->user->name }}</span></div>
        </div>
        <table class="mt-6 w-full text-sm">
            <thead>
                <tr class="border-b border-slate-300 text-left">
                    <th class="py-2">Item</th>
                    <th class="py-2 text-right">Qty</th>
                    <th class="py-2 text-right">Price</th>
                    <th class="py-2 text-right">Amount</th>
                </tr>
            </thead>
            <tbody>
                @foreach ($sale->items as $item)
                    <tr class="border-b border-slate-100">
                        <td class="py-2.5">{{ $item->product->name }}</td>
                        <td class="py-2.5 text-right tabular-nums">{{ $item->quantity }}</td>
                        <td class="py-2.5 text-right tabular-nums">{{ money($item->unit_price) }}</td>
                        <td class="py-2.5 text-right tabular-nums">{{ money($item->subtotal) }}</td>
                    </tr>
                @endforeach
            </tbody>
        </table>
        <div class="mt-4 flex justify-end">
            <dl class="w-64 space-y-1.5 text-sm">
                <div class="flex justify-between"><dt class="text-slate-500">Subtotal</dt><dd class="tabular-nums">{{ money($sale->subtotal) }}</dd></div>
                @if ($sale->discount_amount > 0)
                    <div class="flex justify-between"><dt class="text-slate-500">Discount</dt><dd class="tabular-nums">−{{ money($sale->discount_amount) }}</dd></div>
                @endif
                @if ($sale->tax_amount > 0)
                    <div class="flex justify-between"><dt class="text-slate-500">Tax</dt><dd class="tabular-nums">{{ money($sale->tax_amount) }}</dd></div>
                @endif
                <div class="flex justify-between border-t border-slate-300 pt-1.5 text-base font-bold"><dt>Total</dt><dd class="tabular-nums">{{ money($sale->grand_total) }}</dd></div>
                <div class="flex justify-between"><dt class="text-slate-500">Paid via</dt><dd class="capitalize">{{ $sale->payment_method }}</dd></div>
                @if ($sale->amount_tendered)
                    <div class="flex justify-between"><dt class="text-slate-500">Received</dt><dd class="tabular-nums">{{ money($sale->amount_tendered) }}</dd></div>
                    <div class="flex justify-between"><dt class="text-slate-500">Change</dt><dd class="tabular-nums">{{ money($sale->change_due) }}</dd></div>
                @endif
            </dl>
        </div>
        @if ($store->receipt_footer)
            <p class="mt-10 border-t border-slate-200 pt-4 text-center text-sm text-slate-500">{{ $store->receipt_footer }}</p>
        @endif
    </div>
@else
    {{-- ================= 80mm thermal ================= --}}
    <div class="thermal mx-auto w-[300px] bg-white p-3 font-mono text-[11px] leading-snug shadow-sm print:shadow-none">
        <div class="text-center">
            <p class="text-sm font-bold uppercase">{{ $store->store_name }}</p>
            @if ($store->store_address)<p>{{ $store->store_address }}</p>@endif
            @if ($store->store_phone)<p>{{ $store->store_phone }}</p>@endif
        </div>
        <div class="my-2 border-t border-dashed border-slate-400"></div>
        <div class="flex justify-between"><span>{{ $sale->invoice_no }}</span><span>{{ $sale->created_at->format('d/m/y h:i A') }}</span></div>
        <div class="flex justify-between"><span>Cashier: {{ $sale->user->name }}</span><span>{{ $sale->customer->name }}</span></div>
        <div class="my-2 border-t border-dashed border-slate-400"></div>
        <table class="w-full">
            @foreach ($sale->items as $item)
                <tr>
                    <td colspan="3" class="pt-1">{{ $item->product->name }}</td>
                </tr>
                <tr class="text-slate-700">
                    <td class="w-1/3">&nbsp;&nbsp;{{ $item->quantity }} x {{ number_format($item->unit_price, 2) }}</td>
                    <td class="w-1/3"></td>
                    <td class="w-1/3 text-right">{{ number_format($item->subtotal, 2) }}</td>
                </tr>
            @endforeach
        </table>
        <div class="my-2 border-t border-dashed border-slate-400"></div>
        <div class="flex justify-between"><span>Subtotal</span><span>{{ number_format($sale->subtotal, 2) }}</span></div>
        @if ($sale->discount_amount > 0)
            <div class="flex justify-between"><span>Discount</span><span>-{{ number_format($sale->discount_amount, 2) }}</span></div>
        @endif
        @if ($sale->tax_amount > 0)
            <div class="flex justify-between"><span>Tax</span><span>{{ number_format($sale->tax_amount, 2) }}</span></div>
        @endif
        <div class="flex justify-between text-sm font-bold"><span>TOTAL</span><span>{{ $store->currency_symbol }} {{ number_format($sale->grand_total, 2) }}</span></div>
        <div class="flex justify-between"><span>Received ({{ ucfirst($sale->payment_method) }})</span>
            @if ($sale->amount_tendered)<span>{{ number_format($sale->amount_tendered, 2) }}</span>@endif</div>
        @if ($sale->change_due)
            <div class="flex justify-between"><span>Change</span><span>{{ number_format($sale->change_due, 2) }}</span></div>
        @endif
        <div class="my-2 border-t border-dashed border-slate-400"></div>
        @if ($sale->isReturned())<p class="text-center font-bold">** RETURNED **</p>@endif
        @if ($store->receipt_footer)<p class="text-center">{{ $store->receipt_footer }}</p>@endif
    </div>

    <style>
        @media print {
            @page { size: 80mm auto; margin: 0; }
            .thermal { width: 80mm !important; max-width: 80mm !important; padding: 4mm !important; }
        }
    </style>
@endif
@endsection
