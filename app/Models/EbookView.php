<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Casts\Attribute;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

/**
 * Lectura de un libro (ebook_id) o de un documento del repositorio (repository_id) por un usuario.
 * Tabla t_ebooks_views. Antes: Viewebook_model.
 */
class EbookView extends Model
{
    protected $table = 't_ebooks_views';

    // client_id, user_id, ebook_id y repository_id se asignan siempre de forma explícita (forceFill)
    // con datos validados por el servidor, nunca con lo que envíe el navegador.
    protected $fillable = ['viewed'];

    protected function casts(): array
    {
        return ['viewed' => 'boolean'];
    }

    public function client(): BelongsTo
    {
        return $this->belongsTo(Client::class, 'client_id');
    }

    public function ebook(): BelongsTo
    {
        return $this->belongsTo(Ebook::class, 'ebook_id');
    }

    public function repository(): BelongsTo
    {
        return $this->belongsTo(ClientRepository::class, 'repository_id');
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class, 'user_id');
    }

    /** Título de lo leído, sea libro o documento (para el panel de administración). */
    protected function title(): Attribute
    {
        return Attribute::get(fn () => $this->ebook?->ebook_title ?? $this->repository?->display_title ?? '—');
    }
}
