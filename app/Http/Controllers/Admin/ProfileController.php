<?php

namespace App\Http\Controllers\Admin;

use App\Http\Requests\Admin\UpdatePasswordRequest;
use App\Http\Requests\Admin\UpdateProfileRequest;
use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use Illuminate\View\View;

/** Perfil del administrador conectado: datos personales y cambio de contraseña. */
class ProfileController extends AdminController
{
    public function show(Request $request): View
    {
        return view('admin.profile.show', [
            'user' => $request->user()->load('client'),
        ]);
    }

    public function update(UpdateProfileRequest $request): RedirectResponse
    {
        $user = $request->user();
        $user->fill($request->validated());

        if (! $user->isDirty()) {
            return back()->with('status', 'No hay cambios que guardar.');
        }

        $user->save();

        return back()->with('success', 'Tus datos se actualizaron correctamente.');
    }

    public function updatePassword(UpdatePasswordRequest $request): RedirectResponse
    {
        $user = $request->user();

        // El cast 'hashed' del modelo encripta la contraseña. remember_token se renueva para
        // invalidar cualquier cookie de "recordarme" anterior.
        $user->forceFill([
            'password' => $request->validated('password'),
            'remember_token' => Str::random(60),
        ])->save();

        $this->closeOtherSessions($user, $request);
        $request->session()->regenerate();

        return back()->with('success', 'Contraseña actualizada. Se cerraron tus otras sesiones abiertas.');
    }

    /** Si alguien tenía la contraseña anterior, su sesión deja de valer al cambiarla. */
    private function closeOtherSessions(User $user, Request $request): void
    {
        if (config('session.driver') !== 'database') {
            return;
        }

        DB::connection(config('session.connection'))
            ->table(config('session.table', 'sessions'))
            ->where('user_id', $user->getAuthIdentifier())
            ->where('id', '!=', $request->session()->getId())
            ->delete();
    }
}
