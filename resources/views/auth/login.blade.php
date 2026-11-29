@extends('layouts.guest')

@section('title', 'Sign in')

@section('content')
<div class="flex min-h-screen">
    {{-- Brand panel --}}
    <div class="hidden w-1/2 flex-col justify-between bg-gradient-to-br from-primary-700 via-primary-800 to-slate-900 p-10 lg:flex">
        <div class="flex items-center gap-3">
            <div class="flex h-10 w-10 items-center justify-center rounded-xl bg-white/15 text-lg font-bold text-white">
                {{ strtoupper(substr($store->store_name, 0, 1)) }}
            </div>
            <span class="text-lg font-semibold text-white">{{ $store->store_name }}</span>
        </div>

        <div>
            <h1 class="text-3xl font-bold leading-tight text-white">
                Sell faster.<br>Track everything.
            </h1>
            <p class="mt-4 max-w-md text-primary-200">
                Point of sale, inventory, purchases and reports — all in one place.
            </p>
            <ul class="mt-8 space-y-3 text-sm text-primary-100">
                <li class="flex items-center gap-2.5">
                    <x-heroicon-o-check-circle class="h-5 w-5 text-primary-300" /> Fast, keyboard-friendly billing
                </li>
                <li class="flex items-center gap-2.5">
                    <x-heroicon-o-check-circle class="h-5 w-5 text-primary-300" /> Real-time stock tracking
                </li>
                <li class="flex items-center gap-2.5">
                    <x-heroicon-o-check-circle class="h-5 w-5 text-primary-300" /> Sales, expense & shift reports
                </li>
            </ul>
        </div>

        <p class="text-xs text-primary-300/70">&copy; {{ date('Y') }} {{ $store->store_name }}</p>
    </div>

    {{-- Form panel --}}
    <div class="flex flex-1 items-center justify-center p-6 sm:p-10">
        <div class="w-full max-w-sm">
            <div class="mb-8 lg:hidden">
                <div class="flex h-10 w-10 items-center justify-center rounded-xl bg-primary-600 text-lg font-bold text-white">
                    {{ strtoupper(substr($store->store_name, 0, 1)) }}
                </div>
                <h1 class="mt-4 text-xl font-bold text-slate-900">{{ $store->store_name }}</h1>
            </div>

            <h2 class="text-2xl font-bold text-slate-900">Welcome back</h2>
            <p class="mt-1 text-sm text-slate-500">Sign in to your account to continue.</p>

            <form x-validate method="POST" action="{{ route('login') }}" class="mt-8 space-y-5">
                @csrf

                <x-ui.input
                    label="Email address" name="email" type="email"
                    required autofocus autocomplete="email"
                    placeholder="you@example.com" />

                <x-ui.input
                    label="Password" name="password" type="password"
                    required autocomplete="current-password"
                    placeholder="••••••••" />

                <div class="flex items-center justify-between">
                    <label class="flex items-center gap-2 text-sm text-slate-600">
                        <input type="checkbox" name="remember" value="1"
                               class="h-4 w-4 rounded border-slate-300 text-primary-600 focus:ring-primary-500">
                        Remember me
                    </label>
                </div>

                <x-ui.button type="submit" class="w-full" loading="Signing in…">Sign in</x-ui.button>
            </form>
        </div>
    </div>
</div>
@endsection
