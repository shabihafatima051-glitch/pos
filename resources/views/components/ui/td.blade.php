@props(['align' => 'left', 'numeric' => false])

<td {{ $attributes->merge(['class' => 'px-4 py-3 text-'.$align.' text-sm text-slate-700'.($numeric ? ' tabular-nums' : '')]) }}>
    {{ $slot }}
</td>
