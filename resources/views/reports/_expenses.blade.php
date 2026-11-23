@if ($data['byCategory']->isEmpty())
    <p class="py-8 text-center text-sm text-slate-400">No expenses in this range.</p>
@else
    <x-ui.table class="rounded-none border-0 shadow-none">
        <x-slot:head>
            <x-ui.th>Category</x-ui.th>
            <x-ui.th align="center">Entries</x-ui.th>
            <x-ui.th align="right">Total</x-ui.th>
        </x-slot:head>
        @foreach ($data['byCategory'] as $row)
            <tr>
                <x-ui.td class="font-medium capitalize">{{ $row->category }}</x-ui.td>
                <x-ui.td align="center">{{ $row->entries }}</x-ui.td>
                <x-ui.td align="right" numeric>{{ money($row->total) }}</x-ui.td>
            </tr>
        @endforeach
        <tr class="border-t-2 border-slate-300 font-semibold">
            <x-ui.td colspan="2">Total expenses</x-ui.td>
            <x-ui.td align="right" numeric>{{ money($data['total']) }}</x-ui.td>
        </tr>
    </x-ui.table>
@endif
