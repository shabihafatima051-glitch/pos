{{-- Included by users/create + users/edit; expects optional $user. --}}
<div class="grid gap-5 sm:grid-cols-2">
    <x-ui.input label="Full name" name="name" required
        :value="$user?->name" placeholder="e.g. Ali Raza"  minlength="2" maxlength="50"  hint="Max 50 characters" />

    <x-ui.input label="Email" name="email" type="email" required
        :value="$user?->email" placeholder="user@example.com"  maxlength="255" />

    <x-ui.input label="Phone" name="phone"
        :value="$user?->phone" pattern="[0-9]{10,15}" placeholder="03001234567" hint="10–15 digits, optional" />

    <x-ui.select label="Role" name="role" required
        :options="['admin' => 'Admin', 'cashier' => 'Cashier']"
        :value="$user?->role ?? 'cashier'" />

    <x-ui.input :label="$user ? 'New password' : 'Password'" name="password" type="password"
        :required="! $user"
        :hint="$user ? 'Leave blank to keep current password' : 'Min 8 chars with a letter and a number'"  minlength="8" />

    <x-ui.input label="Confirm password" name="password_confirmation" type="password"
        :required="! $user" />

    <label class="flex items-center gap-2.5 sm:col-span-2">
        <input type="hidden" name="is_active" value="0">
        <input type="checkbox" name="is_active" value="1"
               @checked(old('is_active', $user?->is_active ?? true))
               class="h-4 w-4 rounded border-slate-300 text-primary-600 focus:ring-primary-500">
        <span class="text-sm text-slate-700">Active — user can sign in</span>
    </label>
    @error('is_active')<p class="sm:col-span-2 -mt-2 text-sm text-danger-600">{{ $message }}</p>@enderror
</div>
