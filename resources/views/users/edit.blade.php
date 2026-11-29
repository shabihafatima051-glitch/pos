@extends('layouts.app')

@section('title', 'Edit User')

@section('header')
    <x-ui.breadcrumbs :items="[['label' => 'Users', 'href' => route('users.index')], ['label' => 'Edit']]" />
    <h1 class="mt-1 text-lg font-semibold text-slate-900">Edit User — {{ $user->name }}</h1>
@endsection

@section('content')
<x-ui.card>
    <form x-validate method="POST" action="{{ route('users.update', $user) }}">
        @csrf @method('PUT')
        @include('users._form')
        <div class="mt-6 flex justify-end gap-2">
            <x-ui.button variant="secondary" href="{{ route('users.index') }}">Cancel</x-ui.button>
            <x-ui.button type="submit" loading="Saving…">Save Changes</x-ui.button>
        </div>
    </form>
</x-ui.card>
@endsection
