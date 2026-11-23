<dl class="mx-auto max-w-md space-y-3 py-4 text-sm">
    <div class="flex justify-between">
        <dt class="text-slate-500">Net sales (completed, in range)</dt>
        <dd class="font-medium tabular-nums">{{ money($data['netSales']) }}</dd>
    </div>
    <div class="flex justify-between">
        <dt class="text-slate-500">Expenses (in range)</dt>
        <dd class="font-medium tabular-nums text-warning-700">−{{ money($data['expenses']) }}</dd>
    </div>
    <div class="flex justify-between border-t-2 border-slate-300 pt-3 text-base font-bold">
        <dt>Net cash</dt>
        <dd @class(['tabular-nums', 'text-danger-600' => $data['net'] < 0, 'text-success-700' => $data['net'] >= 0])>
            {{ money($data['net']) }}
        </dd>
    </div>
</dl>
