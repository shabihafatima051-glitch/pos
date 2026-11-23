@if ($data->isEmpty())
    <p class="py-8 text-center text-sm text-slate-400">Nothing below reorder level — all stocked.</p>
@else
    <x-ui.table class="rounded-none border-0 shadow-none">
        <x-slot:head>
            <x-ui.th>Product</x-ui.th>
            <x-ui.th>SKU</x-ui.th>
            <x-ui.th align="center">On hand</x-ui.th>
            <x-ui.th align="center">Reorder level</x-ui.th>
            <x-ui.th>Status</x-ui.th>
        </x-slot:head>
        @foreach ($data as $row)
            <tr>
                <x-ui.td class="font-medium">{{ $row->name }}</x-ui.td>
                <x-ui.td class="text-slate-500">{{ $row->sku }}</x-ui.td>
                <x-ui.td align="center" numeric>{{ $row->stock_quantity }}</x-ui.td>
                <x-ui.td align="center" numeric>{{ $row->reorder_level }}</x-ui.td>
                <x-ui.td><x-ui.badge :variant="$row->stock_quantity === 0 ? 'danger' : 'warning'">
                    {{ $row->stock_quantity === 0 ? 'Out of stock' : 'Low' }}</x-ui.badge></x-ui.td>
            </tr>
        @endforeach
    </x-ui.table>
@endif
