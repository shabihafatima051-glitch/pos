@extends('layouts.app')

@section('title', 'Add User')

@section('header')
    <x-ui.breadcrumbs :items="[['label' => 'Users', 'href' => route('users.index')], ['label' => 'Add User']]" />
    <h1 class="mt-1 text-lg font-semibold text-slate-900">Add User</h1>
@endsection

@section('content')
<x-ui.card>
    <form x-validate method="POST" action="{{ route('users.store') }}">
        @csrf
        @include('users._form', ['user' => null])
        <div class="mt-6 flex justify-end gap-2">
            <x-ui.button variant="secondary" href="{{ route('users.index') }}">Cancel</x-ui.button>
            <x-ui.button type="submit" loading="Saving…">Create User</x-ui.button>
        </div>
    </form>
</x-ui.card>
@endsection
