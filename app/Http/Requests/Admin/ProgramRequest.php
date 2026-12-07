<?php

namespace App\Http\Requests\Admin;

use App\Models\OfferClient;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

/** Sirve para crear y para actualizar (en la actualización ignora el propio registro). */
class ProgramRequest extends FormRequest
{
    public function authorize(): bool
    {
        // Acceso protegido por auth + role:admin; la pertenencia del programa al cliente
        // se verifica en el controlador (managedPrograms()).
        return true;
    }

    public function rules(): array
    {
        return [
            'career_offered' => ['required', 'string', 'min:2', 'max:255'],
            'career_offered_code' => [
                'nullable', 'string', 'max:20', 'regex:/^[A-Za-z0-9._-]+$/',
                // El código no puede repetirse dentro del mismo cliente
                Rule::unique(OfferClient::class, 'career_offered_code')
                    ->where('client_id', $this->user()->client_id)
                    ->ignore($this->route('program'), 'id'),
            ],
        ];
    }

    public function attributes(): array
    {
        return [
            'career_offered' => 'nombre del programa',
            'career_offered_code' => 'código del programa',
        ];
    }

    public function messages(): array
    {
        return [
            'career_offered.required' => 'Ingresa el nombre del programa.',
            'career_offered.min' => 'El nombre debe tener al menos :min caracteres.',
            'career_offered_code.regex' => 'El código solo admite letras, números, punto, guion y guion bajo.',
            'career_offered_code.unique' => 'Ya tienes otro programa con ese código.',
        ];
    }
}
