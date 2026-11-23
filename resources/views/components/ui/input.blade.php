@props([
    'label' => null,
    'name',
    'type' => 'text',
    'value' => null,
    'hint' => null,
    'required' => false,
    'placeholder' => null,
])

@php
    $inputClass = 'block w-full rounded-lg border bg-white px-3 py-2 text-sm text-slate-900
        placeholder:text-slate-400 shadow-sm transition-colors
        focus:border-primary-500 focus:outline-none focus:ring-2 focus:ring-primary-500/20
        disabled:bg-slate-50 disabled:text-slate-500
        '.($errors->has($name) ? 'border-danger-500' : 'border-slate-300');
@endphp

<div {{ $attributes->only('class') }}>
    @if ($label)
        <label for="{{ $name }}" class="mb-1.5 block text-sm font-medium text-slate-700">
            {{ $label }}
            @if ($required) <span class="text-danger-600">*</span> @endif
        </label>
    @endif

    <input
        id="{{ $name }}" name="{{ $name }}" type="{{ $type }}"
        value="{{ safestr(old($name, $value)) }}"
        @if ($placeholder) placeholder="{{ $placeholder }}" @endif
        @if ($required) required @endif
        {{ $attributes->except('class')->merge(['class' => $inputClass]) }}
    >

    @error($name)
        <p class="mt-1.5 text-sm text-danger-600">{{ $message }}</p>
    @enderror

    @if ($hint && ! $errors->has($name))
        <p class="mt-1.5 text-xs text-slate-500">{{ $hint }}</p>
    @endif
</div>
