<?php

namespace App\Http\Requests\Admin;

use Illuminate\Foundation\Http\FormRequest;

class UpdateProfileRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true; // solo edita su propio perfil: el controlador usa $request->user()
    }

    public function rules(): array
    {
        return [
            'firstname' => ['required', 'string', 'min:2', 'max:255'],
            'lastname' => ['required', 'string', 'min:2', 'max:255'],
        ];
    }

    public function attributes(): array
    {
        return [
            'firstname' => 'nombres',
            'lastname' => 'apellidos',
        ];
    }

    public function messages(): array
    {
        return [
            'firstname.required' => 'Ingresa tus nombres.',
            'firstname.min' => 'Los nombres deben tener al menos :min caracteres.',
            'lastname.required' => 'Ingresa tus apellidos.',
            'lastname.min' => 'Los apellidos deben tener al menos :min caracteres.',
        ];
    }
}
