<?php

namespace App\Http\Requests\Manager;

use App\Models\Catalog;
use App\Models\Ebook;
use App\Rules\TagList;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

/** Crear (POST) y actualizar (PUT) un libro del catálogo global. */
class EbookRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true; // protegido por auth:manager
    }

    public function rules(): array
    {
        $id = $this->route('ebook');

        return [
            // El código es opcional: si se deja vacío se genera uno (LIB-XXXXXXXX)
            'ebook_code' => ['nullable', 'string', 'max:50', 'regex:/^[A-Za-z0-9._-]+$/', Rule::unique(Ebook::class, 'ebook_code')->ignore($id, 'id')],
            'ebook_isbn' => ['nullable', 'string', 'max:20', 'regex:/^[0-9Xx-]+$/', Rule::unique(Ebook::class, 'ebook_isbn')->ignore($id, 'id')],
            'ebook_title' => ['required', 'string', 'max:255'],
            'ebook_display' => ['nullable', 'string', 'max:255'],
            'ebook_author' => ['nullable', 'string', 'max:255'],
            'ebook_editorial' => ['nullable', 'string', 'max:255'],
            'ebook_year' => ['nullable', 'integer', 'between:1000,' . (now()->year + 1)],
            'ebook_pages' => ['nullable', 'integer', 'between:1,99999'],
            'ebook_type' => ['nullable', 'string', 'max:50'],
            'ebook_format' => ['nullable', 'string', 'max:20'],
            'ebook_url' => ['nullable', 'url:http,https', 'max:2048'],
            'ebook_details' => ['nullable', 'string', 'max:5000'],
            'ebook_tags' => ['nullable', 'string', 'max:500', new TagList()],
            'catalog_id' => ['nullable', 'uuid', Rule::exists(Catalog::class, 'id')],
            'ebook_available' => ['required', 'boolean'],
            'cover' => ['nullable', 'file', 'mimes:png,jpg,jpeg,webp', 'max:2048', 'dimensions:max_width=4000,max_height=4000'],
            'remove_cover' => ['nullable', 'boolean'],
        ];
    }

    public function attributes(): array
    {
        return [
            'ebook_code' => 'código',
            'ebook_isbn' => 'ISBN',
            'ebook_title' => 'título',
            'ebook_display' => 'título a mostrar',
            'ebook_author' => 'autor',
            'ebook_editorial' => 'editorial',
            'ebook_year' => 'año',
            'ebook_pages' => 'número de páginas',
            'ebook_type' => 'tipo',
            'ebook_format' => 'formato',
            'ebook_url' => 'enlace del archivo',
            'ebook_details' => 'descripción',
            'ebook_tags' => 'etiquetas',
            'catalog_id' => 'categoría',
            'cover' => 'portada',
        ];
    }

    public function messages(): array
    {
        return [
            'ebook_code.regex' => 'El código solo admite letras, números, punto, guion y guion bajo.',
            'ebook_code.unique' => 'Ya existe un libro con ese código.',
            'ebook_isbn.regex' => 'El ISBN solo admite números, guiones y la letra X.',
            'ebook_isbn.unique' => 'Ya existe un libro con ese ISBN.',
            'ebook_title.required' => 'Ingresa el título.',
            'ebook_year.integer' => 'El año debe ser un número.',
            'ebook_year.between' => 'Ingresa un año entre :min y :max.',
            'ebook_pages.integer' => 'El número de páginas debe ser un número entero.',
            'ebook_pages.between' => 'El número de páginas debe estar entre :min y :max.',
            'ebook_url.url' => 'Ingresa un enlace válido que empiece por http:// o https://.',
            'ebook_details.max' => 'La descripción no puede superar los :max caracteres.',
            'ebook_tags.max' => 'Las etiquetas no pueden superar los :max caracteres en total.',
            'catalog_id.exists' => 'La categoría elegida ya no existe.',
            'cover.mimes' => 'La portada debe ser una imagen PNG, JPG o WEBP.',
            'cover.max' => 'La portada no puede superar los 2 MB.',
            'cover.dimensions' => 'La portada no puede superar 4000 × 4000 píxeles.',
        ];
    }
}
