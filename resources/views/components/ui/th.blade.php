@props(['align' => 'left'])

<th {{ $attributes->merge(['class' => 'px-4 py-3 text-'.$align.' text-xs font-semibold uppercase tracking-wide text-slate-500']) }}>
    {{ $slot }}
</th>
