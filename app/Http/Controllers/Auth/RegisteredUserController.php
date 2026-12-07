<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Http\Requests\Auth\RegisterRequest;
use App\Models\Client;
use App\Models\Role;
use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\DB;
use Illuminate\View\View;

class RegisteredUserController extends Controller
{
    public function create(): View
    {
        return view('auth.register');
    }

    public function store(RegisterRequest $request): RedirectResponse
    {
        // El cliente se identifica por el host (subdominio) desde el que se registra.
        $client = Client::where('client_subdomain', $request->getHost())
            ->where('status', true)
            ->first();

        if (! $client) {
            return back()
                ->withInput($request->safe()->only(['firstname', 'lastname', 'email']))
                ->withErrors(['client' => 'Verifique que se ubica en la página correcta.']);
        }

        $role = Role::where('rolename', 'user')->firstOrFail();

        DB::transaction(function () use ($request, $client, $role) {
            $user = new User($request->safe()->only(['firstname', 'lastname', 'email', 'password']));

            // Nuevo registro: deshabilitado hasta que un administrador lo apruebe.
            $user->forceFill([
                'enabled' => false,
                'client_id' => $client->id,
            ])->save();

            $user->roles()->attach($role->id);
        });

        return redirect()->route('login')->with(
            'status',
            'Solicitud recibida con éxito, será atendida en un plazo de ' . config('newlogin.attention_time') . '.'
        );
    }
}
