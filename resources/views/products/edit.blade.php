@extends('layouts.app')

@section('title', 'Edit Product')

@section('header')
    <x-ui.breadcrumbs :items="[['label' => 'Products', 'href' => route('products.index')], ['label' => 'Edit']]" />
    <h1 class="mt-1 text-lg font-semibold text-slate-900">Edit Product — {{ $product->name }}</h1>
@endsection

@section('content')
<x-ui.card class="max-w-3xl">
    @if ($errors->any())
        <div class="mb-5 rounded-lg border border-danger-100 bg-danger-50 p-3.5">
            <ul class="list-inside list-disc space-y-0.5 text-sm text-danger-700">
                @foreach ($errors->all() as $error)<li>{{ $error }}</li>@endforeach
            </ul>
        </div>
    @endif
    <form method="POST" action="{{ route('products.update', $product) }}" enctype="multipart/form-data">
        @csrf @method('PUT')
        @include('products._form')
        <div class="mt-6 flex justify-end gap-2">
            <x-ui.button variant="secondary" href="{{ route('products.index') }}">Cancel</x-ui.button>
            <x-ui.button type="submit" loading="Saving…">Save Changes</x-ui.button>
        </div>
    </form>
</x-ui.card>
@endsection
