<?php

namespace App\Models;

use App\Support\Tags;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Casts\Attribute;
use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Support\Collection;
use Illuminate\Support\Number;
use Illuminate\Support\Str;

/**
 * Cupo de repositorio de un cliente (tabla t_client_repository).
 * Como en CI3, los registros ("cupos") los provisiona la plataforma; el administrador del cliente
 * completa los datos y sube el PDF. Un cupo sin título ni archivo está "disponible para editar".
 */
class ClientRepository extends Model
{
    use HasFactory, HasUuids, SoftDeletes;

    protected $table = 't_client_repository';

    // 'client_id' y 'repo_file' no son asignables desde formularios: el cliente lo define el sistema
    // y la ruta del archivo solo la escribe el controlador tras validar y guardar el PDF.
    protected $fillable = [
        'repo_code',
        'repo_isbn',
        'repo_title',
        'repo_alias',
        'repo_display',
        'repo_type',
        'repo_format',
        'repo_author',
        'repo_editorial',
        'repo_year',
        'repo_pages',
        'repo_front_page',
        'repo_details',
        'repo_url',
        'repo_file',
        'repo_categories',
        'repo_tags',
        'repo_size',
        'repo_available',
    ];

    protected function casts(): array
    {
        return ['repo_available' => 'boolean'];
    }

    public function client(): BelongsTo
    {
        return $this->belongsTo(Client::class, 'client_id');
    }

    /* ---------------- Scopes ---------------- */

    public function scopeOfClient(Builder $query, string $clientId): Builder
    {
        return $query->where('client_id', $clientId);
    }

    public function scopeSearch(Builder $query, ?string $text): Builder
    {
        if (blank($text)) {
            return $query;
        }

        return $query->where(function (Builder $q) use ($text) {
            $like = '%' . $text . '%';
            $q->whereLike('repo_title', $like, caseSensitive: false)
                ->orWhereLike('repo_display', $like, caseSensitive: false)
                ->orWhereLike('repo_author', $like, caseSensitive: false)
                ->orWhereLike('repo_editorial', $like, caseSensitive: false)
                ->orWhereLike('repo_isbn', $like, caseSensitive: false)
                ->orWhereLike('repo_code', $like, caseSensitive: false)
                ->orWhereLike('repo_tags', $like, caseSensitive: false);
        });
    }

    /** Filtro por etiqueta exacta. */
    public function scopeWithTag(Builder $query, ?string $tag): Builder
    {
        if (blank($tag)) {
            return $query;
        }

        return $query->whereRaw("CONCAT(',', repo_tags, ',') LIKE ?", ['%,' . $tag . ',%']);
    }

    /** Todas las etiquetas distintas que usa el cliente en sus repositorios. */
    public static function tagsFor(string $clientId): Collection
    {
        return Tags::unique(
            static::query()->ofClient($clientId)->whereNotNull('repo_tags')->pluck('repo_tags')
        );
    }

    /* ---------------- Atributos calculados ---------------- */

    protected function displayTitle(): Attribute
    {
        return Attribute::get(fn () => $this->repo_display ?: ($this->repo_title ?: 'Sin título'));
    }

    protected function hasFile(): Attribute
    {
        return Attribute::get(fn () => filled($this->repo_file));
    }

    /** repo_size guarda los bytes del PDF */
    protected function sizeHuman(): Attribute
    {
        return Attribute::get(fn () => filled($this->repo_size) ? Number::fileSize((int) $this->repo_size, precision: 1) : null);
    }

    /** Nombre con el que se descarga el PDF (no se expone el nombre interno de almacenamiento). */
    protected function downloadName(): Attribute
    {
        return Attribute::get(fn () => (Str::slug($this->display_title) ?: 'repositorio') . '.pdf');
    }
}
