@if ($data->isEmpty())
    <p class="py-8 text-center text-sm text-slate-400">No sales in this range.</p>
@else
    <x-ui.table class="rounded-none border-0 shadow-none">
        <x-slot:head>
            <x-ui.th>Date</x-ui.th>
            <x-ui.th>Product</x-ui.th>
            <x-ui.th align="center">Qty</x-ui.th>
            <x-ui.th align="right">Revenue</x-ui.th>
            <x-ui.th align="right">Cost</x-ui.th>
            <x-ui.th align="right">Profit</x-ui.th>
        </x-slot:head>
        @foreach ($data as $row)
            <tr>
                <x-ui.td>{{ dfmt($row->day) }}</x-ui.td>
                <x-ui.td>{{ $row->name }}</x-ui.td>
                <x-ui.td align="center" numeric>{{ $row->qty }}</x-ui.td>
                <x-ui.td align="right" numeric>{{ money($row->revenue) }}</x-ui.td>
                <x-ui.td align="right" numeric>{{ money($row->cost) }}</x-ui.td>
                <x-ui.td align="right" numeric @class(['font-medium', 'text-danger-600' => $row->profit < 0])>{{ money($row->profit) }}</x-ui.td>
            </tr>
        @endforeach
        <tr class="border-t-2 border-slate-300 font-semibold">
            <x-ui.td colspan="3">Total</x-ui.td>
            <x-ui.td align="right" numeric>{{ money($data->sum('revenue')) }}</x-ui.td>
            <x-ui.td align="right" numeric>{{ money($data->sum('cost')) }}</x-ui.td>
            <x-ui.td align="right" numeric>{{ money($data->sum('profit')) }}</x-ui.td>
        </tr>
    </x-ui.table>
@endif
