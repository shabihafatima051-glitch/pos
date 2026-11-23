{{-- Included by categories/create + edit; expects optional $category. --}}
<div class="grid gap-5">
    <x-ui.input label="Name" name="name" required
        :value="$category?->name" placeholder="e.g. Beverages" />

    <x-ui.textarea label="Description" name="description"
        :value="$category?->description" placeholder="Optional description" />

    <label class="flex items-center gap-2.5">
        <input type="hidden" name="is_active" value="0">
        <input type="checkbox" name="is_active" value="1"
               @checked(old('is_active', $category?->is_active ?? true))
               class="h-4 w-4 rounded border-slate-300 text-primary-600 focus:ring-primary-500">
        <span class="text-sm text-slate-700">Active</span>
    </label>
</div>
