<?php

namespace App\Http\Requests\Manager;

use App\Http\Requests\Auth\ForgotPasswordRequest;
use App\Rules\RecaptchaV3;

/** Igual que el de los usuarios, más captcha: evita que se use para enviar correos en masa. */
class ManagerForgotPasswordRequest extends ForgotPasswordRequest
{
    public function rules(): array
    {
        $rules = parent::rules();

        if (config('services.recaptcha.enabled')) {
            $rules['recaptcha_token'] = ['required', 'string', new RecaptchaV3('manager_forgot_password')];
        }

        return $rules;
    }

    public function messages(): array
    {
        return parent::messages() + [
            'recaptcha_token.required' => 'No pudimos comprobar que eres una persona. Recarga la página e inténtalo de nuevo.',
        ];
    }
}
