@extends('layouts.app')

@section('title', 'Edit Product')

@section('header')
    <x-ui.breadcrumbs :items="[['label' => 'Products', 'href' => route('products.index')], ['label' => 'Edit']]" />
    <h1 class="mt-1 text-lg font-semibold text-slate-900">Edit Product — {{ $product->name }}</h1>
@endsection

@section('content')
<x-ui.card>
    <form x-validate method="POST" action="{{ route('products.update', $product) }}" enctype="multipart/form-data">
        @csrf @method('PUT')
        @include('products._form')
        <div class="mt-6 flex justify-end gap-2">
            <x-ui.button variant="secondary" href="{{ route('products.index') }}">Cancel</x-ui.button>
            <x-ui.button type="submit" loading="Saving…">Save Changes</x-ui.button>
        </div>
    </form>
</x-ui.card>
@endsection
