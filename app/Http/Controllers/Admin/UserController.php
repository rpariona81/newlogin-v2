<?php

namespace App\Http\Controllers\Admin;

use App\Http\Requests\Admin\UpdateUserRequest;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Password;
use Illuminate\View\View;

class UserController extends AdminController
{
    public function index(Request $request): View
    {
        $estado = in_array($request->query('estado'), ['active', 'suspended'], true)
            ? $request->query('estado')
            : 'all';

        $users = $this->managedUsers()
            ->approved()
            ->when($estado === 'active', fn ($q) => $q->where('enabled', true))
            ->when($estado === 'suspended', fn ($q) => $q->where('enabled', false))
            ->search($request->query('q'))
            ->latest('updated_at')
            ->paginate(15)
            ->withQueryString();

        return view('admin.users.index', ['users' => $users, 'estado' => $estado]);
    }

    public function edit(string $user): View
    {
        return view('admin.users.edit', [
            'user' => $this->managedUsers()->approved()->findOrFail($user),
        ]);
    }

    public function update(UpdateUserRequest $request, string $user): RedirectResponse
    {
        $target = $this->managedUsers()->approved()->findOrFail($user);
        $target->fill($request->validated())->save();

        return redirect()
            ->route('admin.users.edit', $target)
            ->with('success', "Se actualizaron los datos de {$target->full_name}.");
    }

    public function enable(string $user): RedirectResponse
    {
        $target = $this->managedUsers()->approved()->findOrFail($user);
        $target->enable();

        return back()->with('success', "{$target->full_name} fue activado.");
    }

    public function disable(string $user): RedirectResponse
    {
        $target = $this->managedUsers()->approved()->findOrFail($user);
        $target->disable();

        return back()->with('success', "{$target->full_name} fue suspendido.");
    }

    /**
     * Reemplaza al antiguo "ver/cambiar contraseña" del admin: el administrador nunca ve ni
     * define la contraseña; el usuario recibe un enlace para elegir la suya.
     */
    public function sendPasswordReset(string $user): RedirectResponse
    {
        $target = $this->managedUsers()->approved()->findOrFail($user);

        $status = Password::sendResetLink(['email' => $target->email]);

        if ($status === Password::RESET_THROTTLED) {
            return back()->with('error', 'Espera unos minutos antes de enviar otro enlace a este usuario.');
        }

        return back()->with('success', "Se envió un enlace de restablecimiento a {$target->email}.");
    }
}
