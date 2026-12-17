<?php

namespace App\Http\Requests\Manager;

use App\Models\Client;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;

/** Crear (POST) y actualizar (PUT) una institución. */
class ClientRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true; // protegido por auth:manager
    }

    protected function prepareForValidation(): void
    {
        $this->merge([
            'client_email' => Str::lower((string) $this->input('client_email')),
            'client_subdomain' => Str::lower(trim((string) $this->input('client_subdomain'))),
        ]);
    }

    public function rules(): array
    {
        $id = $this->route('client');

        return [
            'client_display' => ['required', 'string', 'max:255'],
            'client_name' => ['required', 'string', 'max:255', Rule::unique(Client::class, 'client_name')->ignore($id, 'id')],
            'client_email' => ['required', 'string', 'email', 'max:255', Rule::unique(Client::class, 'client_email')->ignore($id, 'id')],
            'client_ruc_uid' => ['nullable', 'string', 'max:30', Rule::unique(Client::class, 'client_ruc_uid')->ignore($id, 'id')],
            // Es el host desde el que se registran los usuarios (request->getHost()): localhost, unap.tudominio.pe…
            'client_subdomain' => [
                'required', 'string', 'max:255', 'regex:/^[a-z0-9]([a-z0-9.\-]*[a-z0-9])?$/',
                Rule::unique(Client::class, 'client_subdomain')->ignore($id, 'id'),
            ],
            // Schema PostgreSQL donde se guardan las tablas del cliente (t_users, t_roles, etc.)
            'client_schemadb' => [
                'required', 'string', 'max:63', 'regex:/^[a-z][a-z0-9_-]*$/',
                Rule::unique(Client::class, 'client_schemadb')->ignore($id, 'id'),
            ],
            'client_weburl' => ['nullable', 'string', 'max:255', 'regex:/^(https?:\/\/)?[a-z0-9.\-]+\.[a-z]{2,}(\/.*)?$/i'],
            'client_phone' => ['nullable', 'string', 'max:30', 'regex:/^[0-9+()\-\s]+$/'],
            'client_country' => ['nullable', 'string', 'max:100'],
            'client_communication' => ['nullable', 'string', 'max:255'],
            'client_max_users' => ['nullable', 'integer', 'between:1,1000000'],
            'client_date_license' => ['nullable', 'date'],
            'client_attention_time' => ['nullable', 'string', 'max:50'],
            'status' => ['required', 'boolean'],
            'logo' => ['nullable', 'file', 'mimes:png,jpg,jpeg,webp', 'max:2048', 'dimensions:max_width=4000,max_height=4000'],
            'remove_logo' => ['nullable', 'boolean'],
        ];
    }

    public function attributes(): array
    {
        return [
            'client_display' => 'nombre para mostrar',
            'client_name' => 'nombre corto',
            'client_email' => 'correo electrónico',
            'client_ruc_uid' => 'RUC / identificador',
            'client_subdomain' => 'host',
            'client_schemadb' => 'esquema de base de datos',
            'client_weburl' => 'sitio web',
            'client_phone' => 'teléfono',
            'client_country' => 'país',
            'client_communication' => 'comunicación',
            'client_max_users' => 'límite de usuarios',
            'client_date_license' => 'fecha de vencimiento',
            'client_attention_time' => 'tiempo de atención',
            'logo' => 'logo',
        ];
    }

    public function messages(): array
    {
        return [
            'client_display.required' => 'Ingresa el nombre para mostrar.',
            'client_name.required' => 'Ingresa el nombre corto.',
            'client_name.unique' => 'Ya existe una institución con ese nombre corto.',
            'client_email.required' => 'Ingresa el correo electrónico.',
            'client_email.email' => 'Ingresa un correo electrónico válido.',
            'client_email.unique' => 'Ya existe una institución con ese correo.',
            'client_ruc_uid.unique' => 'Ya existe una institución con ese RUC / identificador.',
            'client_subdomain.required' => 'Ingresa el host de la institución.',
            'client_subdomain.regex' => 'El host solo admite minúsculas, números, puntos y guiones (sin http:// ni puerto).',
            'client_subdomain.unique' => 'Ya existe una institución con ese host.',
            'client_schemadb.required' => 'Ingresa el esquema de base de datos.',
            'client_schemadb.regex' => 'El esquema debe iniciar con letra minúscula y solo contener minúsculas, números, guion bajo o guion (ej.: c01-alfa01).',
            'client_schemadb.unique' => 'Ya existe una institución con ese esquema.',
            'client_weburl.regex' => 'Ingresa un sitio web válido, por ejemplo www.ejemplo.edu.pe.',
            'client_phone.regex' => 'El teléfono solo admite números, espacios y los signos + ( ) -.',
            'client_max_users.integer' => 'El límite de usuarios debe ser un número entero.',
            'client_max_users.between' => 'El límite de usuarios debe estar entre :min y :max.',
            'client_date_license.date' => 'Ingresa una fecha válida.',
            'logo.mimes' => 'El logo debe ser una imagen PNG, JPG o WEBP.',
            'logo.max' => 'El logo no puede superar los 2 MB.',
            'logo.dimensions' => 'El logo no puede superar 4000 × 4000 píxeles.',
        ];
    }
}
