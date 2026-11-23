@props([
    'title' => 'Nothing here yet',
    'message' => null,
    'icon' => 'o-inbox',
])

<div {{ $attributes->merge(['class' => 'flex flex-col items-center justify-center px-6 py-12 text-center']) }}>
    <div class="rounded-full bg-slate-100 p-3">
        <x-dynamic-component :component="'heroicon-'.$icon" class="h-8 w-8 text-slate-400" />
    </div>
    <h3 class="mt-4 text-sm font-semibold text-slate-900">{{ $title }}</h3>
    @if ($message)
        <p class="mt-1 max-w-sm text-sm text-slate-500">{{ $message }}</p>
    @endif
    @if ($slot->isNotEmpty())
        <div class="mt-4">{{ $slot }}</div>
    @endif
</div>
