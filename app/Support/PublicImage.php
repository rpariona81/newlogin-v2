<?php

namespace App\Support;

use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

/**
 * Imágenes públicas (logos de instituciones, portadas de libros) en el disco "public".
 * Requiere `php artisan storage:link`. Se guarda la ruta relativa a /public (p. ej. storage/logos/xxx.png),
 * que es la que usan los accesores logo_url / cover_url con asset().
 */
class PublicImage
{
    /** El nombre se genera en el servidor y la extensión sale del contenido real, no del nombre del archivo. */
    public static function store(UploadedFile $file, string $folder): string
    {
        $name = Str::uuid() . '.' . $file->extension();

        $file->storeAs($folder, $name, 'public');

        return 'storage/' . $folder . '/' . $name;
    }

    /** Borra solo archivos que subió esta aplicación (rutas storage/...); ignora URLs externas. */
    public static function delete(?string $path): void
    {
        if (! $path || ! str_starts_with($path, 'storage/') || str_contains($path, '..')) {
            return;
        }

        Storage::disk('public')->delete(substr($path, strlen('storage/')));
    }
}
