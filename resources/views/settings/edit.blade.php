@extends('layouts.app')

@section('title', 'Settings')

@section('header')
    <x-ui.breadcrumbs :items="[['label' => 'Settings']]" />
    <h1 class="mt-1 text-lg font-semibold text-slate-900">Store Settings</h1>
@endsection

@section('content')
<x-ui.card class="mx-auto max-w-xl" x-data="{ preview: '{{ $setting->store_logo ? Storage::url($setting->store_logo) : '' }}' }">
    @if ($errors->any())
        <div class="mb-5 rounded-lg border border-danger-100 bg-danger-50 p-3.5">
            <ul class="list-inside list-disc space-y-0.5 text-sm text-danger-700">
                @foreach ($errors->all() as $error)<li>{{ $error }}</li>@endforeach
            </ul>
        </div>
    @endif

    <form method="POST" action="{{ route('settings.update') }}" enctype="multipart/form-data" class="space-y-5">
        @csrf @method('PUT')

        <div>
            <label class="mb-1.5 block text-sm font-medium text-slate-700">Store logo</label>
            <div class="flex items-center gap-3">
                <div class="flex h-14 w-14 items-center justify-center overflow-hidden rounded-lg border border-slate-200 bg-slate-50">
                    <template x-if="preview"><img :src="preview" class="h-full w-full object-cover"></template>
                    <template x-if="!preview"><x-heroicon-o-building-storefront class="h-6 w-6 text-slate-300" /></template>
                </div>
                <input type="file" name="store_logo" accept="image/*"
                    x-on:change="preview = $event.target.files[0] ? URL.createObjectURL($event.target.files[0]) : preview"
                    class="block w-full text-sm text-slate-600 file:mr-3 file:rounded-lg file:border-0 file:bg-primary-50 file:px-3 file:py-1.5 file:text-sm file:font-medium file:text-primary-700">
            </div>
            @error('store_logo')<p class="mt-1.5 text-sm text-danger-600">{{ $message }}</p>@enderror
        </div>

        <x-ui.input label="Store name" name="store_name" required :value="$setting->store_name" />
        <x-ui.input label="Address" name="store_address" :value="$setting->store_address" placeholder="Optional" />
        <x-ui.input label="Phone" name="store_phone" :value="$setting->store_phone" placeholder="10–15 digits" />

        <div class="grid gap-5 sm:grid-cols-2">
            <x-ui.input label="Currency symbol" name="currency_symbol" required :value="$setting->currency_symbol" maxlength="5" />
            <x-ui.input label="Tax rate %" name="tax_rate" type="number" required step="0.01" min="0" max="100" :value="$setting->tax_rate" />
        </div>

        <x-ui.input label="Receipt footer" name="receipt_footer" :value="$setting->receipt_footer" maxlength="150"
            hint="Shown at the bottom of printed receipts" />

        <div class="flex justify-end">
            <x-ui.button type="submit">Save Settings</x-ui.button>
        </div>
    </form>
</x-ui.card>
@endsection
