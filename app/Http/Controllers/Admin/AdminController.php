<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Database\Eloquent\Builder;

abstract class AdminController extends Controller
{
    /**
     * Usuarios (rol "user") del MISMO cliente del administrador conectado.
     * Todas las consultas y búsquedas por id del panel parten de aquí, así un admin
     * nunca puede ver ni modificar usuarios de otro cliente aunque cambie el id en la URL.
     */
    protected function managedUsers(): Builder
    {
        return User::query()
            ->ofClient(auth()->user()->client_id)
            ->withRole('user');
    }
}
