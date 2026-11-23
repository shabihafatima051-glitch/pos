<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class EnsureUserHasRole
{
    /**
     * Allow only users with one of the given roles (e.g. ->middleware('role:admin')).
     * Inactive accounts are rejected even with a valid session.
     */
    public function handle(Request $request, Closure $next, string ...$roles): Response
    {
        $user = $request->user();

        if (! $user || ! $user->is_active) {
            auth()->logout();
            $request->session()->invalidate();
            $request->session()->regenerateToken();

            return redirect()->route('login')
                ->withErrors(['email' => 'Your account is deactivated or signed out.']);
        }

        if ($roles !== [] && ! in_array($user->role, $roles, true)) {
            abort(403);
        }

        return $next($request);
    }
}
