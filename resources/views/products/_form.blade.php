{{-- Included by products/create + edit; expects optional $product + $categories. --}}
<div class="grid gap-5 sm:grid-cols-2">
    <x-ui.input label="Product name" name="name" required
        :value="$product?->name" placeholder="e.g. Coca-Cola 500ml"  minlength="2" maxlength="50" hint="Max 50 characters" />

    <x-ui.select label="Category" name="category_id" required
        :options="$categories" :value="$product?->category_id"
        placeholder="Select category" />

    <x-ui.input label="SKU" name="sku" required
        :value="$product?->sku" placeholder="e.g. COLA-500"
        hint="3–30 chars, letters/numbers/dashes" />

    <x-ui.input label="Barcode" name="barcode"
        :value="$product?->barcode" placeholder="Optional, 8–20 digits" />

    <x-ui.input label="Purchase price" name="purchase_price" type="number" required
        :value="$product?->purchase_price" step="0.01" min="0" placeholder="0.00"  max="999999.99" />

    <x-ui.input label="Sale price" name="sale_price" type="number" required
        :value="$product?->sale_price" step="0.01" min="0" placeholder="0.00"
        hint="Must not be below purchase price"  max="999999.99" />

    @if (! $product)
        <x-ui.input label="Opening stock" name="stock_quantity" type="number" required
            value="0" step="1" min="0"
            hint="After creation, stock only changes via purchases, sales & adjustments" />
    @else
        <div>
            <label class="mb-1.5 block text-sm font-medium text-slate-700">Current stock</label>
            <div class="flex items-center gap-2 rounded-lg border border-slate-200 bg-slate-50 px-3 py-2">
                <span class="text-sm font-semibold tabular-nums">{{ $product->stock_quantity }}</span>
                <span class="text-xs text-slate-500">{{ $product->unit }}</span>
                <x-ui.badge variant="slate">managed via purchases/adjustments</x-ui.badge>
            </div>
        </div>
    @endif

    <x-ui.input label="Reorder level" name="reorder_level" type="number" required
        :value="$product?->reorder_level ?? 5" step="1" min="0"
        hint="Alert when stock drops to this"  max="99999" />

    <x-ui.select label="Unit" name="unit" required
        :options="array_combine(\App\Models\Product::UNITS, \App\Models\Product::UNITS)"
        :value="$product?->unit ?? 'piece'" />

    <div x-data="{ preview: null }">
        <label class="mb-1.5 block text-sm font-medium text-slate-700">Image</label>
        <div class="flex items-center gap-3">
            <div class="flex h-16 w-16 shrink-0 items-center justify-center overflow-hidden rounded-lg border border-slate-200 bg-slate-50">
                <img x-show="preview" :src="preview" class="h-full w-full object-cover" x-cloak>
                @if ($product?->image)
                    <img x-show="!preview" src="{{ Storage::url($product->image) }}" class="h-full w-full object-cover">
                @else
                    <x-heroicon-o-photo x-show="!preview" class="h-6 w-6 text-slate-300" />
                @endif
            </div>
            <input type="file" name="image" accept=".jpg,.jpeg,.png,.webp"
                   x-on:change="preview = $event.target.files[0] ? URL.createObjectURL($event.target.files[0]) : null"
                   class="block w-full text-sm text-slate-600 file:mr-3 file:rounded-lg file:border-0 file:bg-primary-50 file:px-3 file:py-1.5 file:text-sm file:font-medium file:text-primary-700 hover:file:bg-primary-100">
        </div>
        @error('image')<p class="mt-1.5 text-sm text-danger-600">{{ $message }}</p>@enderror
        <p class="mt-1.5 text-xs text-slate-500">jpg/png/webp, max 10 MB</p>
    </div>

    <x-ui.textarea label="Description" name="description" class="sm:col-span-2"
        :value="$product?->description" placeholder="Optional" :rows="2"  maxlength="500" />

    <label class="flex items-center gap-2.5 sm:col-span-2">
        <input type="hidden" name="is_active" value="0">
        <input type="checkbox" name="is_active" value="1"
               @checked(old('is_active', $product?->is_active ?? true))
               class="h-4 w-4 rounded border-slate-300 text-primary-600 focus:ring-primary-500">
        <span class="text-sm text-slate-700">Active — visible in POS</span>
    </label>
</div>
