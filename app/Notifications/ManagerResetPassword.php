<?php

namespace App\Notifications;

use Illuminate\Auth\Notifications\ResetPassword;

/**
 * Igual que el correo estándar de restablecimiento, pero con el enlace del panel de gestión.
 * (No se usa ResetPassword::createUrlUsing() porque es estático y afectaría también a los usuarios.)
 */
class ManagerResetPassword extends ResetPassword
{
    protected function resetUrl($notifiable)
    {
        return url(route('manager.password.reset', [
            'token' => $this->token,
            'email' => $notifiable->getEmailForPasswordReset(),
        ], false));
    }
}
