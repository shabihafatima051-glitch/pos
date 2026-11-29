@extends('layouts.app')

@section('title', 'Categories')

@section('header')
    <x-ui.breadcrumbs :items="[['label' => 'Categories']]" />
    <h1 class="mt-1 text-lg font-semibold text-slate-900">Categories</h1>
@endsection

@section('content')
<x-ui.card :padding="false">
    <div class="flex flex-col gap-3 border-b border-slate-200 p-4 sm:flex-row sm:items-center sm:justify-between">
        <form x-validate method="GET" class="flex flex-1 items-center gap-2">
            <input type="search" name="search" value="{{ reqstr('search') }}"
                   placeholder="Search categories…"
                   class="w-full max-w-xs rounded-lg border border-slate-300 px-3 py-2 text-sm shadow-sm focus:border-primary-500 focus:outline-none focus:ring-2 focus:ring-primary-500/20">
            <x-ui.button type="submit" variant="secondary">Search</x-ui.button>
        </form>
        <x-ui.button href="{{ route('categories.create') }}">
            <x-heroicon-o-plus class="h-4 w-4" /> Add Category
        </x-ui.button>
    </div>

    @if ($categories->isEmpty())
        <x-ui.empty-state icon="o-tag" title="No categories"
            message="Group your products into categories like Grocery or Beverages.">
            <x-ui.button href="{{ route('categories.create') }}" size="sm">Add your first category</x-ui.button>
        </x-ui.empty-state>
    @else
        <x-ui.table class="rounded-none border-0 shadow-none">
            <x-slot:head>
                <x-ui.th>Name</x-ui.th>
                <x-ui.th>Description</x-ui.th>
                <x-ui.th align="right">Products</x-ui.th>
                <x-ui.th>Status</x-ui.th>
                <x-ui.th align="right">Actions</x-ui.th>
            </x-slot:head>

            @foreach ($categories as $category)
                <tr class="hover:bg-slate-50">
                    <x-ui.td><span class="font-medium text-slate-900">{{ $category->name }}</span></x-ui.td>
                    <x-ui.td class="max-w-xs truncate">{{ $category->description ?? '—' }}</x-ui.td>
                    <x-ui.td align="right" numeric>{{ $category->products_count }}</x-ui.td>
                    <x-ui.td>
                        <x-ui.badge :variant="$category->is_active ? 'success' : 'danger'">
                            {{ $category->is_active ? 'Active' : 'Inactive' }}
                        </x-ui.badge>
                    </x-ui.td>
                    <x-ui.td align="right">
                        <div class="flex items-center justify-end gap-1">
                            <x-ui.button variant="ghost" size="sm" href="{{ route('categories.edit', $category) }}">
                                <x-heroicon-o-pencil-square class="h-4 w-4" />
                            </x-ui.button>
                            <form x-validate method="POST" action="{{ route('categories.destroy', $category) }}"
                                  data-confirm="Delete category &quot;{{ $category->name }}&quot;?">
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

        <div class="border-t border-slate-200 p-4">{{ $categories->links() }}</div>
    @endif
</x-ui.card>
@endsection
