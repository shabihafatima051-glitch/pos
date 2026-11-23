@extends('layouts.app')

@section('title', $title)

@section('header')
    <h1 class="text-lg font-semibold text-slate-900">{{ $title }}</h1>
@endsection

@section('content')
<x-ui.card>
    <x-ui.empty-state
        icon="o-wrench-screwdriver"
        :title="$title.' — coming soon'"
        message="This module is scheduled in a later phase of the build plan." />
</x-ui.card>
@endsection
