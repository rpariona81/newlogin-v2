<?php

namespace App\Http\Requests\Manager;

use Illuminate\Foundation\Http\FormRequest;

/** Cantidad de cupos de repositorio a agregar o quitar. */
class SlotRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return ['quantity' => ['required', 'integer', 'between:1,100']];
    }

    public function messages(): array
    {
        return [
            'quantity.required' => 'Indica cuántos cupos.',
            'quantity.integer' => 'La cantidad debe ser un número entero.',
            'quantity.between' => 'La cantidad debe estar entre :min y :max por operación.',
        ];
    }
}
