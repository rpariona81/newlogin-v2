<?php

namespace App\Http\Requests\Manager;

use App\Rules\RecaptchaV3;
use Illuminate\Auth\Events\Lockout;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\RateLimiter;
use Illuminate\Support\Str;
use Illuminate\Validation\ValidationException;

class ManagerLoginRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        $rules = [
            'email' => ['required', 'string', 'email'],
            'password' => ['required', 'string'],
        ];

        // El captcha se valida junto con el resto del formulario, ANTES de comprobar la contraseña:
        // un bot sin token ni siquiera llega a consumir el límite de intentos.
        if (config('services.recaptcha.enabled')) {
            $rules['recaptcha_token'] = ['required', 'string', new RecaptchaV3('manager_login')];
        }

        return $rules;
    }

    public function messages(): array
    {
        return [
            'email.required' => 'Ingresa tu correo electrónico.',
            'email.email' => 'Ingresa un correo electrónico válido.',
            'password.required' => 'Ingresa tu contraseña.',
            'recaptcha_token.required' => 'No pudimos comprobar que eres una persona. Recarga la página e inténtalo de nuevo.',
        ];
    }

    /** @throws ValidationException */
    public function authenticate(): void
    {
        $this->ensureIsNotRateLimited();

        $guard = Auth::guard('manager');

        if (! $guard->attempt($this->only('email', 'password'))) {
            RateLimiter::hit($this->throttleKey());

            throw ValidationException::withMessages(['email' => 'Correo o contraseña incorrectos.']);
        }

        if (! $guard->user()->enabled) {
            $guard->logout();

            throw ValidationException::withMessages([
                'email' => 'Tu cuenta está desactivada. Contacta con otro gestor de la plataforma.',
            ]);
        }

        RateLimiter::clear($this->throttleKey());
    }

    protected function ensureIsNotRateLimited(): void
    {
        if (! RateLimiter::tooManyAttempts($this->throttleKey(), 5)) {
            return;
        }

        event(new Lockout($this));

        $seconds = RateLimiter::availableIn($this->throttleKey());

        throw ValidationException::withMessages([
            'email' => "Demasiados intentos. Vuelve a intentarlo en {$seconds} segundos.",
        ]);
    }

    protected function throttleKey(): string
    {
        return 'manager|' . Str::transliterate(Str::lower($this->string('email')) . '|' . $this->ip());
    }
}
