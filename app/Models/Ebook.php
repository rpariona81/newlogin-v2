<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Casts\Attribute;
use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Support\Number;
use Illuminate\Support\Str;

class Ebook extends Model
{
    use HasFactory, HasUuids, SoftDeletes;

    protected $table = 't_ebooks';

    protected $fillable = [
        'ebook_code',
        'ebook_isbn',
        'ebook_title',
        'ebook_alias',
        'ebook_display',
        'ebook_type',
        'ebook_format',
        'ebook_author',
        'ebook_editorial',
        'ebook_year',
        'ebook_pages',
        'ebook_front_page',
        'ebook_details',
        'ebook_url',
        'ebook_file',
        'ebook_categories',
        'ebook_tags',
        'ebook_size',
        'ebook_available',
        'catalog_id',
    ];

    protected function casts(): array
    {
        return [
            'ebook_available' => 'boolean',
            'updated_at' => 'datetime:Y-m-d',
        ];
    }

    protected function flag(): Attribute
    {
        return Attribute::get(fn () => $this->ebook_available ? 'Disponible' : 'No disponible');
    }

    public function clients(): BelongsToMany
    {
        return $this->belongsToMany(Client::class, 't_client_ebook', 'ebook_id', 'client_id')
            ->withPivot('authorized', 'client_ebook_tags', 'client_ebook_categories')
            ->withTimestamps();
    }

    public function catalog(): BelongsTo
    {
        return $this->belongsTo(Catalog::class, 'catalog_id');
    }

    /**
     * Búsqueda de texto. Los orWhere van AGRUPADOS en un closure para que no
     * se mezclen con los demás filtros (en CI3 ese era el origen de la fuga entre clientes).
     */
    public function scopeSearch(Builder $query, ?string $text): Builder
    {
        if (blank($text)) {
            return $query;
        }

        return $query->where(function (Builder $q) use ($text) {
            $like = '%' . $text . '%';
            $q->whereLike('ebook_title', $like, caseSensitive: false)
                ->orWhereLike('ebook_author', $like, caseSensitive: false)
                ->orWhereLike('ebook_editorial', $like, caseSensitive: false)
                ->orWhereLike('ebook_tags', $like, caseSensitive: false)
                ->orWhereLike('ebook_display', $like, caseSensitive: false);
        });
    }

    /** Solo ebooks autorizados para el cliente indicado. */
    public function scopeAuthorizedFor(Builder $query, string $clientId): Builder
    {
        return $query->whereHas('clients', function (Builder $q) use ($clientId) {
            $q->where('t_client_ebook.client_id', $clientId)
                ->where('t_client_ebook.authorized', true);
        });
    }

    /* ---------------------------------------------------------------------
     | Catálogo del cliente (panel de administración)
     | ------------------------------------------------------------------ */

    /**
     * Ebooks autorizados para el cliente, con sus etiquetas propias disponibles
     * como $ebook->client_tags. La tabla pivote queda con el alias "ce".
     */
    public function scopeForClient(Builder $query, string $clientId): Builder
    {
        return $query
            ->join('t_client_ebook as ce', function ($join) use ($clientId) {
                $join->on('ce.ebook_id', '=', 't_ebooks.id')
                    ->where('ce.client_id', '=', $clientId)
                    ->where('ce.authorized', '=', true);
            })
            ->select('t_ebooks.*', 'ce.client_ebook_tags as client_tags');
    }

    /** Filtro por etiqueta exacta del cliente. Usar junto con scopeForClient(). */
    public function scopeWithClientTag(Builder $query, ?string $tag): Builder
    {
        if (blank($tag)) {
            return $query;
        }

        return $query->whereRaw("CONCAT(',', ce.client_ebook_tags, ',') LIKE ?", ['%,' . $tag . ',%']);
    }

    /** URL absoluta http(s) o relativa a /public; nunca esquemas raros como javascript: */
    private function publicUrl(?string $value): ?string
    {
        $value = trim((string) $value);

        if ($value === '') {
            return null;
        }

        return preg_match('#^https?://#i', $value) ? $value : asset(ltrim($value, '/'));
    }

    protected function coverUrl(): Attribute
    {
        return Attribute::get(fn () => $this->publicUrl($this->ebook_front_page));
    }

    protected function viewerUrl(): Attribute
    {
        return Attribute::get(fn () => $this->publicUrl($this->ebook_url));
    }

    protected function hasFile(): Attribute
    {
        return Attribute::get(fn () => filled($this->ebook_file));
    }

    /** ebook_size guarda los bytes del PDF */
    protected function sizeHuman(): Attribute
    {
        return Attribute::get(fn () => filled($this->ebook_size) ? Number::fileSize((int) $this->ebook_size, precision: 1) : null);
    }

    /** Nombre con el que se descarga el PDF (no se expone el nombre interno de almacenamiento). */
    protected function downloadName(): Attribute
    {
        return Attribute::get(fn () => (Str::slug($this->ebook_display ?: $this->ebook_title) ?: 'libro') . '.pdf');
    }

    /**
     * La descripción viene en HTML (editor TinyMCE). Se muestra como texto plano con saltos de
     * línea para evitar inyección de scripts. Si necesitas conservar el formato, usa un
     * sanitizador (p. ej. mews/purifier) en lugar de imprimir el HTML directamente.
     */
    protected function detailsText(): Attribute
    {
        return Attribute::get(function () {
            $html = html_entity_decode((string) $this->ebook_details, ENT_QUOTES | ENT_HTML5, 'UTF-8');
            $html = preg_replace('#</(p|div|li|h[1-6])>|<br\s*/?>#i', "\n", $html);

            return trim(strip_tags($html));
        });
    }
}
