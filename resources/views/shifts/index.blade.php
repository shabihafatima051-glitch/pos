@extends('layouts.app')

@section('title', 'Shifts')

@section('header')
    <x-ui.breadcrumbs :items="[['label' => 'Shifts']]" />
    <h1 class="mt-1 text-lg font-semibold text-slate-900">Shifts</h1>
@endsection

@section('content')
@if (! $openShift)
    <x-ui.card class="mb-4 border-l-4 border-l-warning-500">
        <form x-validate method="POST" action="{{ route('shifts.store') }}" class="flex flex-wrap items-end gap-3">
            @csrf
            <div class="min-w-48 flex-1">
                <x-ui.input label="Opening cash in drawer" name="opening_cash" type="number" required
                    step="0.01" min="0" max="999999.99" value="0"  />
            </div>
            <x-ui.button type="submit"><x-heroicon-o-play class="h-4 w-4" /> Open Shift</x-ui.button>
        </form>
    </x-ui.card>
@else
    <x-ui.card class="mb-4 flex flex-wrap items-center justify-between gap-3 border-l-4 border-l-success-500">
        <div class="text-sm">
            <span class="font-medium text-slate-900">Shift open</span>
            <span class="text-slate-500">since {{ $openShift->opened_at->format('h:i A') }} ·
                float {{ money($openShift->opening_cash) }} ·
                expected {{ money($openShift->expectedCash()) }}</span>
        </div>
        <x-ui.button variant="secondary" href="{{ route('shifts.show', $openShift) }}">View / Close</x-ui.button>
    </x-ui.card>
@endif

<x-ui.card :padding="false">
    @if ($shifts->isEmpty())
        <x-ui.empty-state icon="o-clock" title="No shifts yet" message="Open a shift to start tracking drawer cash." />
    @else
        <x-ui.table class="rounded-none border-0 shadow-none">
            <x-slot:head>
                <x-ui.th>Cashier</x-ui.th>
                <x-ui.th>Opened</x-ui.th>
                <x-ui.th>Closed</x-ui.th>
                <x-ui.th align="right">Opening</x-ui.th>
                <x-ui.th align="right">Expected</x-ui.th>
                <x-ui.th align="right">Counted</x-ui.th>
                <x-ui.th align="right">Difference</x-ui.th>
                <x-ui.th>Status</x-ui.th>
            </x-slot:head>
            @foreach ($shifts as $shift)
                <tr class="hover:bg-slate-50">
                    <x-ui.td>
                        <a href="{{ route('shifts.show', $shift) }}" class="font-medium text-primary-700 hover:underline">{{ $shift->user->name }}</a>
                    </x-ui.td>
                    <x-ui.td>{{ $shift->opened_at->format('d M, h:i A') }}</x-ui.td>
                    <x-ui.td>{{ $shift->closed_at?->format('d M, h:i A') ?? '—' }}</x-ui.td>
                    <x-ui.td align="right" numeric>{{ money($shift->opening_cash) }}</x-ui.td>
                    <x-ui.td align="right" numeric>{{ $shift->expected_cash !== null ? money($shift->expected_cash) : '—' }}</x-ui.td>
                    <x-ui.td align="right" numeric>{{ $shift->counted_cash !== null ? money($shift->counted_cash) : '—' }}</x-ui.td>
                    <x-ui.td align="right" numeric>
                        @if ($shift->difference !== null)
                            <span @class(['font-medium', 'text-danger-600' => $shift->difference < 0, 'text-success-700' => $shift->difference > 0])>
                                {{ $shift->difference > 0 ? '+' : '' }}{{ number_format($shift->difference, 2) }}
                            </span>
                        @else — @endif
                    </x-ui.td>
                    <x-ui.td>
                        <x-ui.badge :variant="$shift->isOpen() ? 'success' : 'slate'">{{ ucfirst($shift->status) }}</x-ui.badge>
                    </x-ui.td>
                </tr>
            @endforeach
        </x-ui.table>
        <div class="border-t border-slate-200 p-4">{{ $shifts->links() }}</div>
    @endif
</x-ui.card>
@endsection
