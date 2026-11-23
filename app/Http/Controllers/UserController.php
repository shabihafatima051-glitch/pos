<?php

namespace App\Http\Controllers;

use App\Http\Requests\UserRequest;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Validation\ValidationException;

class UserController extends Controller
{
    public function index(Request $request)
    {
        $users = User::query()
            ->when(safestr($request->search), fn ($q, $s) => $q->where(
                fn ($q) => $q->where('name', 'like', "%{$s}%")->orWhere('email', 'like', "%{$s}%")
            ))
            ->when(safestr($request->role), fn ($q, $r) => $q->where('role', $r))
            ->latest()
            ->paginate(15)
            ->withQueryString();

        return view('users.index', compact('users'));
    }

    public function create()
    {
        return view('users.create');
    }

    public function store(UserRequest $request)
    {
        User::create($request->validated());

        return redirect()->route('users.index')->with('success', 'User created.');
    }

    public function edit(User $user)
    {
        return view('users.edit', compact('user'));
    }

    public function update(UserRequest $request, User $user)
    {
        $data = $request->validated();

        // Blank password on edit = keep current.
        if (blank($data['password'])) {
            unset($data['password']);
        }

        $this->guardSelfAndLastAdmin($user, $data);

        $user->update($data);

        return redirect()->route('users.index')->with('success', 'User updated.');
    }

    public function destroy(Request $request, User $user)
    {
        $this->guardSelfAndLastAdmin($user, ['deleting' => true]);

        if ($user->sales()->exists() || $user->purchases()->exists()) {
            return back()->with('error',
                "Cannot delete {$user->name} — they have sales/purchase history. Deactivate the account instead.");
        }

        $user->delete();

        return redirect()->route('users.index')->with('success', 'User deleted.');
    }

    /**
     * Business rules (§5.2):
     * - An admin cannot deactivate, demote, or delete their own account.
     * - At least one active admin must exist at all times.
     */
    private function guardSelfAndLastAdmin(User $user, array $data): void
    {
        $isSelf = $user->id === request()->user()->id;
        $demoting = isset($data['role']) && $data['role'] !== User::ROLE_ADMIN;
        $deactivating = isset($data['is_active']) && ! $data['is_active'];
        $deleting = $data['deleting'] ?? false;

        if ($isSelf && ($demoting || $deactivating || $deleting)) {
            throw ValidationException::withMessages([
                'is_active' => 'You cannot deactivate, demote, or delete your own account.',
            ]);
        }

        if ($user->isAdmin() && $user->is_active && ($demoting || $deactivating || $deleting)) {
            $otherActiveAdmins = User::where('role', User::ROLE_ADMIN)
                ->where('is_active', true)
                ->where('id', '!=', $user->id)
                ->exists();

            if (! $otherActiveAdmins) {
                throw ValidationException::withMessages([
                    'role' => 'At least one active admin account is required.',
                ]);
            }
        }
    }
}
