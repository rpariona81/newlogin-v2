<?php

namespace App\Http\Controllers\Manager;

use App\Http\Controllers\Controller;
use App\Http\Requests\Manager\ManagerRequest;
use App\Models\Manager;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Password;
use Illuminate\Support\Str;
use Illuminate\View\View;

/** Equipo de la plataforma: los gestores (super administradores). */
class TeamController extends Controller
{
    public function index(Request $request): View
    {
        $managers = Manager::query()
            ->search($request->query('q'))
            ->orderBy('firstname')
            ->orderBy('lastname')
            ->paginate(15)
            ->withQueryString();

        return view('manager.team.index', ['managers' => $managers]);
    }

    public function create(): View
    {
        return view('manager.team.create');
    }

    public function store(ManagerRequest $request): RedirectResponse
    {
        $hasPassword = $request->filled('password');

        $manager = new Manager($request->safe()->only(['firstname', 'lastname', 'email']));
        // Sin contraseña: se guarda una aleatoria que nadie conoce y se envía una invitación.
        $manager->password = $hasPassword ? $request->validated('password') : Str::random(40);
        $manager->forceFill(['enabled' => true])->save();

        if ($hasPassword) {
            return redirect()->route('manager.team.index')
                ->with('success', "Se creó a {$manager->full_name}. Comparte la contraseña inicial por un canal seguro.");
        }

        return redirect()->route('manager.team.index')
            ->with($this->sendInvitation($manager)
                ? ['success' => "Se creó a {$manager->full_name} y se le envió una invitación para crear su contraseña."]
                : ['error' => "Se creó a {$manager->full_name}, pero no se pudo enviar el correo. Usa «Enviar enlace» más tarde."]);
    }

    public function edit(string $manager): View
    {
        return view('manager.team.edit', ['manager' => Manager::findOrFail($manager)]);
    }

    public function update(ManagerRequest $request, string $manager): RedirectResponse
    {
        $target = Manager::findOrFail($manager);
        $target->fill($request->validated())->save();

        return redirect()->route('manager.team.index')->with('success', "Se actualizaron los datos de {$target->full_name}.");
    }

    public function enable(string $manager): RedirectResponse
    {
        $target = Manager::findOrFail($manager);
        $target->enable();

        return back()->with('success', "{$target->full_name} fue activado.");
    }

    public function disable(Request $request, string $manager): RedirectResponse
    {
        $target = Manager::findOrFail($manager);

        // Evita quedarse sin acceso desactivándose a uno mismo
        if ($target->is($request->user('manager'))) {
            return back()->with('error', 'No puedes suspender tu propia cuenta.');
        }

        $target->disable();

        return back()->with('success', "{$target->full_name} fue suspendido.");
    }

    public function sendPasswordReset(string $manager): RedirectResponse
    {
        $target = Manager::findOrFail($manager);

        return back()->with($this->sendInvitation($target)
            ? ['success' => "Se envió un enlace de restablecimiento a {$target->email}."]
            : ['error' => 'Espera unos minutos antes de enviar otro enlace, o revisa la configuración de correo.']);
    }

    /** Envía el enlace de "crear/restablecer contraseña". Devuelve false si no se pudo. */
    private function sendInvitation(Manager $manager): bool
    {
        try {
            return Password::broker('managers')->sendResetLink(['email' => $manager->email]) === Password::RESET_LINK_SENT;
        } catch (\Throwable $e) {
            report($e);

            return false;
        }
    }
}
