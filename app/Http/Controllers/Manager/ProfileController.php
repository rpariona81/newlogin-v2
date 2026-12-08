<?php

namespace App\Http\Controllers\Manager;

use App\Http\Controllers\Controller;
use App\Http\Requests\Manager\UpdateManagerPasswordRequest;
use App\Http\Requests\Admin\UpdateProfileRequest;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Illuminate\View\View;

/** Perfil del gestor conectado. Usa siempre $request->user('manager'): el guard por defecto es "web". */
class ProfileController extends Controller
{
    public function show(Request $request): View
    {
        return view('manager.profile.show', ['user' => $request->user('manager')]);
    }

    public function update(UpdateProfileRequest $request): RedirectResponse
    {
        $manager = $request->user('manager');
        $manager->fill($request->validated());

        if (! $manager->isDirty()) {
            return back()->with('status', 'No hay cambios que guardar.');
        }

        $manager->save();

        return back()->with('success', 'Tus datos se actualizaron correctamente.');
    }

    public function updatePassword(UpdateManagerPasswordRequest $request): RedirectResponse
    {
        $manager = $request->user('manager');

        $manager->forceFill([
            'password' => $request->validated('password'), // el cast 'hashed' la encripta
            'remember_token' => Str::random(60),
        ])->save();

        $request->session()->regenerate();

        return back()->with('success', 'Contraseña actualizada.');
    }
}
