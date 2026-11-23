@props([
    'label' => null,
    'name',
    'value' => null,
    'rows' => 3,
    'required' => false,
    'placeholder' => null,
])

<div {{ $attributes->only('class') }}>
    @if ($label)
        <label for="{{ $name }}" class="mb-1.5 block text-sm font-medium text-slate-700">
            {{ $label }}
            @if ($required) <span class="text-danger-600">*</span> @endif
        </label>
    @endif

    <textarea id="{{ $name }}" name="{{ $name }}" rows="{{ $rows }}"
        @if ($placeholder) placeholder="{{ $placeholder }}" @endif
        @if ($required) required @endif
        {{ $attributes->except('class')->merge(['class' => 'block w-full rounded-lg border bg-white px-3 py-2 text-sm text-slate-900 placeholder:text-slate-400 shadow-sm focus:border-primary-500 focus:outline-none focus:ring-2 focus:ring-primary-500/20 '.($errors->has($name) ? 'border-danger-500' : 'border-slate-300')]) }}
    >{{ safestr(old($name, $value)) }}</textarea>

    @error($name)
        <p class="mt-1.5 text-sm text-danger-600">{{ $message }}</p>
    @enderror
</div>
