@if ($data->isEmpty())
    <p class="py-8 text-center text-sm text-slate-400">No purchases in this range.</p>
@else
    <x-ui.table class="rounded-none border-0 shadow-none">
        <x-slot:head>
            <x-ui.th>Supplier</x-ui.th>
            <x-ui.th align="center">Purchases</x-ui.th>
            <x-ui.th align="right">Total</x-ui.th>
            <x-ui.th align="right">Paid</x-ui.th>
            <x-ui.th align="right">Due</x-ui.th>
        </x-slot:head>
        @foreach ($data as $row)
            <tr>
                <x-ui.td class="font-medium">{{ $row->name }}</x-ui.td>
                <x-ui.td align="center">{{ $row->purchases }}</x-ui.td>
                <x-ui.td align="right" numeric>{{ money($row->total) }}</x-ui.td>
                <x-ui.td align="right" numeric>{{ money($row->paid) }}</x-ui.td>
                <x-ui.td align="right" numeric @class(['text-warning-700' => $row->due > 0])>{{ money($row->due) }}</x-ui.td>
            </tr>
        @endforeach
    </x-ui.table>
@endif
