@if ($data->isEmpty())
    <p class="py-8 text-center text-sm text-slate-400">No sales in this range.</p>
@else
    <x-ui.table class="rounded-none border-0 shadow-none">
        <x-slot:head>
            <x-ui.th>Date</x-ui.th>
            <x-ui.th align="center">Invoices</x-ui.th>
            <x-ui.th align="right">Gross</x-ui.th>
            <x-ui.th align="right">Discount</x-ui.th>
            <x-ui.th align="right">Tax</x-ui.th>
            <x-ui.th align="right">Net</x-ui.th>
        </x-slot:head>
        @foreach ($data as $row)
            <tr>
                <x-ui.td>{{ dfmt($row->day) }}</x-ui.td>
                <x-ui.td align="center">{{ $row->invoices }}</x-ui.td>
                <x-ui.td align="right" numeric>{{ money($row->gross) }}</x-ui.td>
                <x-ui.td align="right" numeric>{{ money($row->discount) }}</x-ui.td>
                <x-ui.td align="right" numeric>{{ money($row->tax) }}</x-ui.td>
                <x-ui.td align="right" numeric class="font-medium">{{ money($row->net) }}</x-ui.td>
            </tr>
        @endforeach
        <tr class="border-t-2 border-slate-300 font-semibold">
            <x-ui.td>Total</x-ui.td>
            <x-ui.td align="center">{{ $data->sum('invoices') }}</x-ui.td>
            <x-ui.td align="right" numeric>{{ money($data->sum('gross')) }}</x-ui.td>
            <x-ui.td align="right" numeric>{{ money($data->sum('discount')) }}</x-ui.td>
            <x-ui.td align="right" numeric>{{ money($data->sum('tax')) }}</x-ui.td>
            <x-ui.td align="right" numeric>{{ money($data->sum('net')) }}</x-ui.td>
        </tr>
    </x-ui.table>
@endif
