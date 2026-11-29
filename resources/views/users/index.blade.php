@extends('layouts.app')

@section('title', 'Users')

@section('header')
    <x-ui.breadcrumbs :items="[['label' => 'Users']]" />
    <h1 class="mt-1 text-lg font-semibold text-slate-900">Users</h1>
@endsection

@section('content')
<x-ui.card :padding="false">
    <div class="flex flex-col gap-3 border-b border-slate-200 p-4 sm:flex-row sm:items-center sm:justify-between">
        <form x-validate method="GET" class="flex flex-1 items-center gap-2">
            <input type="search" name="search" value="{{ reqstr('search') }}"
                   placeholder="Search name or email…"
                   class="w-full max-w-xs rounded-lg border border-slate-300 px-3 py-2 text-sm shadow-sm focus:border-primary-500 focus:outline-none focus:ring-2 focus:ring-primary-500/20">
            <select name="role" class="rounded-lg border border-slate-300 px-3 py-2 text-sm shadow-sm focus:border-primary-500 focus:outline-none focus:ring-2 focus:ring-primary-500/20">
                <option value="">All roles</option>
                <option value="admin" @selected(request('role') === 'admin')>Admin</option>
                <option value="cashier" @selected(request('role') === 'cashier')>Cashier</option>
            </select>
            <x-ui.button type="submit" variant="secondary" size="md">Filter</x-ui.button>
        </form>
        <x-ui.button href="{{ route('users.create') }}">
            <x-heroicon-o-plus class="h-4 w-4" /> Add User
        </x-ui.button>
    </div>

    @if ($users->isEmpty())
        <x-ui.empty-state icon="o-users" title="No users found"
            message="Try a different search, or add a new staff account." />
    @else
        <x-ui.table class="rounded-none border-0 shadow-none">
            <x-slot:head>
                <x-ui.th>Name</x-ui.th>
                <x-ui.th>Email</x-ui.th>
                <x-ui.th>Phone</x-ui.th>
                <x-ui.th>Role</x-ui.th>
                <x-ui.th>Status</x-ui.th>
                <x-ui.th align="right">Actions</x-ui.th>
            </x-slot:head>

            @foreach ($users as $user)
                <tr class="hover:bg-slate-50">
                    <x-ui.td>
                        <div class="flex items-center gap-2.5">
                            <div class="flex h-8 w-8 shrink-0 items-center justify-center rounded-full bg-primary-100 text-xs font-semibold text-primary-700">
                                {{ strtoupper(substr($user->name, 0, 2)) }}
                            </div>
                            <span class="font-medium text-slate-900">{{ $user->name }}</span>
                        </div>
                    </x-ui.td>
                    <x-ui.td>{{ $user->email }}</x-ui.td>
                    <x-ui.td>{{ $user->phone ?? '—' }}</x-ui.td>
                    <x-ui.td>
                        <x-ui.badge :variant="$user->isAdmin() ? 'primary' : 'slate'">{{ ucfirst($user->role) }}</x-ui.badge>
                    </x-ui.td>
                    <x-ui.td>
                        <x-ui.badge :variant="$user->is_active ? 'success' : 'danger'">
                            {{ $user->is_active ? 'Active' : 'Inactive' }}
                        </x-ui.badge>
                    </x-ui.td>
                    <x-ui.td align="right">
                        <div class="flex items-center justify-end gap-1">
                            <x-ui.button variant="ghost" size="sm" href="{{ route('users.edit', $user) }}">
                                <x-heroicon-o-pencil-square class="h-4 w-4" />
                            </x-ui.button>
                            @if ($user->id !== auth()->id())
                                <form x-validate method="POST" action="{{ route('users.destroy', $user) }}"
                                      data-confirm="Delete {{ $user->name }}? Users with sales history cannot be deleted.">
                                    @csrf @method('DELETE')
                                    <x-ui.button type="submit" variant="ghost" size="sm" class="text-danger-600">
                                        <x-heroicon-o-trash class="h-4 w-4" />
                                    </x-ui.button>
                                </form>
                            @endif
                        </div>
                    </x-ui.td>
                </tr>
            @endforeach
        </x-ui.table>

        <div class="border-t border-slate-200 p-4">
            {{ $users->links() }}
        </div>
    @endif
</x-ui.card>
@endsection
