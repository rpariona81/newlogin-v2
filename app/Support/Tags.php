<?php

namespace App\Support;

use Illuminate\Support\Collection;

/** Utilidades para etiquetas guardadas como texto separado por comas. */
class Tags
{
    /** "arte, Historia ,arte" -> ['arte', 'Historia'] */
    public static function split(?string $csv): array
    {
        return collect(explode(',', (string) $csv))
            ->map(fn ($tag) => trim((string) preg_replace('/\s+/', ' ', $tag)))
            ->filter()
            ->unique(fn ($tag) => mb_strtolower($tag))
            ->values()
            ->all();
    }

    /** Texto listo para guardar: sin espacios sobrantes ni repetidas; null si queda vacío. */
    public static function normalize(?string $raw): ?string
    {
        $tags = static::split($raw);

        return $tags === [] ? null : implode(',', $tags);
    }

    /** Etiqueta recibida por URL, sin comodines de LIKE ni comas. */
    public static function sanitize(?string $tag): ?string
    {
        $tag = trim(str_replace(['%', '_', ','], '', (string) $tag));

        return $tag === '' ? null : $tag;
    }

    /** Une varias cadenas CSV en una lista de etiquetas distintas, ordenadas. */
    public static function unique(Collection $csvValues): Collection
    {
        return $csvValues
            ->flatMap(fn ($csv) => static::split($csv))
            ->unique(fn ($tag) => mb_strtolower($tag))
            ->sortBy(fn ($tag) => mb_strtolower($tag))
            ->values();
    }
}
