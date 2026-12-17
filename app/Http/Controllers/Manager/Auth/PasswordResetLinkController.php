<?php

namespace App\Http\Controllers\Manager\Auth;

use App\Http\Controllers\Controller;
use App\Http\Requests\Manager\ManagerForgotPasswordRequest;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\Password;
use Illuminate\View\View;

class PasswordResetLinkController extends Controller
{
    public function create(): View
    {
        return view('manager.auth.forgot');
    }

    public function store(ManagerForgotPasswordRequest $request): RedirectResponse
    {
        $status = Password::broker('managers')->sendResetLink($request->only('email'));

        if ($status === Password::RESET_THROTTLED) {
            return back()
                ->withInput($request->only('email'))
                ->withErrors(['email' => 'Espera unos minutos antes de solicitar otro enlace.']);
        }

        // Mismo mensaje exista o no el correo, para no revelar qué correos están registrados.
        return back()->with('status', 'Si el correo está registrado, recibirás un enlace para restablecer tu contraseña.');
    }
}
