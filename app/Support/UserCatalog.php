<?php

namespace App\Support;

use Illuminate\Database\Query\Builder;
use Illuminate\Pagination\LengthAwarePaginator;
use Illuminate\Support\Facades\DB;

/**
 * Catálogo que ve el usuario: libros autorizados para su institución + documentos de su repositorio
 * (con código y archivo). Como en CI3 se muestran juntos, pero ahora la unión y la paginación las hace
 * la base de datos (CI3 cargaba todo en memoria y cortaba la colección).
 */
class UserCatalog
{
    public const PER_PAGE = 9;

    public static function paginate(string $clientId, ?string $text, ?string $tag): LengthAwarePaginator
    {
        $union = static::ebooks($clientId, $text, $tag)->unionAll(static::documents($clientId, $text, $tag));

        return DB::query()
            ->fromSub($union, 'items')
            ->orderByRaw('COALESCE(display, title)')
            ->orderBy('code')
            ->paginate(static::PER_PAGE)
            ->withQueryString()
            ->through(fn ($row) => static::present($row));
    }

    private static function ebooks(string $clientId, ?string $text, ?string $tag): Builder
    {
        $query = DB::table('t_client_ebook as ce')
            ->join('t_ebooks as e', 'e.id', '=', 'ce.ebook_id')
            ->where('ce.client_id', $clientId)
            ->where('ce.authorized', true)          // en CI3 se ignoraba este indicador
            ->where('e.ebook_available', true)
            ->whereNull('e.deleted_at');

        if (filled($text)) {
            $like = '%' . $text . '%';

            // Los orWhere van agrupados para no mezclarse con los filtros de arriba
            $query->where(function ($q) use ($like) {
                foreach (['e.ebook_title', 'e.ebook_display', 'e.ebook_author', 'e.ebook_code',
                    'e.ebook_isbn', 'e.ebook_editorial', 'ce.client_ebook_tags'] as $column) {
                    $q->orWhereLike($column, $like, caseSensitive: false);
                }
            });
        }

        if (filled($tag)) {
            $query->whereRaw("CONCAT(',', ce.client_ebook_tags, ',') LIKE ?", ['%,' . $tag . ',%']);
        }

        return $query->selectRaw(
            "e.id as id, 'ebook' as kind, e.ebook_code as code, e.ebook_title as title, e.ebook_display as display, "
            . 'e.ebook_author as author, e.ebook_editorial as editorial, e.ebook_pages as pages, '
            . 'e.ebook_year as year, e.ebook_front_page as cover, ce.client_ebook_tags as tags'
        );
    }

    private static function documents(string $clientId, ?string $text, ?string $tag): Builder
    {
        $query = DB::table('t_client_repository as r')
            ->where('r.client_id', $clientId)
            ->where('r.repo_available', true)
            ->whereNull('r.deleted_at')
            ->whereNotNull('r.repo_code')
            ->whereNotNull('r.repo_file');

        if (filled($text)) {
            $like = '%' . $text . '%';

            $query->where(function ($q) use ($like) {
                foreach (['r.repo_title', 'r.repo_display', 'r.repo_author', 'r.repo_code',
                    'r.repo_isbn', 'r.repo_editorial', 'r.repo_tags'] as $column) {
                    $q->orWhereLike($column, $like, caseSensitive: false);
                }
            });
        }

        if (filled($tag)) {
            $query->whereRaw("CONCAT(',', r.repo_tags, ',') LIKE ?", ['%,' . $tag . ',%']);
        }

        return $query->selectRaw(
            "r.id as id, 'document' as kind, r.repo_code as code, r.repo_title as title, r.repo_display as display, "
            . 'r.repo_author as author, r.repo_editorial as editorial, r.repo_pages as pages, '
            . 'r.repo_year as year, r.repo_front_page as cover, r.repo_tags as tags'
        );
    }

    /** Agrega a cada fila lo que necesita la tarjeta: título, etiquetas, portada, enlace y código. */
    private static function present(object $row): object
    {
        $isEbook = $row->kind === 'ebook';

        $row->display_title = $row->display ?: ($row->title ?: 'Sin título');
        $row->tag_list = Tags::split($row->tags);
        $row->cover_url = static::publicUrl($row->cover);
        $row->kind_label = $isEbook ? 'Libro' : 'Documento';
        $row->url = $isEbook ? route('user.ebooks.show', $row->id) : route('user.documents.show', $row->id);
        $row->code_label = ctype_digit((string) $row->code) ? str_pad((string) $row->code, 6, '0', STR_PAD_LEFT) : $row->code;

        return $row;
    }

    /** URL http(s) o ruta relativa a /public; nunca esquemas raros como javascript: */
    private static function publicUrl(?string $value): ?string
    {
        $value = trim((string) $value);

        if ($value === '') {
            return null;
        }

        return preg_match('#^https?://#i', $value) ? $value : asset(ltrim($value, '/'));
    }
}
