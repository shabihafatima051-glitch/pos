<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'Dashboard') — {{ $store->store_name }}</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="min-h-screen bg-background font-sans text-slate-900 antialiased">

@php
    $user = auth()->user();
    $openShift = $user?->openShift();

    $navGroups = [
        ['label' => null, 'items' => [
            ['label' => 'Dashboard', 'icon' => 'o-squares-2x2', 'route' => 'dashboard', 'pattern' => 'dashboard', 'roles' => ['admin', 'cashier']],
            ['label' => 'POS', 'icon' => 'o-shopping-cart', 'route' => 'pos.index', 'pattern' => 'pos.*', 'roles' => ['admin', 'cashier']],
            ['label' => 'Held Sales', 'icon' => 'o-pause-circle', 'route' => 'held-sales.index', 'pattern' => 'held-sales.*', 'roles' => ['admin', 'cashier']],
            ['label' => 'Sales', 'icon' => 'o-receipt-percent', 'route' => 'sales.index', 'pattern' => 'sales.*', 'roles' => ['admin', 'cashier']],
        ]],
        ['label' => 'Inventory', 'items' => [
            ['label' => 'Products', 'icon' => 'o-cube', 'route' => 'products.index', 'pattern' => 'products.*', 'roles' => ['admin', 'cashier']],
            ['label' => 'Categories', 'icon' => 'o-tag', 'route' => 'categories.index', 'pattern' => 'categories.*', 'roles' => ['admin']],
            ['label' => 'Stock Adjustments', 'icon' => 'o-arrows-right-left', 'route' => 'stock-adjustments.index', 'pattern' => 'stock-adjustments.*', 'roles' => ['admin']],
        ]],
        ['label' => 'Procurement', 'items' => [
            ['label' => 'Purchases', 'icon' => 'o-truck', 'route' => 'purchases.index', 'pattern' => 'purchases.*', 'roles' => ['admin']],
            ['label' => 'Suppliers', 'icon' => 'o-building-office-2', 'route' => 'suppliers.index', 'pattern' => 'suppliers.*', 'roles' => ['admin']],
        ]],
        ['label' => 'People', 'items' => [
            ['label' => 'Customers', 'icon' => 'o-users', 'route' => 'customers.index', 'pattern' => 'customers.*', 'roles' => ['admin', 'cashier']],
        ]],
        ['label' => 'Finance', 'items' => [
            ['label' => 'Expenses', 'icon' => 'o-banknotes', 'route' => 'expenses.index', 'pattern' => 'expenses.*', 'roles' => ['admin']],
            ['label' => 'Shifts', 'icon' => 'o-clock', 'route' => 'shifts.index', 'pattern' => 'shifts.*', 'roles' => ['admin', 'cashier']],
        ]],
        ['label' => 'Admin', 'items' => [
            ['label' => 'Reports', 'icon' => 'o-chart-bar', 'route' => 'reports.index', 'pattern' => 'reports.*', 'roles' => ['admin']],
            ['label' => 'Users', 'icon' => 'o-user-group', 'route' => 'users.index', 'pattern' => 'users.*', 'roles' => ['admin']],
            ['label' => 'Settings', 'icon' => 'o-cog-6-tooth', 'route' => 'settings.edit', 'pattern' => 'settings.*', 'roles' => ['admin']],
        ]],
    ];
@endphp

<div x-data="{ collapsed: localStorage.getItem('sidebar') === '1', mobileOpen: false, ready: false }"
     x-init="$watch('collapsed', v => localStorage.setItem('sidebar', v ? '1' : '0')); $nextTick(() => ready = true)">

    {{-- ============ SIDEBAR (desktop) ============ --}}
    <aside class="fixed inset-y-0 left-0 z-40 hidden flex-col bg-sidebar lg:flex print:hidden"
           :class="[collapsed ? 'w-20' : 'w-64', ready && 'transition-[width] duration-200']">

        <div class="flex h-16 items-center gap-3 border-b border-white/10 px-5" :class="collapsed && 'justify-center px-0'">
            @if ($store->store_logo)
                <img src="{{ Storage::url($store->store_logo) }}" alt="" class="h-8 w-8 shrink-0 rounded-lg object-cover">
            @else
                <div class="flex h-8 w-8 shrink-0 items-center justify-center rounded-lg bg-primary-600 text-sm font-bold text-white">
                    {{ strtoupper(substr($store->store_name, 0, 1)) }}
                </div>
            @endif
            <span x-show="!collapsed" x-cloak class="truncate text-sm font-semibold text-white">{{ $store->store_name }}</span>
        </div>

        <nav class="flex-1 space-y-5 overflow-y-auto px-3 py-4">
            @foreach ($navGroups as $group)
                @php $items = array_filter($group['items'], fn ($i) => in_array($user->role, $i['roles'])); @endphp
                @if ($items)
                    <div>
                        @if ($group['label'])
                            <p x-show="!collapsed" x-cloak class="mb-1.5 px-3 text-[11px] font-semibold uppercase tracking-wider text-slate-500">
                                {{ $group['label'] }}
                            </p>
                        @endif
                        <ul class="space-y-0.5">
                            @foreach ($items as $item)
                                @php
                                    $active = request()->routeIs($item['pattern']);
                                    $href = Route::has($item['route']) ? route($item['route']) : '#';
                                @endphp
                                <li>
                                    <a href="{{ $href }}" title="{{ $item['label'] }}"
                                       @class([
                                           'group flex items-center gap-3 rounded-lg px-3 py-2 text-sm font-medium transition-colors',
                                           'bg-primary-600/15 text-primary-300' => $active,
                                           'text-slate-400 hover:bg-white/5 hover:text-white' => ! $active,
                                       ])
                                       :class="collapsed && 'justify-center px-0'">
                                        <x-dynamic-component :component="'heroicon-'.$item['icon']" class="h-5 w-5 shrink-0" />
                                        <span x-show="!collapsed" x-cloak>{{ $item['label'] }}</span>
                                    </a>
                                </li>
                            @endforeach
                        </ul>
                    </div>
                @endif
            @endforeach
        </nav>

        <button type="button" x-on:click="collapsed = !collapsed"
                class="hidden items-center justify-center gap-2 border-t border-white/10 px-3 py-3 text-xs font-medium text-slate-400 hover:text-white lg:flex">
            <x-heroicon-o-chevron-double-left class="h-4 w-4 transition-transform" x-bind:class="collapsed && 'rotate-180'" />
            <span x-show="!collapsed" x-cloak>Collapse</span>
        </button>
    </aside>

    {{-- ============ SIDEBAR (mobile drawer) ============ --}}
    <div x-show="mobileOpen" x-cloak class="fixed inset-0 z-50 lg:hidden">
        <div x-show="mobileOpen" x-transition.opacity class="fixed inset-0 bg-slate-900/60" x-on:click="mobileOpen = false"></div>
        <aside x-show="mobileOpen"
               x-transition:enter="transition ease-out duration-200"
               x-transition:enter-start="-translate-x-full"
               x-transition:enter-end="translate-x-0"
               x-transition:leave="transition ease-in duration-150"
               x-transition:leave-start="translate-x-0"
               x-transition:leave-end="-translate-x-full"
               class="fixed inset-y-0 left-0 flex w-64 flex-col bg-sidebar">
            <div class="flex h-16 items-center justify-between border-b border-white/10 px-5">
                <span class="text-sm font-semibold text-white">{{ $store->store_name }}</span>
                <button x-on:click="mobileOpen = false" class="text-slate-400 hover:text-white">
                    <x-heroicon-o-x-mark class="h-6 w-6" />
                </button>
            </div>
            <nav class="flex-1 space-y-5 overflow-y-auto px-3 py-4">
                @foreach ($navGroups as $group)
                    @php $items = array_filter($group['items'], fn ($i) => in_array($user->role, $i['roles'])); @endphp
                    @if ($items)
                        <div>
                            @if ($group['label'])
                                <p class="mb-1.5 px-3 text-[11px] font-semibold uppercase tracking-wider text-slate-500">{{ $group['label'] }}</p>
                            @endif
                            <ul class="space-y-0.5">
                                @foreach ($items as $item)
                                    @php
                                        $active = request()->routeIs($item['pattern']);
                                        $href = Route::has($item['route']) ? route($item['route']) : '#';
                                    @endphp
                                    <li>
                                        <a href="{{ $href }}" x-on:click="mobileOpen = false"
                                           @class([
                                               'flex items-center gap-3 rounded-lg px-3 py-2 text-sm font-medium',
                                               'bg-primary-600/15 text-primary-300' => $active,
                                               'text-slate-400 hover:bg-white/5 hover:text-white' => ! $active,
                                           ])>
                                            <x-dynamic-component :component="'heroicon-'.$item['icon']" class="h-5 w-5 shrink-0" />
                                            {{ $item['label'] }}
                                        </a>
                                    </li>
                                @endforeach
                            </ul>
                        </div>
                    @endif
                @endforeach
            </nav>
        </aside>
    </div>

    {{-- ============ MAIN ============ --}}
    <div class="flex min-h-screen flex-col print:pl-0" :class="[collapsed ? 'lg:pl-20' : 'lg:pl-64', ready && 'transition-[padding] duration-200']">

        {{-- Top bar --}}
        <header class="sticky top-0 z-30 flex h-16 items-center gap-3 border-b border-slate-200 bg-white/95 px-4 backdrop-blur sm:px-6 print:hidden">
            <button type="button" class="rounded-lg p-2 text-slate-500 hover:bg-slate-100 lg:hidden"
                    x-on:click="mobileOpen = true" aria-label="Open menu">
                <x-heroicon-o-bars-3 class="h-6 w-6" />
            </button>

            <div class="min-w-0 flex-1">
                @yield('header')
            </div>

            @if ($user->isCashier())
                @if ($openShift)
                    <x-ui.badge variant="success">
                        <x-heroicon-o-clock class="mr-1 h-3.5 w-3.5" /> Shift open
                    </x-ui.badge>
                @else
                    <x-ui.badge variant="warning">
                        <x-heroicon-o-clock class="mr-1 h-3.5 w-3.5" /> No shift
                    </x-ui.badge>
                @endif
            @endif

            {{-- User menu --}}
            <div x-data="{ open: false }" class="relative">
                <button type="button" x-on:click="open = !open"
                        class="flex items-center gap-2.5 rounded-lg p-1.5 hover:bg-slate-100">
                    @if ($user->avatar)
                        <img src="{{ Storage::url($user->avatar) }}" class="h-8 w-8 rounded-full object-cover" alt="">
                    @else
                        <div class="flex h-8 w-8 items-center justify-center rounded-full bg-primary-100 text-xs font-semibold text-primary-700">
                            {{ strtoupper(substr($user->name, 0, 2)) }}
                        </div>
                    @endif
                    <div class="hidden text-left sm:block">
                        <p class="text-sm font-medium text-slate-800">{{ $user->name }}</p>
                        <p class="text-xs capitalize text-slate-500">{{ $user->role }}</p>
                    </div>
                    <x-heroicon-o-chevron-down class="hidden h-4 w-4 text-slate-400 sm:block" />
                </button>

                <div x-show="open" x-cloak x-on:click.outside="open = false"
                     x-transition class="absolute right-0 mt-1 w-44 rounded-xl border border-slate-200 bg-white py-1 shadow-lg">
                    <a href="{{ Route::has('profile.edit') ? route('profile.edit') : '#' }}"
                       class="flex items-center gap-2 px-4 py-2 text-sm text-slate-700 hover:bg-slate-50">
                        <x-heroicon-o-user class="h-4 w-4 text-slate-400" /> Profile
                    </a>
                    <form x-validate method="POST" action="{{ route('logout') }}">
                        @csrf
                        <button type="submit" class="flex w-full items-center gap-2 px-4 py-2 text-left text-sm text-danger-600 hover:bg-danger-50">
                            <x-heroicon-o-arrow-right-on-rectangle class="h-4 w-4" /> Log out
                        </button>
                    </form>
                </div>
            </div>
        </header>

        {{-- Page content --}}
        <main class="flex-1 p-4 sm:p-6 print:p-0">
            @hasSection('breadcrumbs')
                <div class="mb-4">@yield('breadcrumbs')</div>
            @endif
            @yield('content')
        </main>
    </div>
</div>

<x-ui.feedback />
</body>
</html>
