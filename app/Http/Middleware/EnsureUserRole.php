<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Symfony\Component\HttpFoundation\Response;

class EnsureUserRole
{
    /**
     * Allow only active users of the given role; deactivated accounts are signed out immediately.
     *
     * @param  Closure(Request): (Response)  $next
     */
    public function handle(Request $request, Closure $next, string $role): Response
    {
        $user = $request->user();
        $loginRoute = $role === 'admin' ? 'admin.login' : 'login';

        if (! $user || $user->role->value !== $role) {
            return redirect()->route($loginRoute);
        }

        if (! $user->is_active) {
            Auth::logout();
            $request->session()->invalidate();
            $request->session()->regenerateToken();

            return redirect()->route($loginRoute)->withErrors([
                'login' => 'Your account is inactive. Please contact the admin.',
            ]);
        }

        return $next($request);
    }
}
