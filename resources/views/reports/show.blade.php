@extends('layouts.app')

@section('title', $title)

@section('header')
    <x-ui.breadcrumbs :items="[['label' => 'Reports', 'href' => route('reports.index')], ['label' => $title]]" />
    <h1 class="mt-1 text-lg font-semibold text-slate-900">{{ $title }}</h1>
@endsection

@section('content')
{{-- Shared report chrome: filter + stamp + print --}}
<div class="print:hidden mb-4 flex flex-wrap items-center justify-between gap-3">
    <form method="GET" class="flex flex-wrap items-center gap-2">
        <input type="date" name="start_date" value="{{ request('start_date', $start->toDateString()) }}"
            class="rounded-lg border border-slate-300 px-3 py-2 text-sm shadow-sm focus:border-primary-500 focus:outline-none">
        <span class="text-sm text-slate-400">to</span>
        <input type="date" name="end_date" value="{{ request('end_date', $end->toDateString()) }}" max="{{ date('Y-m-d') }}"
            class="rounded-lg border border-slate-300 px-3 py-2 text-sm shadow-sm focus:border-primary-500 focus:outline-none">
        <x-ui.button type="submit" variant="secondary">Apply</x-ui.button>
    </form>
    <x-ui.button variant="secondary" onclick="window.print()"><x-heroicon-o-printer class="h-4 w-4" /> Print</x-ui.button>
</div>

<x-ui.card>
    @if ($rangeError)
        <div class="mb-4 rounded-lg border border-danger-100 bg-danger-50 p-3 text-sm text-danger-700">
            {{ $rangeError }} — showing today's data instead.
        </div>
    @endif
    <div class="mb-5 flex flex-wrap items-baseline justify-between gap-2 border-b border-slate-200 pb-4">
        <div>
            <h2 class="font-semibold text-slate-900">{{ $title }}</h2>
            <p class="text-sm text-slate-500">{{ $subtitle }}</p>
        </div>
        <p class="text-xs text-slate-400">
            {{ $start->toFormattedDateString() }} – {{ $end->toFormattedDateString() }} ·
            Generated {{ now()->format('d M Y, h:i A') }}
        </p>
    </div>

    @include('reports._'.$report)
</x-ui.card>
@endsection
