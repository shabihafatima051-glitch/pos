@extends('layouts.app')

@section('title', 'Add Supplier')

@section('header')
    <x-ui.breadcrumbs :items="[['label' => 'Suppliers', 'href' => route('suppliers.index')], ['label' => 'Add']]" />
    <h1 class="mt-1 text-lg font-semibold text-slate-900">Add Supplier</h1>
@endsection

@section('content')
<x-ui.card>
    <form x-validate method="POST" action="{{ route('suppliers.store') }}">
        @csrf
        @include('suppliers._form', ['supplier' => null])
        <div class="mt-6 flex justify-end gap-2">
            <x-ui.button variant="secondary" href="{{ route('suppliers.index') }}">Cancel</x-ui.button>
            <x-ui.button type="submit" loading="Saving…">Create Supplier</x-ui.button>
        </div>
    </form>
</x-ui.card>
@endsection
