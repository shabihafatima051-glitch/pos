@if ($data->isEmpty())
    <p class="py-8 text-center text-sm text-slate-400">No sales in this range.</p>
@else
    <x-ui.table class="rounded-none border-0 shadow-none">
        <x-slot:head>
            <x-ui.th>Cashier</x-ui.th>
            <x-ui.th align="center">Invoices</x-ui.th>
            <x-ui.th align="right">Total sales</x-ui.th>
        </x-slot:head>
        @foreach ($data as $row)
            <tr>
                <x-ui.td class="font-medium">{{ $row->name }}</x-ui.td>
                <x-ui.td align="center">{{ $row->invoices }}</x-ui.td>
                <x-ui.td align="right" numeric>{{ money($row->total) }}</x-ui.td>
            </tr>
        @endforeach
    </x-ui.table>
@endif
