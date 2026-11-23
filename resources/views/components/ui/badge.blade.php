@props(['variant' => 'slate']) {{-- slate | success | warning | danger | primary --}}

@php
    $variants = [
        'slate' => 'bg-slate-100 text-slate-700',
        'success' => 'bg-success-50 text-success-700',
        'warning' => 'bg-warning-50 text-warning-700',
        'danger' => 'bg-danger-50 text-danger-700',
        'primary' => 'bg-primary-50 text-primary-700',
    ];
@endphp

<span {{ $attributes->merge(['class' => 'inline-flex items-center rounded-full px-2.5 py-0.5 text-xs font-medium '.$variants[$variant]]) }}>
    {{ $slot }}
</span>
