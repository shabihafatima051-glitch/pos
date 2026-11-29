@extends('layouts.app')

@section('title', 'Shift #'.$shift->id)

@section('header')
    <x-ui.breadcrumbs :items="[['label' => 'Shifts', 'href' => route('shifts.index')], ['label' => '#'.$shift->id]]" />
    <div class="mt-1 flex items-center gap-3">
        <h1 class="text-lg font-semibold text-slate-900">{{ $shift->user->name }}'s shift</h1>
        <x-ui.badge :variant="$shift->isOpen() ? 'success' : 'slate'">{{ ucfirst($shift->status) }}</x-ui.badge>
    </div>
@endsection

@section('content')
<div class="grid gap-4 lg:grid-cols-3">
    <div class="space-y-4">
        <x-ui.card title="Drawer summary">
            <dl class="space-y-2.5 text-sm">
                <div class="flex justify-between"><dt class="text-slate-500">Opened</dt><dd>{{ $shift->opened_at->format('d M Y, h:i A') }}</dd></div>
                @if ($shift->closed_at)
                    <div class="flex justify-between"><dt class="text-slate-500">Closed</dt><dd>{{ $shift->closed_at->format('d M Y, h:i A') }}</dd></div>
                @endif
                <div class="flex justify-between"><dt class="text-slate-500">Opening float</dt><dd class="tabular-nums">{{ money($shift->opening_cash) }}</dd></div>
                <div class="flex justify-between"><dt class="text-slate-500">Expected cash</dt><dd class="font-semibold tabular-nums">{{ money($shift->isOpen() ? $shift->expectedCash() : $shift->expected_cash) }}</dd></div>
                @if ($shift->counted_cash !== null)
                    <div class="flex justify-between"><dt class="text-slate-500">Counted</dt><dd class="tabular-nums">{{ money($shift->counted_cash) }}</dd></div>
                    <div class="flex justify-between border-t border-slate-100 pt-2.5 font-semibold">
                        <dt>Difference</dt>
                        <dd @class(['tabular-nums', 'text-danger-600' => $shift->difference < 0, 'text-success-700' => $shift->difference > 0])>
                            {{ $shift->difference > 0 ? '+' : '' }}{{ number_format($shift->difference, 2) }}
                            {{ $shift->difference < 0 ? '(short)' : ($shift->difference > 0 ? '(over)' : '(exact)') }}
                        </dd>
                    </div>
                @endif
                @if ($shift->closing_note)
                    <div class="border-t border-slate-100 pt-2.5 text-slate-600">{{ $shift->closing_note }}</div>
                @endif
            </dl>
        </x-ui.card>

        @if ($shift->isOpen())
            <x-ui.card title="Close shift">
                <form x-validate method="POST" action="{{ route('shifts.close', $shift) }}" class="space-y-4">
                    @csrf
                    <x-ui.input label="Counted cash in drawer" name="counted_cash" type="number" required
                        step="0.01" min="0" :hint="'Expected: '.money($shift->expectedCash())" />
                    <x-ui.input label="Closing note" name="closing_note" placeholder="Optional"  maxlength="255" />
                    <x-ui.button type="submit" variant="danger" class="w-full">Close Shift</x-ui.button>
                </form>
            </x-ui.card>
        @endif
    </div>

    <x-ui.card class="lg:col-span-2" title="Sales in this shift" :padding="false">
        @if ($sales->isEmpty())
            <x-ui.empty-state icon="o-receipt-percent" title="No sales yet" message="Sales completed during this shift appear here." />
        @else
            <x-ui.table class="rounded-none border-0 shadow-none">
                <x-slot:head>
                    <x-ui.th>Invoice</x-ui.th>
                    <x-ui.th>Time</x-ui.th>
                    <x-ui.th>Customer</x-ui.th>
                    <x-ui.th align="center">Items</x-ui.th>
                    <x-ui.th align="right">Total</x-ui.th>
                    <x-ui.th>Payment</x-ui.th>
                    <x-ui.th>Status</x-ui.th>
                </x-slot:head>
                @foreach ($sales as $sale)
                    <tr class="hover:bg-slate-50">
                        <x-ui.td><a href="{{ route('sales.show', $sale) }}" class="font-medium text-primary-700 hover:underline">{{ $sale->invoice_no }}</a></x-ui.td>
                        <x-ui.td>{{ $sale->created_at->format('h:i A') }}</x-ui.td>
                        <x-ui.td>{{ $sale->customer->name }}</x-ui.td>
                        <x-ui.td align="center">{{ $sale->items->count() }}</x-ui.td>
                        <x-ui.td align="right" numeric>{{ money($sale->grand_total) }}</x-ui.td>
                        <x-ui.td><x-ui.badge variant="slate" class="capitalize">{{ $sale->payment_method }}</x-ui.badge></x-ui.td>
                        <x-ui.td><x-ui.badge :variant="$sale->isReturned() ? 'danger' : 'success'">{{ ucfirst($sale->status) }}</x-ui.badge></x-ui.td>
                    </tr>
                @endforeach
            </x-ui.table>
            <div class="border-t border-slate-200 p-4">{{ $sales->links() }}</div>
        @endif
    </x-ui.card>
</div>
@endsection
