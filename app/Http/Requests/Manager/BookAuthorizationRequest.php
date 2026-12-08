<?php

namespace App\Http\Requests\Manager;

use App\Models\Ebook;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

/** Autorizar o retirar un grupo de libros a una institución. */
class BookAuthorizationRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'action' => ['required', Rule::in(['authorize', 'revoke'])],
            'ebooks' => ['required', 'array', 'min:1', 'max:100'],
            'ebooks.*' => ['uuid', Rule::exists(Ebook::class, 'id')->whereNull('deleted_at')],
        ];
    }

    public function messages(): array
    {
        return [
            'action.required' => 'Elige una acción.',
            'action.in' => 'La acción no es válida.',
            'ebooks.required' => 'Selecciona al menos un libro.',
            'ebooks.min' => 'Selecciona al menos un libro.',
            'ebooks.max' => 'Selecciona como máximo :max libros por operación.',
            'ebooks.*.exists' => 'Alguno de los libros seleccionados ya no existe.',
        ];
    }
}
