@extends('layouts.app')

@section('title', 'New Stock Adjustment')

@section('header')
    <x-ui.breadcrumbs :items="[['label' => 'Stock Adjustments', 'href' => route('stock-adjustments.index')], ['label' => 'New']]" />
    <h1 class="mt-1 text-lg font-semibold text-slate-900">New Stock Adjustment</h1>
@endsection

@section('content')
<x-ui.card class="max-w-2xl">
    @if ($errors->any())
        <div class="mb-5 rounded-lg border border-danger-100 bg-danger-50 p-3.5">
            <ul class="list-inside list-disc space-y-0.5 text-sm text-danger-700">
                @foreach ($errors->all() as $error)<li>{{ $error }}</li>@endforeach
            </ul>
        </div>
    @endif
    <form method="POST" action="{{ route('stock-adjustments.store') }}" class="space-y-5">
        @csrf

        <x-ui.select label="Product" name="product_id" required
            :options="$products" :value="$selected" placeholder="Select product" />

        <div>
            <label class="mb-1.5 block text-sm font-medium text-slate-700">Adjustment type <span class="text-danger-600">*</span></label>
            <div class="flex gap-3">
                <label class="flex flex-1 cursor-pointer items-center gap-2 rounded-lg border border-slate-300 px-4 py-2.5 text-sm has-[:checked]:border-success-600 has-[:checked]:bg-success-50">
                    <input type="radio" name="type" value="add" @checked(old('type', 'add') === 'add') class="text-success-600 focus:ring-success-500">
                    <span class="font-medium text-success-700">+ Add stock</span>
                </label>
                <label class="flex flex-1 cursor-pointer items-center gap-2 rounded-lg border border-slate-300 px-4 py-2.5 text-sm has-[:checked]:border-danger-600 has-[:checked]:bg-danger-50">
                    <input type="radio" name="type" value="subtract" @checked(old('type') === 'subtract') class="text-danger-600 focus:ring-danger-500">
                    <span class="font-medium text-danger-700">− Subtract stock</span>
                </label>
            </div>
            @error('type')<p class="mt-1.5 text-sm text-danger-600">{{ $message }}</p>@enderror
        </div>

        <x-ui.input label="Quantity" name="quantity" type="number" required
            :value="1" step="1" min="1" />

        <x-ui.input label="Reason" name="reason" required
            placeholder="e.g. Damaged in transit" hint="3–255 characters" />

        <div class="flex justify-end gap-2">
            <x-ui.button variant="secondary" href="{{ route('stock-adjustments.index') }}">Cancel</x-ui.button>
            <x-ui.button type="submit" loading="Adjusting…">Apply Adjustment</x-ui.button>
        </div>
    </form>
</x-ui.card>
@endsection
