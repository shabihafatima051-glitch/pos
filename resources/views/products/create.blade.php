@extends('layouts.app')

@section('title', 'Add Product')

@section('header')
    <x-ui.breadcrumbs :items="[['label' => 'Products', 'href' => route('products.index')], ['label' => 'Add']]" />
    <h1 class="mt-1 text-lg font-semibold text-slate-900">Add Product</h1>
@endsection

@section('content')
<x-ui.card>
    <form x-validate method="POST" action="{{ route('products.store') }}" enctype="multipart/form-data">
        @csrf
        @include('products._form', ['product' => null])
        <div class="mt-6 flex justify-end gap-2">
            <x-ui.button variant="secondary" href="{{ route('products.index') }}">Cancel</x-ui.button>
            <x-ui.button type="submit" loading="Saving…">Create Product</x-ui.button>
        </div>
    </form>
</x-ui.card>
@endsection
