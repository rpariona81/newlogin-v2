<?php

namespace App\Http\Requests\Admin;

use App\Models\ClientRepository;
use Illuminate\Contracts\Validation\Validator;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class RepositoryRequest extends FormRequest
{
    private const MAX_TAG_LENGTH = 40;

    public function authorize(): bool
    {
        // Acceso protegido por auth + role:admin; la pertenencia del repositorio al cliente
        // se verifica en el controlador (managedRepositories()).
        return true;
    }

    /** Límite de tamaño del PDF en MB (configurable en config/newlogin.php o .env) */
    public static function maxMegabytes(): int
    {
        return (int) config('newlogin.repository.max_mb', 50);
    }

    public function rules(): array
    {
        return [
            'repo_title' => ['required', 'string', 'max:255'],
            'repo_display' => ['nullable', 'string', 'max:255'],
            'repo_isbn' => [
                'nullable', 'string', 'max:20', 'regex:/^[0-9Xx-]+$/',
                Rule::unique(ClientRepository::class, 'repo_isbn')
                    ->where('client_id', $this->user()->client_id)
                    ->ignore($this->route('repository'), 'id'),
            ],
            'repo_author' => ['nullable', 'string', 'max:255'],
            'repo_editorial' => ['nullable', 'string', 'max:255'],
            'repo_year' => ['nullable', 'integer', 'between:1000,' . (now()->year + 1)],
            'repo_pages' => ['nullable', 'integer', 'between:1,99999'],
            'repo_tags' => ['nullable', 'string', 'max:500'],
            // mimes mira la extensión; mimetypes revisa el contenido real del archivo
            'repo_file' => [
                'nullable', 'file', 'mimes:pdf', 'mimetypes:application/pdf',
                'max:' . (self::maxMegabytes() * 1024),
            ],
        ];
    }

    public function withValidator(Validator $validator): void
    {
        $validator->after(function (Validator $validator) {
            foreach (explode(',', (string) $this->input('repo_tags')) as $tag) {
                if (mb_strlen(trim($tag)) > self::MAX_TAG_LENGTH) {
                    $validator->errors()->add(
                        'repo_tags',
                        'Cada etiqueta debe tener como máximo ' . self::MAX_TAG_LENGTH . ' caracteres.'
                    );
                    break;
                }
            }
        });
    }

    public function attributes(): array
    {
        return [
            'repo_title' => 'título',
            'repo_display' => 'título a mostrar',
            'repo_isbn' => 'ISBN',
            'repo_author' => 'autor',
            'repo_editorial' => 'editorial',
            'repo_year' => 'año',
            'repo_pages' => 'número de páginas',
            'repo_tags' => 'etiquetas',
            'repo_file' => 'archivo',
        ];
    }

    public function messages(): array
    {
        return [
            'repo_title.required' => 'Ingresa el título.',
            'repo_isbn.regex' => 'El ISBN solo admite números, guiones y la letra X.',
            'repo_isbn.unique' => 'Ya tienes otro repositorio con ese ISBN.',
            'repo_year.integer' => 'El año debe ser un número.',
            'repo_year.between' => 'Ingresa un año entre :min y :max.',
            'repo_pages.integer' => 'El número de páginas debe ser un número entero.',
            'repo_pages.between' => 'El número de páginas debe estar entre :min y :max.',
            'repo_tags.max' => 'Las etiquetas no pueden superar los :max caracteres en total.',
            'repo_file.file' => 'El archivo no es válido.',
            'repo_file.mimes' => 'Solo se admiten archivos PDF.',
            'repo_file.mimetypes' => 'El archivo no es un PDF válido.',
            'repo_file.max' => 'El PDF no puede superar los ' . self::maxMegabytes() . ' MB.',
            'repo_file.uploaded' => 'No se pudo subir el archivo: supera el límite que permite el servidor (upload_max_filesize / post_max_size).',
        ];
    }
}
