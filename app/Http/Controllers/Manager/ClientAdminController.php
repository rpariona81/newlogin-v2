<?php

namespace App\Http\Controllers\Manager;

use App\Http\Controllers\Controller;
use App\Http\Requests\Manager\ClientAdminRequest;
use App\Models\Client;
use App\Models\Role;
use App\Models\User;
use App\Support\ClientSchema;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Password;
use Illuminate\Support\Str;
use Illuminate\View\View;

/** Administradores (rol "admin") de una institución. */
class ClientAdminController extends Controller
{
    /** Administradores de ESA institución: un id de otra institución en la URL devuelve 404. */
    private function admins(Client $client): Builder
    {
        return User::query()->ofClient($client->id)->withRole('admin');
    }

    private function client(string $client): Client
    {
        $institution = Client::findOrFail($client);
        ClientSchema::setForClient($institution);
        return $institution;
    }

    public function index(Request $request, string $client): View
    {
        $institution = $this->client($client);

        $admins = $this->admins($institution)
            ->search($request->query('q'))
            ->orderBy('firstname')
            ->orderBy('lastname')
            ->paginate(15)
            ->withQueryString();

        return view('manager.clients.admins.index', ['client' => $institution, 'admins' => $admins]);
    }

    public function create(string $client): View
    {
        $institution = Client::findOrFail($client);
        ClientSchema::setForClient($institution);
        return view('manager.clients.admins.create', ['client' => $institution]);
    }

    public function store(ClientAdminRequest $request, string $client): RedirectResponse
    {
        $institution = $this->client($client);
        $hasPassword = $request->filled('password');

        $role = Role::where('rolename', 'admin')->firstOrFail();

        $admin = DB::transaction(function () use ($request, $institution, $role, $hasPassword) {
            $user = new User($request->safe()->only(['firstname', 'lastname', 'email']));
            // Sin contraseña: una aleatoria que nadie conoce + invitación por correo
            $user->password = $hasPassword ? $request->validated('password') : Str::random(40);
            $user->forceFill([
                'enabled' => true,
                'approval_status' => User::STATUS_APPROVED,
                'reviewed_at' => now(),
                'client_id' => $institution->id,
            ])->save();

            $user->roles()->attach($role->id);

            return $user;
        });

        $route = redirect()->route('manager.clients.admins.index', $institution);

        if ($hasPassword) {
            return $route->with('success', "Se creó a {$admin->full_name}. Comparte la contraseña inicial por un canal seguro.");
        }

        return $route->with($this->sendInvitation($admin)
            ? ['success' => "Se creó a {$admin->full_name} y se le envió una invitación para crear su contraseña."]
            : ['error' => "Se creó a {$admin->full_name}, pero no se pudo enviar el correo. Usa «Enviar enlace» más tarde."]);
    }

    public function edit(string $client, string $admin): View
    {
        $institution = $this->client($client);

        return view('manager.clients.admins.edit', [
            'client' => $institution,
            'admin' => $this->admins($institution)->findOrFail($admin),
        ]);
    }

    public function update(ClientAdminRequest $request, string $client, string $admin): RedirectResponse
    {
        $institution = $this->client($client);
        $target = $this->admins($institution)->findOrFail($admin);

        $target->fill($request->validated())->save();

        return redirect()
            ->route('manager.clients.admins.index', $institution)
            ->with('success', "Se actualizaron los datos de {$target->full_name}.");
    }

    public function enable(string $client, string $admin): RedirectResponse
    {
        $institution = $this->client($client);
        $target = $this->admins($institution)->findOrFail($admin);
        $target->enable();

        return back()->with('success', "{$target->full_name} fue activado.");
    }

    public function disable(string $client, string $admin): RedirectResponse
    {
        $institution = $this->client($client);
        $target = $this->admins($institution)->findOrFail($admin);
        $target->disable();

        return back()->with('success', "{$target->full_name} fue suspendido.");
    }

    public function sendPasswordReset(string $client, string $admin): RedirectResponse
    {
        $institution = $this->client($client);
        $target = $this->admins($institution)->findOrFail($admin);

        return back()->with($this->sendInvitation($target)
            ? ['success' => "Se envió un enlace de restablecimiento a {$target->email}."]
            : ['error' => 'Espera unos minutos antes de enviar otro enlace, o revisa la configuración de correo.']);
    }

    private function sendInvitation(User $user): bool
    {
        try {
            return Password::broker('users')->sendResetLink(['email' => $user->email]) === Password::RESET_LINK_SENT;
        } catch (\Throwable $e) {
            report($e);

            return false;
        }
    }
}
