@extends('layouts.app')

@section('title', 'Reports')

@section('header')
    <x-ui.breadcrumbs :items="[['label' => 'Reports']]" />
    <h1 class="mt-1 text-lg font-semibold text-slate-900">Reports</h1>
@endsection

@section('content')
<div class="grid gap-4 sm:grid-cols-2 xl:grid-cols-3">
    @foreach ($reports as $key => [$title, $subtitle])
        <a href="{{ route('reports.show', $key) }}"
           class="group rounded-xl border border-slate-200 bg-white p-5 shadow-sm transition hover:border-primary-300 hover:shadow-md">
            <div class="flex items-center justify-between">
                <h3 class="font-semibold text-slate-900 group-hover:text-primary-700">{{ $title }}</h3>
                <x-heroicon-o-arrow-top-right-on-square class="h-4 w-4 text-slate-300 group-hover:text-primary-500" />
            </div>
            <p class="mt-1 text-sm text-slate-500">{{ $subtitle }}</p>
        </a>
    @endforeach
</div>
@endsection
