@extends('layouts.app')

@section('title', 'Edit Customer')

@section('header')
    <x-ui.breadcrumbs :items="[['label' => 'Customers', 'href' => route('customers.index')], ['label' => 'Edit']]" />
    <h1 class="mt-1 text-lg font-semibold text-slate-900">Edit Customer — {{ $customer->name }}</h1>
@endsection

@section('content')
<x-ui.card>
    <form x-validate method="POST" action="{{ route('customers.update', $customer) }}">
        @csrf @method('PUT')
        @include('customers._form')
        <div class="mt-6 flex justify-end gap-2">
            <x-ui.button variant="secondary" href="{{ route('customers.index') }}">Cancel</x-ui.button>
            <x-ui.button type="submit" loading="Saving…">Save Changes</x-ui.button>
        </div>
    </form>
</x-ui.card>
@endsection
