@if ($data->isEmpty())
    <p class="py-8 text-center text-sm text-slate-400">No shifts in this range.</p>
@else
    <x-ui.table class="rounded-none border-0 shadow-none">
        <x-slot:head>
            <x-ui.th>Cashier</x-ui.th>
            <x-ui.th>Opened</x-ui.th>
            <x-ui.th>Closed</x-ui.th>
            <x-ui.th align="right">Opening</x-ui.th>
            <x-ui.th align="right">Expected</x-ui.th>
            <x-ui.th align="right">Counted</x-ui.th>
            <x-ui.th align="right">Diff</x-ui.th>
        </x-slot:head>
        @foreach ($data as $row)
            <tr>
                <x-ui.td class="font-medium">{{ $row->user->name }}</x-ui.td>
                <x-ui.td>{{ $row->opened_at->format('d M, h:i A') }}</x-ui.td>
                <x-ui.td>{{ $row->closed_at?->format('d M, h:i A') ?? '—' }}</x-ui.td>
                <x-ui.td align="right" numeric>{{ money($row->opening_cash) }}</x-ui.td>
                <x-ui.td align="right" numeric>{{ $row->expected_cash !== null ? money($row->expected_cash) : money($row->expectedCash()) }}</x-ui.td>
                <x-ui.td align="right" numeric>{{ $row->counted_cash !== null ? money($row->counted_cash) : '—' }}</x-ui.td>
                <x-ui.td align="right" numeric @class(['text-danger-600' => $row->difference !== null && $row->difference < 0, 'text-success-700' => $row->difference > 0])>
                    {{ $row->difference !== null ? ($row->difference > 0 ? '+' : '').number_format($row->difference, 2) : '—' }}
                </x-ui.td>
            </tr>
        @endforeach
    </x-ui.table>
@endif
