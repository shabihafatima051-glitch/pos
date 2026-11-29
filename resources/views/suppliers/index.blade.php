@extends('layouts.app')

@section('title', 'Suppliers')

@section('header')
    <x-ui.breadcrumbs :items="[['label' => 'Suppliers']]" />
    <h1 class="mt-1 text-lg font-semibold text-slate-900">Suppliers</h1>
@endsection

@section('content')
<x-ui.card :padding="false">
    <div class="flex flex-col gap-3 border-b border-slate-200 p-4 sm:flex-row sm:items-center sm:justify-between">
        <form x-validate method="GET" class="flex flex-1 items-center gap-2">
            <input type="search" name="search" value="{{ reqstr('search') }}"
                   placeholder="Search name, company or phone…"
                   class="w-full max-w-xs rounded-lg border border-slate-300 px-3 py-2 text-sm shadow-sm focus:border-primary-500 focus:outline-none focus:ring-2 focus:ring-primary-500/20">
            <x-ui.button type="submit" variant="secondary">Search</x-ui.button>
        </form>
        <x-ui.button href="{{ route('suppliers.create') }}">
            <x-heroicon-o-plus class="h-4 w-4" /> Add Supplier
        </x-ui.button>
    </div>

    @if ($suppliers->isEmpty())
        <x-ui.empty-state icon="o-building-office-2" title="No suppliers"
            message="Add the companies you buy stock from.">
            <x-ui.button href="{{ route('suppliers.create') }}" size="sm">Add your first supplier</x-ui.button>
        </x-ui.empty-state>
    @else
        <x-ui.table class="rounded-none border-0 shadow-none">
            <x-slot:head>
                <x-ui.th>Supplier</x-ui.th>
                <x-ui.th>Company</x-ui.th>
                <x-ui.th>Phone</x-ui.th>
                <x-ui.th align="right">Balance</x-ui.th>
                <x-ui.th>Status</x-ui.th>
                <x-ui.th align="right">Actions</x-ui.th>
            </x-slot:head>

            @foreach ($suppliers as $supplier)
                @php $balance = (float) $supplier->purchased_sum - (float) $supplier->paid_sum; @endphp
                <tr class="hover:bg-slate-50">
                    <x-ui.td>
                        <a href="{{ route('suppliers.show', $supplier) }}" class="font-medium text-primary-700 hover:underline">
                            {{ $supplier->name }}
                        </a>
                    </x-ui.td>
                    <x-ui.td>{{ $supplier->company ?? '—' }}</x-ui.td>
                    <x-ui.td numeric>{{ $supplier->phone }}</x-ui.td>
                    <x-ui.td align="right" numeric>
                        <x-ui.badge :variant="$balance > 0 ? 'warning' : 'success'">
                            {{ money(abs($balance)) }}
                        </x-ui.badge>
                    </x-ui.td>
                    <x-ui.td>
                        <x-ui.badge :variant="$supplier->is_active ? 'success' : 'danger'">
                            {{ $supplier->is_active ? 'Active' : 'Inactive' }}
                        </x-ui.badge>
                    </x-ui.td>
                    <x-ui.td align="right">
                        <div class="flex items-center justify-end gap-1">
                            <x-ui.button variant="ghost" size="sm" href="{{ route('suppliers.edit', $supplier) }}">
                                <x-heroicon-o-pencil-square class="h-4 w-4" />
                            </x-ui.button>
                            <form x-validate method="POST" action="{{ route('suppliers.destroy', $supplier) }}"
                                  data-confirm="Delete supplier &quot;{{ $supplier->name }}&quot;? Suppliers with purchases cannot be deleted.">
                                @csrf @method('DELETE')
                                <x-ui.button type="submit" variant="ghost" size="sm" class="text-danger-600">
                                    <x-heroicon-o-trash class="h-4 w-4" />
                                </x-ui.button>
                            </form>
                        </div>
                    </x-ui.td>
                </tr>
            @endforeach
        </x-ui.table>

        <div class="border-t border-slate-200 p-4">{{ $suppliers->links() }}</div>
    @endif
</x-ui.card>
@endsection
