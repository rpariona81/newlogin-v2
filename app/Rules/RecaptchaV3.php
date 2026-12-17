<?php

namespace App\Rules;

use App\Services\RecaptchaVerifier;
use Closure;
use Illuminate\Contracts\Validation\ValidationRule;

/** Uso: 'recaptcha_token' => ['required', 'string', new RecaptchaV3('manager_login')] */
class RecaptchaV3 implements ValidationRule
{
    public function __construct(private string $action)
    {
    }

    public function validate(string $attribute, mixed $value, Closure $fail): void
    {
        $result = app(RecaptchaVerifier::class)->verify(
            is_string($value) ? $value : null,
            $this->action,
            request()->ip(),
        );

        if (! $result->passed) {
            // Mensaje genérico: no se revela el puntaje ni el motivo
            $fail('No pudimos comprobar que eres una persona. Recarga la página e inténtalo de nuevo.');
        }
    }
}
