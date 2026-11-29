@extends('layouts.app')

@section('title', 'Add Expense')

@section('header')
    <x-ui.breadcrumbs :items="[['label' => 'Expenses', 'href' => route('expenses.index')], ['label' => 'Add']]" />
    <h1 class="mt-1 text-lg font-semibold text-slate-900">Add Expense</h1>
@endsection

@section('content')
<x-ui.card>
    <form x-validate method="POST" action="{{ route('expenses.store') }}" class="space-y-5">
        @csrf
        @include('expenses._form')
        <div class="flex justify-end gap-2">
            <x-ui.button variant="secondary" href="{{ route('expenses.index') }}">Cancel</x-ui.button>
            <x-ui.button type="submit">Save Expense</x-ui.button>
        </div>
    </form>
</x-ui.card>
@endsection
