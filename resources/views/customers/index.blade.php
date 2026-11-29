@extends('layouts.app')

@section('title', 'Customers')

@section('header')
    <x-ui.breadcrumbs :items="[['label' => 'Customers']]" />
    <h1 class="mt-1 text-lg font-semibold text-slate-900">Customers</h1>
@endsection

@section('content')
<x-ui.card :padding="false">
    <div class="flex flex-col gap-3 border-b border-slate-200 p-4 sm:flex-row sm:items-center sm:justify-between">
        <form x-validate method="GET" class="flex flex-1 items-center gap-2">
            <input type="search" name="search" value="{{ reqstr('search') }}"
                   placeholder="Search name or phone…"
                   class="w-full max-w-xs rounded-lg border border-slate-300 px-3 py-2 text-sm shadow-sm focus:border-primary-500 focus:outline-none focus:ring-2 focus:ring-primary-500/20">
            <x-ui.button type="submit" variant="secondary">Search</x-ui.button>
        </form>
        <x-ui.button href="{{ route('customers.create') }}">
            <x-heroicon-o-plus class="h-4 w-4" /> Add Customer
        </x-ui.button>
    </div>

    @if ($customers->isEmpty())
        <x-ui.empty-state icon="o-users" title="No customers found"
            message="Walk-in is the default; add named customers for credit/history tracking.">
            <x-ui.button href="{{ route('customers.create') }}" size="sm">Add customer</x-ui.button>
        </x-ui.empty-state>
    @else
        <x-ui.table class="rounded-none border-0 shadow-none">
            <x-slot:head>
                <x-ui.th>Name</x-ui.th>
                <x-ui.th>Phone</x-ui.th>
                <x-ui.th>Email</x-ui.th>
                <x-ui.th align="right">Total Spent</x-ui.th>
                <x-ui.th align="right">Actions</x-ui.th>
            </x-slot:head>

            @foreach ($customers as $customer)
                <tr class="hover:bg-slate-50">
                    <x-ui.td>
                        <a href="{{ route('customers.show', $customer) }}" class="font-medium text-primary-700 hover:underline">
                            {{ $customer->name }}
                        </a>
                    </x-ui.td>
                    <x-ui.td numeric>{{ $customer->phone }}</x-ui.td>
                    <x-ui.td>{{ $customer->email ?? '—' }}</x-ui.td>
                    <x-ui.td align="right" numeric>{{ money($customer->spent_sum ?? 0) }}</x-ui.td>
                    <x-ui.td align="right">
                        <div class="flex items-center justify-end gap-1">
                            <x-ui.button variant="ghost" size="sm" href="{{ route('customers.edit', $customer) }}">
                                <x-heroicon-o-pencil-square class="h-4 w-4" />
                            </x-ui.button>
                            @if (! $customer->isWalkIn())
                                <form x-validate method="POST" action="{{ route('customers.destroy', $customer) }}"
                                      data-confirm="Delete customer &quot;{{ $customer->name }}&quot;?">
                                    @csrf @method('DELETE')
                                    <x-ui.button type="submit" variant="ghost" size="sm" class="text-danger-600">
                                        <x-heroicon-o-trash class="h-4 w-4" />
                                    </x-ui.button>
                                </form>
                            @endif
                        </div>
                    </x-ui.td>
                </tr>
            @endforeach
        </x-ui.table>

        <div class="border-t border-slate-200 p-4">{{ $customers->links() }}</div>
    @endif
</x-ui.card>
@endsection
