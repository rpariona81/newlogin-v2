<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Symfony\Component\HttpFoundation\Response;

/**
 * Uso: Route::middleware(['auth', 'role:admin'])  o  role:admin,user
 */
class EnsureUserHasRole
{
    public function handle(Request $request, Closure $next, string ...$roles): Response
    {
        $user = $request->user();

        // Si un administrador desactiva la cuenta mientras el usuario está conectado, se cierra su sesión.
        if (! $user->enabled) {
            Auth::guard('web')->logout();
            $request->session()->invalidate();
            $request->session()->regenerateToken();

            return redirect()->route('login')->withErrors([
                'email' => 'Tu cuenta fue desactivada. Contacta con tu administrador.',
            ]);
        }

        abort_unless($user->roles()->whereIn('rolename', $roles)->exists(), 403);

        return $next($request);
    }
}
