<?php

namespace App\Http\Controllers\Admin;

use App\Http\Requests\Admin\UpdateEbookTagsRequest;
use App\Models\ClientEbook;
use App\Models\Ebook;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Filesystem\FilesystemAdapter;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\View\View;
use Symfony\Component\HttpFoundation\StreamedResponse;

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

    private function catalogDisk(): FilesystemAdapter
    {
        return Storage::disk(config('newlogin.catalog.disk', 'local'));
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

    /** PDF en línea del ebook (privado). Solo ebooks autorizados para la institución. */
    public function file(string $ebook): StreamedResponse
    {
        $book = $this->managedEbooks()->findOrFail($ebook);
        abort_unless($book->has_file && $this->catalogDisk()->exists($book->ebook_file), 404);

        return $this->catalogDisk()->response($book->ebook_file, $book->download_name, [
            'Content-Type' => 'application/pdf',
            'X-Content-Type-Options' => 'nosniff',
            'Cache-Control' => 'private, no-store',
        ]);
    }

    public function download(string $ebook): StreamedResponse
    {
        $book = $this->managedEbooks()->findOrFail($ebook);
        abort_unless($book->has_file && $this->catalogDisk()->exists($book->ebook_file), 404);

        return $this->catalogDisk()->download($book->ebook_file, $book->download_name, [
            'X-Content-Type-Options' => 'nosniff',
        ]);
    }
}
