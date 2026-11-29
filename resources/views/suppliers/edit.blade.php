@extends('layouts.app')

@section('title', 'Edit Supplier')

@section('header')
    <x-ui.breadcrumbs :items="[['label' => 'Suppliers', 'href' => route('suppliers.index')], ['label' => 'Edit']]" />
    <h1 class="mt-1 text-lg font-semibold text-slate-900">Edit Supplier — {{ $supplier->name }}</h1>
@endsection

@section('content')
<x-ui.card>
    <form x-validate method="POST" action="{{ route('suppliers.update', $supplier) }}">
        @csrf @method('PUT')
        @include('suppliers._form')
        <div class="mt-6 flex justify-end gap-2">
            <x-ui.button variant="secondary" href="{{ route('suppliers.index') }}">Cancel</x-ui.button>
            <x-ui.button type="submit" loading="Saving…">Save Changes</x-ui.button>
        </div>
    </form>
</x-ui.card>
@endsection
