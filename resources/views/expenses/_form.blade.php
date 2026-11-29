<x-ui.input label="Title" name="title" required :value="$expense->title ?? ''" placeholder="e.g. Monthly rent"  minlength="3" maxlength="50"  hint="Max 50 characters" />
<x-ui.select label="Category" name="category" required :options="collect($categories)->mapWithKeys(fn($c)=>[$c=>ucfirst($c)])"
    placeholder="Select category" :value="$expense->category ?? ''" />
<x-ui.input label="Amount" name="amount" type="number" required step="0.01" min="0.01" max="999999.99"
    :value="$expense->amount ?? ''" />
<x-ui.input label="Date" name="expense_date" type="date" required :max="date('Y-m-d')"
    :value="isset($expense) ? $expense->expense_date->format('Y-m-d') : date('Y-m-d')" />
<x-ui.input label="Note" name="note" :value="$expense->note ?? ''" placeholder="Optional"  maxlength="255" />