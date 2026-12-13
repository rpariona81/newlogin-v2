<?php

namespace App\Http\Controllers\Manager;

use App\Http\Controllers\Controller;
use App\Http\Requests\Manager\EbookRequest;
use App\Models\Catalog;
use App\Models\Ebook;
use App\Support\PublicImage;
use App\Support\Tags;
use Illuminate\Filesystem\FilesystemAdapter;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Illuminate\View\View;
use Symfony\Component\HttpFoundation\StreamedResponse;

/**
 * Catálogo global de libros (t_ebooks). Cada institución ve solo los que el gestor le autoriza.
 * Los libros no se eliminan: se retiran del catálogo (ebook_available = false) y se pueden reactivar.
 */
class EbookController extends Controller
{
    private function disk(): FilesystemAdapter
    {
        return Storage::disk(config('newlogin.catalog.disk', 'local'));
    }

    public function index(Request $request): View
    {
        $estado = in_array($request->query('estado'), ['available', 'unavailable'], true) ? $request->query('estado') : 'all';
        $category = Str::isUuid((string) $request->query('categoria')) ? $request->query('categoria') : null;

        $ebooks = Ebook::query()
            ->with('catalog:id,catalog_name')
            ->withCount(['clients as clients_count' => fn ($q) => $q->where('t_client_ebook.authorized', true)])
            ->search($request->query('q'))
            ->when($estado === 'available', fn ($q) => $q->where('ebook_available', true))
            ->when($estado === 'unavailable', fn ($q) => $q->where('ebook_available', false))
            ->when($category, fn ($q) => $q->where('catalog_id', $category))
            ->orderBy('ebook_title')
            ->paginate(15)
            ->withQueryString();

        return view('manager.ebooks.index', [
            'ebooks' => $ebooks,
            'estado' => $estado,
            'category' => $category,
            'categories' => Catalog::orderBy('catalog_name')->get(['id', 'catalog_name']),
        ]);
    }

    public function create(): View
    {
        return view('manager.ebooks.create', [
            'categories' => Catalog::orderBy('catalog_name')->get(['id', 'catalog_name']),
            'maxMb' => EbookRequest::maxMegabytes(),
        ]);
    }

    public function store(EbookRequest $request): RedirectResponse
    {
        $data = $request->safe()->except(['cover', 'remove_cover', 'ebook_file']);
        $data['ebook_tags'] = Tags::normalize($data['ebook_tags'] ?? null);

        $ebook = new Ebook($data);
        $ebook->ebook_code ??= $this->newCode();
        $ebook->ebook_alias = Str::slug($ebook->ebook_title);

        if ($request->hasFile('cover')) {
            $ebook->ebook_front_page = PublicImage::store($request->file('cover'), 'covers');
        }

        $newPath = null;
        if ($request->hasFile('ebook_file')) {
            $file = $request->file('ebook_file');
            $newPath = $file->storeAs(
                'catalog/ebooks',
                Str::uuid() . '.pdf',
                ['disk' => config('newlogin.catalog.disk', 'local')]
            );

            if ($newPath === false) {
                return back()->withInput()->withErrors(['ebook_file' => 'No se pudo guardar el archivo. Intenta nuevamente.']);
            }

            $ebook->ebook_file = $newPath;
            $ebook->ebook_size = (string) $file->getSize();
            $ebook->ebook_format = 'PDF';
        }

        try {
            $ebook->save();
        } catch (\Throwable $e) {
            if ($newPath) {
                $this->disk()->delete($newPath); // no dejar archivos huérfanos si falla la base de datos
            }

            throw $e;
        }

        return redirect()
            ->route('manager.ebooks.index')
            ->with('success', "Se creó el libro «{$ebook->ebook_title}». Autorízalo a las instituciones desde la ficha de cada una.");
    }

    public function edit(string $ebook): View
    {
        return view('manager.ebooks.edit', [
            'ebook' => Ebook::findOrFail($ebook),
            'categories' => Catalog::orderBy('catalog_name')->get(['id', 'catalog_name']),
            'maxMb' => EbookRequest::maxMegabytes(),
        ]);
    }

    public function update(EbookRequest $request, string $ebook): RedirectResponse
    {
        $target = Ebook::findOrFail($ebook);

        $data = $request->safe()->except(['cover', 'remove_cover', 'ebook_file']);
        $data['ebook_tags'] = Tags::normalize($data['ebook_tags'] ?? null);

        $target->fill($data);
        $target->ebook_code ??= $this->newCode();

        if ($request->hasFile('cover')) {
            PublicImage::delete($target->ebook_front_page);
            $target->ebook_front_page = PublicImage::store($request->file('cover'), 'covers');
        } elseif ($request->boolean('remove_cover')) {
            PublicImage::delete($target->ebook_front_page);
            $target->ebook_front_page = null;
        }

        $oldPath = $target->ebook_file;
        $newPath = null;

        if ($request->hasFile('ebook_file')) {
            $file = $request->file('ebook_file');

            // Nombre interno aleatorio: nunca se usa el nombre que envía el usuario.
            $newPath = $file->storeAs(
                'catalog/ebooks',
                Str::uuid() . '.pdf',
                ['disk' => config('newlogin.catalog.disk', 'local')]
            );

            if ($newPath === false) {
                return back()->withInput()->withErrors(['ebook_file' => 'No se pudo guardar el archivo. Intenta nuevamente.']);
            }

            $target->ebook_file = $newPath;
            $target->ebook_size = (string) $file->getSize();
            $target->ebook_format = 'PDF';
        }

        try {
            $target->save();
        } catch (\Throwable $e) {
            if ($newPath) {
                $this->disk()->delete($newPath); // no dejar archivos huérfanos si falla la base de datos
            }

            throw $e;
        }

        if ($newPath && $oldPath && $oldPath !== $newPath) {
            $this->disk()->delete($oldPath);
        }

        return redirect()
            ->route('manager.ebooks.index')
            ->with('success', $newPath ? "Se actualizó el libro «{$target->ebook_title}» y se reemplazó el archivo." : "Se actualizó el libro «{$target->ebook_title}».");
    }

    /** PDF en línea (visor). */
    public function file(string $ebook): StreamedResponse
    {
        $ebook = Ebook::findOrFail($ebook);
        abort_unless($ebook->has_file && $this->disk()->exists($ebook->ebook_file), 404);

        return $this->disk()->response($ebook->ebook_file, $ebook->download_name, [
            'Content-Type' => 'application/pdf',
            'X-Content-Type-Options' => 'nosniff',
            'Cache-Control' => 'private, no-store',
        ]);
    }

    public function download(string $ebook): StreamedResponse
    {
        $ebook = Ebook::findOrFail($ebook);
        abort_unless($ebook->has_file && $this->disk()->exists($ebook->ebook_file), 404);

        return $this->disk()->download($ebook->ebook_file, $ebook->download_name, [
            'X-Content-Type-Options' => 'nosniff',
        ]);
    }

    /** Retira o reactiva un libro. Retirado, deja de verse en TODAS las instituciones (conserva sus autorizaciones). */
    public function toggle(string $ebook): RedirectResponse
    {
        $target = Ebook::findOrFail($ebook);
        $target->forceFill(['ebook_available' => ! $target->ebook_available])->save();

        return back()->with('success', $target->ebook_available
            ? "«{$target->ebook_title}» volvió al catálogo."
            : "«{$target->ebook_title}» fue retirado del catálogo.");
    }

    private function newCode(): string
    {
        do {
            $code = 'LIB-' . strtoupper(Str::random(8));
        } while (Ebook::withTrashed()->where('ebook_code', $code)->exists());

        return $code;
    }
}
