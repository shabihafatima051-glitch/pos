@props(['items' => []]) {{-- [['label' => 'Products', 'href' => route(...)], ['label' => 'Edit']] --}}

<nav {{ $attributes->merge(['class' => 'flex items-center gap-1.5 text-sm text-slate-500']) }} aria-label="Breadcrumb">
    @foreach ($items as $i => $item)
        @if ($i > 0)
            <x-heroicon-o-chevron-right class="h-3.5 w-3.5 text-slate-300" />
        @endif
        @if (! empty($item['href']))
            <a href="{{ $item['href'] }}" class="hover:text-slate-800">{{ $item['label'] }}</a>
        @else
            <span class="font-medium text-slate-800">{{ $item['label'] }}</span>
        @endif
    @endforeach
</nav>
