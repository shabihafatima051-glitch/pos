@extends('layouts.app')

@section('title', 'Held Sales')

@section('header')
    <x-ui.breadcrumbs :items="[['label' => 'Held Sales']]" />
    <h1 class="mt-1 text-lg font-semibold text-slate-900">Held Sales</h1>
@endsection

@section('content')
<x-ui.card :padding="false">
    @if ($held->isEmpty())
        <x-ui.empty-state icon="o-pause-circle" title="No held sales"
            message="Parked carts appear here. Use the Hold button on the POS screen.">
            <x-ui.button href="{{ route('pos.index') }}" size="sm">Go to POS</x-ui.button>
        </x-ui.empty-state>
    @else
        <x-ui.table class="rounded-none border-0 shadow-none">
            <x-slot:head>
                <x-ui.th>Reference</x-ui.th>
                <x-ui.th>Held by</x-ui.th>
                <x-ui.th>Time</x-ui.th>
                <x-ui.th align="center">Items</x-ui.th>
                <x-ui.th>Status</x-ui.th>
                <x-ui.th align="right">Actions</x-ui.th>
            </x-slot:head>
            @foreach ($held as $hold)
                @php $stale = $hold->created_at->lt(now()->subDay()); @endphp
                <tr class="hover:bg-slate-50">
                    <x-ui.td class="font-medium">{{ $hold->reference ?: '—' }}</x-ui.td>
                    <x-ui.td>{{ $hold->user->name }}</x-ui.td>
                    <x-ui.td>{{ $hold->created_at->diffForHumans() }}</x-ui.td>
                    <x-ui.td align="center">{{ count($hold->payload['items'] ?? []) }}</x-ui.td>
                    <x-ui.td>
                        @if ($stale)
                            <x-ui.badge variant="warning">Expired 24h+</x-ui.badge>
                        @else
                            <x-ui.badge variant="slate">Held</x-ui.badge>
                        @endif
                    </x-ui.td>
                    <x-ui.td align="right">
                        <div class="flex items-center justify-end gap-1">
                            <x-ui.button size="sm" href="{{ route('pos.index', ['held' => $hold->id]) }}">Resume</x-ui.button>
                            <form x-validate method="POST" action="{{ route('held-sales.destroy', $hold) }}"
                                  data-confirm="Discard this held sale?">
                                @csrf @method('DELETE')
                                <x-ui.button type="submit" variant="ghost" size="sm" class="text-danger-600">Discard</x-ui.button>
                            </form>
                        </div>
                    </x-ui.td>
                </tr>
            @endforeach
        </x-ui.table>
        <div class="border-t border-slate-200 p-4">{{ $held->links() }}</div>
    @endif
</x-ui.card>
@endsection
