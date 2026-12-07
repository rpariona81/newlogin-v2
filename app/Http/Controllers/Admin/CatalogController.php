<?php

namespace App\Http\Controllers\Admin;

use App\Http\Requests\Admin\UpdateEbookTagsRequest;
use App\Models\ClientEbook;
use App\Models\Ebook;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

/**
 * Catálogo del cliente: los libros que la plataforma tiene autorizados para su institución.
 * El administrador del cliente los consulta y gestiona SUS etiquetas; los datos del libro
 * (título, autor, archivo, etc.) pertenecen al catálogo global y aquí son de solo lectura.
 */
class CatalogController extends AdminController
{
    private function clientId(): string
    {
        return auth()->user()->client_id;
    }

    /** Solo ebooks autorizados para el cliente del administrador (evita ver libros de otros clientes). */
    private function managedEbooks(): Builder
    {
        return Ebook::query()->forClient($this->clientId());
    }

    public function index(Request $request): View
    {
        $tag = ClientEbook::sanitizeTag($request->query('etiqueta'));

        $ebooks = $this->managedEbooks()
            ->where('t_ebooks.ebook_available', true)
            ->with('catalog:id,catalog_name')
            ->search($request->query('q'))
            ->withClientTag($tag)
            ->orderBy('t_ebooks.ebook_title')
            ->paginate(15)
            ->withQueryString();

        return view('admin.catalog.index', [
            'ebooks' => $ebooks,
            'tags' => ClientEbook::tagsFor($this->clientId()),
            'tag' => $tag,
        ]);
    }

    public function show(string $ebook): View
    {
        return view('admin.catalog.show', [
            'ebook' => $this->managedEbooks()->with('catalog:id,catalog_name')->findOrFail($ebook),
        ]);
    }

    public function edit(string $ebook): View
    {
        return view('admin.catalog.edit', [
            'ebook' => $this->managedEbooks()->findOrFail($ebook),
            'tags' => ClientEbook::tagsFor($this->clientId()),
        ]);
    }

    public function update(UpdateEbookTagsRequest $request, string $ebook): RedirectResponse
    {
        $book = $this->managedEbooks()->findOrFail($ebook);

        ClientEbook::where('client_id', $this->clientId())
            ->where('ebook_id', $book->id)
            ->update([
                'client_ebook_tags' => ClientEbook::normalizeTags($request->validated('client_ebook_tags')),
            ]);

        return redirect()
            ->route('admin.catalog.show', $book)
            ->with('success', 'Etiquetas actualizadas.');
    }
}
