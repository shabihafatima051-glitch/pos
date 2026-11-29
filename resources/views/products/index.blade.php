@extends('layouts.app')

@section('title', 'Products')

@section('header')
    <x-ui.breadcrumbs :items="[['label' => 'Products']]" />
    <h1 class="mt-1 text-lg font-semibold text-slate-900">Products</h1>
@endsection

@section('content')
@php $admin = auth()->user()->isAdmin(); @endphp

<x-ui.card :padding="false">
    <div class="flex flex-col gap-3 border-b border-slate-200 p-4 xl:flex-row xl:items-center xl:justify-between">
        <form x-validate method="GET" class="flex flex-1 flex-wrap items-center gap-2">
            <input type="search" name="search" value="{{ reqstr('search') }}"
                   placeholder="Search name, SKU or barcode…"
                   class="w-full max-w-xs rounded-lg border border-slate-300 px-3 py-2 text-sm shadow-sm focus:border-primary-500 focus:outline-none focus:ring-2 focus:ring-primary-500/20">
            <select name="category_id" class="rounded-lg border border-slate-300 px-3 py-2 text-sm shadow-sm focus:border-primary-500 focus:outline-none focus:ring-2 focus:ring-primary-500/20">
                <option value="">All categories</option>
                @foreach ($categories as $id => $name)
                    <option value="{{ $id }}" @selected((string) $id === request('category_id'))>{{ $name }}</option>
                @endforeach
            </select>
            <select name="stock" class="rounded-lg border border-slate-300 px-3 py-2 text-sm shadow-sm focus:border-primary-500 focus:outline-none focus:ring-2 focus:ring-primary-500/20">
                <option value="">All stock</option>
                <option value="low" @selected(request('stock') === 'low')>Low stock</option>
                <option value="out" @selected(request('stock') === 'out')>Out of stock</option>
            </select>
            <x-ui.button type="submit" variant="secondary">Filter</x-ui.button>
        </form>
        @if ($admin)
            <x-ui.button href="{{ route('products.create') }}">
                <x-heroicon-o-plus class="h-4 w-4" /> Add Product
            </x-ui.button>
        @endif
    </div>

    @if ($products->isEmpty())
        <x-ui.empty-state icon="o-cube" title="No products found"
            message="Try different filters, or add a new product.">
            @if ($admin)
                <x-ui.button href="{{ route('products.create') }}" size="sm">Add your first product</x-ui.button>
            @endif
        </x-ui.empty-state>
    @else
        <x-ui.table class="rounded-none border-0 shadow-none">
            <x-slot:head>
                <x-ui.th>Product</x-ui.th>
                <x-ui.th>Category</x-ui.th>
                <x-ui.th align="right">Stock</x-ui.th>
                @if ($admin)<x-ui.th align="right">Cost</x-ui.th>@endif
                <x-ui.th align="right">Price</x-ui.th>
                <x-ui.th>Status</x-ui.th>
                <x-ui.th align="right">Actions</x-ui.th>
            </x-slot:head>

            @foreach ($products as $product)
                <tr class="hover:bg-slate-50">
                    <x-ui.td>
                        <div class="flex items-center gap-3">
                            @if ($product->image)
                                <img src="{{ Storage::url($product->image) }}" alt=""
                                     class="h-10 w-10 shrink-0 rounded-lg border border-slate-200 object-cover">
                            @else
                                <div class="flex h-10 w-10 shrink-0 items-center justify-center rounded-lg bg-slate-100">
                                    <x-heroicon-o-photo class="h-5 w-5 text-slate-400" />
                                </div>
                            @endif
                            <div>
                                <a href="{{ route('products.show', $product) }}"
                                   class="font-medium text-primary-700 hover:underline">{{ $product->name }}</a>
                                <p class="text-xs text-slate-500">SKU {{ $product->sku }}</p>
                            </div>
                        </div>
                    </x-ui.td>
                    <x-ui.td>{{ $product->category->name }}</x-ui.td>
                    <x-ui.td align="right" numeric>
                        <div class="flex items-center justify-end gap-2">
                            <span class="font-medium">{{ $product->stock_quantity }}</span>
                            <span class="text-xs text-slate-500">{{ $product->unit }}</span>
                            @if ($product->isOutOfStock())
                                <x-ui.badge variant="danger">Out</x-ui.badge>
                            @elseif ($product->isLowStock())
                                <x-ui.badge variant="warning">Low</x-ui.badge>
                            @endif
                        </div>
                    </x-ui.td>
                    @if ($admin)<x-ui.td align="right" numeric>{{ money($product->purchase_price) }}</x-ui.td>@endif
                    <x-ui.td align="right" numeric class="font-medium">{{ money($product->sale_price) }}</x-ui.td>
                    <x-ui.td>
                        <x-ui.badge :variant="$product->is_active ? 'success' : 'danger'">
                            {{ $product->is_active ? 'Active' : 'Inactive' }}
                        </x-ui.badge>
                    </x-ui.td>
                    <x-ui.td align="right">
                        <div class="flex items-center justify-end gap-1">
                            @if ($admin)
                                <x-ui.button variant="ghost" size="sm" href="{{ route('products.edit', $product) }}">
                                    <x-heroicon-o-pencil-square class="h-4 w-4" />
                                </x-ui.button>
                                <form x-validate method="POST" action="{{ route('products.destroy', $product) }}"
                                      data-confirm="Delete &quot;{{ $product->name }}&quot;? Products with sales/purchases cannot be deleted.">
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

        <div class="border-t border-slate-200 p-4">{{ $products->links() }}</div>
    @endif
</x-ui.card>
@endsection
