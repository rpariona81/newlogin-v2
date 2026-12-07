<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Support\Collection;

/** Antes: Clientebook_model (tabla t_client_ebook). */
class ClientEbook extends Model
{
    protected $table = 't_client_ebook';

    protected $fillable = [
        'client_id',
        'ebook_id',
        'client_ebook_categories',
        'client_ebook_tags',
        'authorized',
    ];

    protected function casts(): array
    {
        return ['authorized' => 'boolean'];
    }

    public function client(): BelongsTo
    {
        return $this->belongsTo(Client::class, 'client_id');
    }

    public function ebook(): BelongsTo
    {
        return $this->belongsTo(Ebook::class, 'ebook_id');
    }

    /* ---------------- Etiquetas (se guardan separadas por coma) ---------------- */

    /** "arte, Historia ,arte" -> ['arte', 'Historia'] */
    public static function splitTags(?string $csv): array
    {
        return collect(explode(',', (string) $csv))
            ->map(fn ($tag) => trim((string) preg_replace('/\s+/', ' ', $tag)))
            ->filter()
            ->unique(fn ($tag) => mb_strtolower($tag))
            ->values()
            ->all();
    }

    /** Texto listo para guardar: sin espacios sobrantes ni repetidas; null si queda vacío. */
    public static function normalizeTags(?string $raw): ?string
    {
        $tags = static::splitTags($raw);

        return $tags === [] ? null : implode(',', $tags);
    }

    /** Etiqueta recibida por URL, sin comodines de LIKE ni comas. */
    public static function sanitizeTag(?string $tag): ?string
    {
        $tag = trim(str_replace(['%', '_', ','], '', (string) $tag));

        return $tag === '' ? null : $tag;
    }

    /** Todas las etiquetas distintas que usa el cliente, ordenadas. */
    public static function tagsFor(string $clientId): Collection
    {
        return static::query()
            ->where('client_id', $clientId)
            ->where('authorized', true)
            ->whereNotNull('client_ebook_tags')
            ->pluck('client_ebook_tags')
            ->flatMap(fn ($csv) => static::splitTags($csv))
            ->unique(fn ($tag) => mb_strtolower($tag))
            ->sortBy(fn ($tag) => mb_strtolower($tag))
            ->values();
    }
}
