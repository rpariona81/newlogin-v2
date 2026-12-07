<?php

namespace App\Http\Requests\Admin;

use Illuminate\Contracts\Validation\Validator;
use Illuminate\Foundation\Http\FormRequest;

class UpdateEbookTagsRequest extends FormRequest
{
    private const MAX_TAG_LENGTH = 40;

    public function authorize(): bool
    {
        // Acceso protegido por auth + role:admin; la pertenencia del libro al cliente
        // se verifica en el controlador (managedEbooks()).
        return true;
    }

    public function rules(): array
    {
        return [
            'client_ebook_tags' => ['nullable', 'string', 'max:500'],
        ];
    }

    public function withValidator(Validator $validator): void
    {
        $validator->after(function (Validator $validator) {
            foreach (explode(',', (string) $this->input('client_ebook_tags')) as $tag) {
                if (mb_strlen(trim($tag)) > self::MAX_TAG_LENGTH) {
                    $validator->errors()->add(
                        'client_ebook_tags',
                        'Cada etiqueta debe tener como máximo ' . self::MAX_TAG_LENGTH . ' caracteres.'
                    );
                    break;
                }
            }
        });
    }

    public function messages(): array
    {
        return [
            'client_ebook_tags.max' => 'Las etiquetas no pueden superar los :max caracteres en total.',
        ];
    }
}
