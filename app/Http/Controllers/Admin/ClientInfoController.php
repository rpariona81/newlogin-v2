<?php

namespace App\Http\Controllers\Admin;

use Illuminate\Http\Request;
use Illuminate\View\View;

/**
 * Información de la institución del administrador conectado (solo lectura).
 * Los datos los define el super-administrador de la plataforma, no el administrador del cliente.
 */
class ClientInfoController extends AdminController
{
    public function __invoke(Request $request): View
    {
        $client = $request->user()->client;

        abort_if($client === null, 404);

        return view('admin.client.show', [
            'client' => $client,
            // Usuarios con acceso, para comparar contra el límite de la licencia
            'activeUsers' => $this->managedUsers()->approved()->where('enabled', true)->count(),
        ]);
    }
}
