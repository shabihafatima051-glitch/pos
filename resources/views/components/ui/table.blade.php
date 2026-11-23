@props(['head' => null])

<div {{ $attributes->merge(['class' => 'overflow-x-auto rounded-xl border border-slate-200 bg-white shadow-sm']) }}>
    <table class="min-w-full divide-y divide-slate-200">
        @if ($head)
            <thead class="sticky top-0 bg-slate-50">
                <tr>{{ $head }}</tr>
            </thead>
        @endif
        <tbody class="divide-y divide-slate-100">
            {{ $slot }}
        </tbody>
    </table>
</div>
