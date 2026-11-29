{{-- Included by suppliers/create + edit; expects optional $supplier. --}}
<div class="grid gap-5 sm:grid-cols-2">
    <x-ui.input label="Contact name" name="name" required
        :value="$supplier?->name" placeholder="e.g. Ahmad Traders"  minlength="2" maxlength="50"  hint="Max 50 characters" />

    <x-ui.input label="Company" name="company"
        :value="$supplier?->company" placeholder="Optional"  maxlength="50"  hint="Max 50 characters" />

    <x-ui.input label="Phone" name="phone" required
        :value="$supplier?->phone" pattern="[0-9]{10,15}" placeholder="03001234567" hint="10–15 digits" />

    <x-ui.input label="Email" name="email" type="email"
        :value="$supplier?->email" placeholder="Optional"  maxlength="255" />

    <x-ui.textarea label="Address" name="address" class="sm:col-span-2"
        :value="$supplier?->address" placeholder="Optional"  maxlength="255" />

    <label class="flex items-center gap-2.5 sm:col-span-2">
        <input type="hidden" name="is_active" value="0">
        <input type="checkbox" name="is_active" value="1"
               @checked(old('is_active', $supplier?->is_active ?? true))
               class="h-4 w-4 rounded border-slate-300 text-primary-600 focus:ring-primary-500">
        <span class="text-sm text-slate-700">Active</span>
    </label>
</div>
