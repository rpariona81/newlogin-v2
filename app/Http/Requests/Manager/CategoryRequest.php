<?php

namespace App\Http\Requests\Manager;

use App\Models\Catalog;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

/** Crear (POST) y actualizar (PUT) una categoría del catálogo (tabla t_catalogs). */
class CategoryRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        $id = $this->route('category');

        return [
            'catalog_name' => ['required', 'string', 'max:255', Rule::unique(Catalog::class, 'catalog_name')->ignore($id, 'id')],
            'catalog_display' => ['nullable', 'string', 'max:255'],
            'catalog_code' => ['nullable', 'string', 'max:50', 'regex:/^[A-Za-z0-9._-]+$/', Rule::unique(Catalog::class, 'catalog_code')->ignore($id, 'id')],
            'catalog_description' => ['nullable', 'string', 'max:255'],
        ];
    }

    public function attributes(): array
    {
        return [
            'catalog_name' => 'nombre',
            'catalog_display' => 'nombre a mostrar',
            'catalog_code' => 'código',
            'catalog_description' => 'descripción',
        ];
    }

    public function messages(): array
    {
        return [
            'catalog_name.required' => 'Ingresa el nombre de la categoría.',
            'catalog_name.unique' => 'Ya existe una categoría con ese nombre.',
            'catalog_code.regex' => 'El código solo admite letras, números, punto, guion y guion bajo.',
            'catalog_code.unique' => 'Ya existe una categoría con ese código.',
        ];
    }
}
