@extends('layouts.app')

@section('title', 'Add Category')

@section('header')
    <x-ui.breadcrumbs :items="[['label' => 'Categories', 'href' => route('categories.index')], ['label' => 'Add']]" />
    <h1 class="mt-1 text-lg font-semibold text-slate-900">Add Category</h1>
@endsection

@section('content')
<x-ui.card>
    <form x-validate method="POST" action="{{ route('categories.store') }}">
        @csrf
        @include('categories._form', ['category' => null])
        <div class="mt-6 flex justify-end gap-2">
            <x-ui.button variant="secondary" href="{{ route('categories.index') }}">Cancel</x-ui.button>
            <x-ui.button type="submit" loading="Saving…">Create Category</x-ui.button>
        </div>
    </form>
</x-ui.card>
@endsection
