<?php

namespace App\Http\Middleware;

use App\Support\ClientSchema;
use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

/**
 * Resuelve el cliente por el host (subdominio) y activa su schema de PostgreSQL.
 * Debe ejecutarse antes de cualquier consulta a tablas por cliente (t_users, t_roles, etc.).
 */
class SetClientSchema
{
    public function handle(Request $request, Closure $next): Response
    {
        // El panel de plataforma (/manager) usa tablas globales en public.
        if ($request->is('manager', 'manager/*')) {
            ClientSchema::reset();
            $request->attributes->set('tenantClient', null);

            return $next($request);
        }

        try {
            $client = ClientSchema::setForHost($request->getHost());
        } catch (\Throwable $e) {
            // Si aún no se migró client_schemadb o hay error de schema, caer a public.
            report($e);
            ClientSchema::reset();
            $request->attributes->set('tenantClient', null);

            return $next($request);
        }

        if (! $client) {
            // Sin cliente/schema para este host: se permite pasar para que la ruta responda
            // (login/registro mostrarán el error de cliente no encontrado como antes).
            ClientSchema::reset();
            $request->attributes->set('tenantClient', null);

            return $next($request);
        }

        $request->attributes->set('tenantClient', $client);

        return $next($request);
    }
}
