@extends('layouts.app')

@section('title', 'Profile')

@section('header')
    <x-ui.breadcrumbs :items="[['label' => 'Profile']]" />
    <h1 class="mt-1 text-lg font-semibold text-slate-900">My Profile</h1>
@endsection

@section('content')
<x-ui.card x-data="{ preview: '{{ $user->avatar ? Storage::url($user->avatar) : '' }}' }">

    <form x-validate method="POST" action="{{ route('profile.update') }}" enctype="multipart/form-data" class="space-y-5">
        @csrf @method('PUT')

        <div>
            <label class="mb-1.5 block text-sm font-medium text-slate-700">Avatar</label>
            <div class="flex items-center gap-3">
                <div class="flex h-14 w-14 items-center justify-center overflow-hidden rounded-full border border-slate-200 bg-slate-50">
                    <template x-if="preview"><img :src="preview" class="h-full w-full object-cover"></template>
                    <template x-if="!preview"><span class="text-sm font-semibold text-slate-400">{{ strtoupper(substr($user->name, 0, 2)) }}</span></template>
                </div>
                <input type="file" name="avatar" accept="image/*"
                    x-on:change="preview = $event.target.files[0] ? URL.createObjectURL($event.target.files[0]) : preview"
                    class="block w-full text-sm text-slate-600 file:mr-3 file:rounded-lg file:border-0 file:bg-primary-50 file:px-3 file:py-1.5 file:text-sm file:font-medium file:text-primary-700">
            </div>
            @error('avatar')<p class="mt-1.5 text-sm text-danger-600">{{ $message }}</p>@enderror
        </div>

        <x-ui.input label="Name" name="name" required :value="$user->name"  minlength="2" maxlength="50"  hint="Max 50 characters" />
        <x-ui.input label="Email" name="email" :value="$user->email" disabled hint="Email is your login identity — it can't be changed" />
        <x-ui.input label="Phone" name="phone" :value="$user->phone" pattern="[0-9]{10,15}" placeholder="10–15 digits" />

        <div class="border-t border-slate-200 pt-5">
            <h3 class="mb-4 text-sm font-semibold text-slate-900">Change password</h3>
            <div class="space-y-5">
                <x-ui.input label="Current password" name="current_password" type="password" autocomplete="current-password"
                    hint="Required only when setting a new password" />
                <x-ui.input label="New password" name="new_password" type="password" autocomplete="new-password"
                    hint="Min 8 characters, at least one letter and one number"  minlength="8" />
                <x-ui.input label="Confirm new password" name="new_password_confirmation" type="password" autocomplete="new-password" />
            </div>
        </div>

        <div class="flex justify-end">
            <x-ui.button type="submit">Save Profile</x-ui.button>
        </div>
    </form>
</x-ui.card>
@endsection
