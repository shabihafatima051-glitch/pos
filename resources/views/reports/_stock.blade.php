@if ($data->isEmpty())
    <p class="py-8 text-center text-sm text-slate-400">No products.</p>
@else
    <x-ui.table class="rounded-none border-0 shadow-none">
        <x-slot:head>
            <x-ui.th>Product</x-ui.th>
            <x-ui.th>SKU</x-ui.th>
            <x-ui.th align="center">On hand</x-ui.th>
            <x-ui.th align="right">Unit cost</x-ui.th>
            <x-ui.th align="right">Value @ cost</x-ui.th>
            <x-ui.th align="right">Value @ sale</x-ui.th>
        </x-slot:head>
        @foreach ($data as $row)
            <tr>
                <x-ui.td class="font-medium">{{ $row->name }}</x-ui.td>
                <x-ui.td class="text-slate-500">{{ $row->sku }}</x-ui.td>
                <x-ui.td align="center" numeric>{{ $row->stock_quantity }} {{ $row->unit }}</x-ui.td>
                <x-ui.td align="right" numeric>{{ money($row->purchase_price) }}</x-ui.td>
                <x-ui.td align="right" numeric>{{ money($row->cost_value) }}</x-ui.td>
                <x-ui.td align="right" numeric>{{ money($row->sale_value) }}</x-ui.td>
            </tr>
        @endforeach
        <tr class="border-t-2 border-slate-300 font-semibold">
            <x-ui.td colspan="4">Total stock value</x-ui.td>
            <x-ui.td align="right" numeric>{{ money($data->sum('cost_value')) }}</x-ui.td>
            <x-ui.td align="right" numeric>{{ money($data->sum('sale_value')) }}</x-ui.td>
        </tr>
    </x-ui.table>
@endif
