@extends('layouts.app')

@section('title', 'Edit Category')

@section('header')
    <x-ui.breadcrumbs :items="[['label' => 'Categories', 'href' => route('categories.index')], ['label' => 'Edit']]" />
    <h1 class="mt-1 text-lg font-semibold text-slate-900">Edit Category — {{ $category->name }}</h1>
@endsection

@section('content')
<x-ui.card>
    <form x-validate method="POST" action="{{ route('categories.update', $category) }}">
        @csrf @method('PUT')
        @include('categories._form')
        <div class="mt-6 flex justify-end gap-2">
            <x-ui.button variant="secondary" href="{{ route('categories.index') }}">Cancel</x-ui.button>
            <x-ui.button type="submit" loading="Saving…">Save Changes</x-ui.button>
        </div>
    </form>
</x-ui.card>
@endsection
