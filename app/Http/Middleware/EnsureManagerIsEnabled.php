<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Symfony\Component\HttpFoundation\Response;

/** Si otro gestor desactiva esta cuenta mientras está conectada, se cierra su sesión. */
class EnsureManagerIsEnabled
{
    public function handle(Request $request, Closure $next): Response
    {
        $manager = Auth::guard('manager')->user();

        if ($manager && ! $manager->enabled) {
            Auth::guard('manager')->logout();
            $request->session()->invalidate();
            $request->session()->regenerateToken();

            return redirect()->route('manager.login')->withErrors([
                'email' => 'Tu cuenta fue desactivada. Contacta con otro gestor de la plataforma.',
            ]);
        }

        return $next($request);
    }
}
