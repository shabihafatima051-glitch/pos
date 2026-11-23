@if ($data->isEmpty())
    <p class="py-8 text-center text-sm text-slate-400">No sales in this range.</p>
@else
    <div class="mb-2 text-xs text-slate-400 print:hidden">
        Sort: <a class="underline" href="?{{ http_build_query(request()->except('sort') + ['sort' => 'qty']) }}">qty</a> ·
        <a class="underline" href="?{{ http_build_query(request()->except('sort') + ['sort' => 'revenue']) }}">revenue</a>
    </div>
    <x-ui.table class="rounded-none border-0 shadow-none">
        <x-slot:head>
            <x-ui.th>Product</x-ui.th>
            <x-ui.th align="center">Qty sold</x-ui.th>
            <x-ui.th align="right">Revenue</x-ui.th>
        </x-slot:head>
        @foreach ($data as $row)
            <tr>
                <x-ui.td class="font-medium">{{ $row->name }}</x-ui.td>
                <x-ui.td align="center" numeric>{{ $row->qty }} {{ $row->unit }}</x-ui.td>
                <x-ui.td align="right" numeric>{{ money($row->revenue) }}</x-ui.td>
            </tr>
        @endforeach
    </x-ui.table>
@endif
