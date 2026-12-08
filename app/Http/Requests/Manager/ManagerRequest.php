<?php

namespace App\Http\Requests\Manager;

use App\Models\Manager;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;
use Illuminate\Validation\Rules\Password;

/** Crear (POST) y actualizar (PUT) un gestor. La contraseña solo se acepta al crear. */
class ManagerRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true; // protegido por auth:manager
    }

    protected function prepareForValidation(): void
    {
        $this->merge(['email' => Str::lower((string) $this->input('email'))]);
    }

    public function rules(): array
    {
        $rules = [
            'firstname' => ['required', 'string', 'min:2', 'max:255'],
            'lastname' => ['required', 'string', 'min:2', 'max:255'],
            'email' => [
                'required', 'string', 'email', 'max:255',
                Rule::unique(Manager::class, 'email')->ignore($this->route('manager'), 'id'),
            ],
        ];

        if ($this->isMethod('post')) {
            // Opcional: si se deja vacía, el nuevo gestor recibe una invitación para crear la suya.
            $rules['password'] = ['nullable', Password::min(8)->letters()->numbers()];
        }

        return $rules;
    }

    public function attributes(): array
    {
        return [
            'firstname' => 'nombres',
            'lastname' => 'apellidos',
            'email' => 'correo electrónico',
            'password' => 'contraseña',
        ];
    }

    public function messages(): array
    {
        return [
            'firstname.required' => 'Ingresa los nombres.',
            'firstname.min' => 'Los nombres deben tener al menos :min caracteres.',
            'lastname.required' => 'Ingresa los apellidos.',
            'lastname.min' => 'Los apellidos deben tener al menos :min caracteres.',
            'email.required' => 'Ingresa el correo electrónico.',
            'email.email' => 'Ingresa un correo electrónico válido.',
            'email.unique' => 'Ya existe un gestor con ese correo electrónico.',
        ];
    }
}
