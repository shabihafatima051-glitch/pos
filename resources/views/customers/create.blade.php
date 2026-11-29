@extends('layouts.app')

@section('title', 'Add Customer')

@section('header')
    <x-ui.breadcrumbs :items="[['label' => 'Customers', 'href' => route('customers.index')], ['label' => 'Add']]" />
    <h1 class="mt-1 text-lg font-semibold text-slate-900">Add Customer</h1>
@endsection

@section('content')
<x-ui.card>
    <form x-validate method="POST" action="{{ route('customers.store') }}">
        @csrf
        @include('customers._form', ['customer' => null])
        <div class="mt-6 flex justify-end gap-2">
            <x-ui.button variant="secondary" href="{{ route('customers.index') }}">Cancel</x-ui.button>
            <x-ui.button type="submit" loading="Saving…">Create Customer</x-ui.button>
        </div>
    </form>
</x-ui.card>
@endsection
