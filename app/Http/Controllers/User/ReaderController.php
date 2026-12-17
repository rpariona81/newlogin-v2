<?php

namespace App\Http\Controllers\User;

use App\Http\Controllers\Controller;
use App\Models\ClientRepository;
use App\Models\Ebook;
use App\Models\EbookView;
use App\Support\Tags;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Filesystem\FilesystemAdapter;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\View\View;
use Symfony\Component\HttpFoundation\StreamedResponse;

/**
 * Lectura de un libro o documento. Cada consulta parte de los "readable*": solo lo que está
 * autorizado/disponible para la institución del usuario. Un id de otro cliente devuelve 404.
 *
 * Las lecturas se registran aquí, en el servidor, al abrir la página. En CI3 las registraba un
 * POST AJAX (/user/addview) que aceptaba cualquier "book_id" sin comprobar nada.
 */
class ReaderController extends Controller
{
    /** Misma lectura repetida en este intervalo (minutos) cuenta una sola vez (evita inflar con F5). */
    private const DEDUPE_MINUTES = 30;

    private function disk(): FilesystemAdapter
    {
        return Storage::disk(config('newlogin.repository.disk', 'local'));
    }

    private function catalogDisk(): FilesystemAdapter
    {
        return Storage::disk(config('newlogin.catalog.disk', 'local'));
    }

    private function readableEbooks(string $clientId): Builder
    {
        return Ebook::query()->forClient($clientId)->where('t_ebooks.ebook_available', true);
    }

    private function readableDocuments(string $clientId): Builder
    {
        return ClientRepository::query()
            ->ofClient($clientId)
            ->where('repo_available', true)
            ->whereNotNull('repo_code')
            ->whereNotNull('repo_file');
    }

    public function showEbook(Request $request, string $ebook): View
    {
        $book = $this->readableEbooks($request->user()->client_id)->findOrFail($ebook);

        $this->recordView($request, ['ebook_id' => $book->id]);

        $fileUrl = $book->has_file ? route('user.ebooks.file', $book) : $book->viewer_url;
        $downloadUrl = $book->has_file ? route('user.ebooks.download', $book) : $book->viewer_url;

        return view('user.reader', [
            'kindLabel' => 'Libro',
            'title' => $book->ebook_display ?: $book->ebook_title,
            'subtitle' => $book->ebook_editorial,
            'meta' => [
                'Autor' => $book->ebook_author,
                'Año' => $book->ebook_year,
                'Páginas' => $book->ebook_pages,
                'Código' => ctype_digit((string) $book->ebook_code) ? str_pad((string) $book->ebook_code, 6, '0', STR_PAD_LEFT) : $book->ebook_code,
            ],
            'tags' => Tags::split($book->client_tags),
            'description' => $book->details_text,
            'viewerUrl' => $fileUrl,
            'downloadUrl' => $downloadUrl,
            'downloadLabel' => $book->has_file ? 'Descargar PDF' : 'Abrir en una pestaña nueva',
        ]);
    }

    public function showDocument(Request $request, string $repository): View
    {
        $doc = $this->readableDocuments($request->user()->client_id)->findOrFail($repository);

        $this->recordView($request, ['repository_id' => $doc->id]);

        return view('user.reader', [
            'kindLabel' => 'Documento',
            'title' => $doc->display_title,
            'subtitle' => $doc->repo_editorial,
            'meta' => [
                'Autor' => $doc->repo_author,
                'Año' => $doc->repo_year,
                'Páginas' => $doc->repo_pages,
                'Código' => $doc->repo_code,
            ],
            'tags' => Tags::split($doc->repo_tags),
            'description' => null,
            'viewerUrl' => route('user.documents.file', $doc),
            'downloadUrl' => route('user.documents.download', $doc),
            'downloadLabel' => 'Descargar PDF',
        ]);
    }

    /** PDF en línea del documento (lo usa el visor). El archivo está en un disco privado. */
    public function documentFile(Request $request, string $repository): StreamedResponse
    {
        $doc = $this->readableDocuments($request->user()->client_id)->findOrFail($repository);
        abort_unless($this->disk()->exists($doc->repo_file), 404);

        return $this->disk()->response($doc->repo_file, $doc->download_name, [
            'Content-Type' => 'application/pdf',
            'X-Content-Type-Options' => 'nosniff',
            'Cache-Control' => 'private, no-store',
        ]);
    }

    public function documentDownload(Request $request, string $repository): StreamedResponse
    {
        $doc = $this->readableDocuments($request->user()->client_id)->findOrFail($repository);
        abort_unless($this->disk()->exists($doc->repo_file), 404);

        return $this->disk()->download($doc->repo_file, $doc->download_name, [
            'X-Content-Type-Options' => 'nosniff',
        ]);
    }

    /** PDF en línea del ebook del catálogo (lo usa el visor). El archivo está en un disco privado. */
    public function ebookFile(Request $request, string $ebook): StreamedResponse
    {
        $book = $this->readableEbooks($request->user()->client_id)->findOrFail($ebook);
        abort_unless($book->has_file && $this->catalogDisk()->exists($book->ebook_file), 404);

        return $this->catalogDisk()->response($book->ebook_file, $book->download_name, [
            'Content-Type' => 'application/pdf',
            'X-Content-Type-Options' => 'nosniff',
            'Cache-Control' => 'private, no-store',
        ]);
    }

    public function ebookDownload(Request $request, string $ebook): StreamedResponse
    {
        $book = $this->readableEbooks($request->user()->client_id)->findOrFail($ebook);
        abort_unless($book->has_file && $this->catalogDisk()->exists($book->ebook_file), 404);

        return $this->catalogDisk()->download($book->ebook_file, $book->download_name, [
            'X-Content-Type-Options' => 'nosniff',
        ]);
    }

    /** @param array<string, string> $target ['ebook_id' => ...] o ['repository_id' => ...] */
    private function recordView(Request $request, array $target): void
    {
        try {
            $user = $request->user();

            $alreadyCounted = EbookView::query()
                ->where('user_id', $user->id)
                ->where($target)
                ->where('created_at', '>=', now()->subMinutes(self::DEDUPE_MINUTES))
                ->exists();

            if ($alreadyCounted) {
                return;
            }

            (new EbookView())->forceFill([
                'client_id' => $user->client_id,
                'user_id' => $user->id,
                'viewed' => true,
            ] + $target)->save();
        } catch (\Throwable $e) {
            // Un fallo al registrar la lectura no debe impedir leer el libro
            report($e);
        }
    }
}
