{{-- Included by customers/create + edit; expects optional $customer. --}}
<div class="grid gap-5 sm:grid-cols-2">
    <x-ui.input label="Name" name="name" required
        :value="$customer?->name" placeholder="e.g. Fatima Khan"  minlength="2" maxlength="50"  hint="Max 50 characters" />

    <x-ui.input label="Phone" name="phone" required
        :value="$customer?->phone" pattern="[0-9]{10,15}" placeholder="03001234567" hint="10–15 digits, unique" />

    <x-ui.input label="Email" name="email" type="email"
        :value="$customer?->email" placeholder="Optional"  maxlength="255" />

    <x-ui.textarea label="Address" name="address"
        :value="$customer?->address" placeholder="Optional"  maxlength="255" />
</div>
