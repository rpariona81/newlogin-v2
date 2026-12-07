<?php

namespace App\Http\Requests\Admin;

use App\Models\User;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;

class UpdateUserRequest extends FormRequest
{
    public function authorize(): bool
    {
        // El acceso ya está protegido por los middleware auth + role:admin;
        // la pertenencia al cliente se verifica en el controlador (managedUsers()).
        return true;
    }

    protected function prepareForValidation(): void
    {
        $this->merge(['email' => Str::lower((string) $this->input('email'))]);
    }

    public function rules(): array
    {
        return [
            'firstname' => ['required', 'string', 'min:2', 'max:255'],
            'lastname' => ['required', 'string', 'min:2', 'max:255'],
            'email' => [
                'required', 'string', 'email', 'max:255',
                Rule::unique(User::class, 'email')->ignore($this->route('user'), 'id'),
            ],
        ];
    }

    public function attributes(): array
    {
        return [
            'firstname' => 'nombres',
            'lastname' => 'apellidos',
            'email' => 'correo electrónico',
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
            'email.unique' => 'Existe otro registro con el mismo correo electrónico.',
        ];
    }
}
