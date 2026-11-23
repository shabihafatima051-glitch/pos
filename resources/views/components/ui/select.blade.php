@props([
    'label' => null,
    'name',
    'options' => [],      // [value => label] or list of [value, label]
    'value' => null,
    'hint' => null,
    'required' => false,
    'placeholder' => null,
])

@php
    $selectClass = 'block w-full rounded-lg border bg-white px-3 py-2 text-sm text-slate-900
        shadow-sm transition-colors
        focus:border-primary-500 focus:outline-none focus:ring-2 focus:ring-primary-500/20
        '.($errors->has($name) ? 'border-danger-500' : 'border-slate-300');
    $selected = safestr(old($name, $value));
@endphp

<div {{ $attributes->only('class') }}>
    @if ($label)
        <label for="{{ $name }}" class="mb-1.5 block text-sm font-medium text-slate-700">
            {{ $label }}
            @if ($required) <span class="text-danger-600">*</span> @endif
        </label>
    @endif

    <select id="{{ $name }}" name="{{ $name }}" @if ($required) required @endif
        {{ $attributes->except('class')->merge(['class' => $selectClass]) }}>
        @if ($placeholder)
            <option value="">{{ $placeholder }}</option>
        @endif
        @foreach ($options as $key => $option)
            @php
                $optValue = is_array($option) ? $option[0] : $key;
                $optLabel = is_array($option) ? $option[1] : $option;
            @endphp
            <option value="{{ $optValue }}" @selected((string) $selected === (string) $optValue)>
                {{ $optLabel }}
            </option>
        @endforeach
        {{ $slot }}
    </select>

    @error($name)
        <p class="mt-1.5 text-sm text-danger-600">{{ $message }}</p>
    @enderror

    @if ($hint && ! $errors->has($name))
        <p class="mt-1.5 text-xs text-slate-500">{{ $hint }}</p>
    @endif
</div>
