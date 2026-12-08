<?php

namespace App\Http\Controllers\Manager\Auth;

use App\Http\Controllers\Controller;
use App\Http\Requests\Auth\ResetPasswordRequest;
use App\Models\Manager;
use Illuminate\Auth\Events\PasswordReset;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Password;
use Illuminate\Support\Str;
use Illuminate\View\View;

class NewPasswordController extends Controller
{
    public function create(Request $request): View
    {
        return view('manager.auth.reset', [
            'token' => $request->route('token'),
            'email' => $request->query('email'),
        ]);
    }

    public function store(ResetPasswordRequest $request): RedirectResponse
    {
        $status = Password::broker('managers')->reset(
            $request->only('email', 'password', 'password_confirmation', 'token'),
            function (Manager $manager) use ($request) {
                $manager->forceFill([
                    'password' => $request->string('password')->toString(), // el cast 'hashed' la encripta
                    'remember_token' => Str::random(60),
                ])->save();

                event(new PasswordReset($manager));
            }
        );

        if ($status === Password::PASSWORD_RESET) {
            return redirect()->route('manager.login')->with('status', 'Tu contraseña fue actualizada. Ya puedes iniciar sesión.');
        }

        $message = match ($status) {
            Password::RESET_THROTTLED => 'Espera unos minutos antes de volver a intentarlo.',
            default => 'El enlace no es válido o ya expiró. Solicita uno nuevo.',
        };

        return back()->withInput($request->only('email'))->withErrors(['email' => $message]);
    }
}
