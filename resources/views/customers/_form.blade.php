{{-- Included by customers/create + edit; expects optional $customer. --}}
<div class="grid gap-5 sm:grid-cols-2">
    <x-ui.input label="Name" name="name" required
        :value="$customer?->name" placeholder="e.g. Fatima Khan" />

    <x-ui.input label="Phone" name="phone" required
        :value="$customer?->phone" placeholder="03001234567" hint="10–15 digits, unique" />

    <x-ui.input label="Email" name="email" type="email"
        :value="$customer?->email" placeholder="Optional" />

    <x-ui.textarea label="Address" name="address"
        :value="$customer?->address" placeholder="Optional" />
</div>
