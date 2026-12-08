<?php

namespace App\Http\Controllers\Manager;

use App\Http\Controllers\Controller;
use App\Http\Requests\Manager\EbookRequest;
use App\Models\Catalog;
use App\Models\Ebook;
use App\Support\PublicImage;
use App\Support\Tags;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Illuminate\View\View;

/**
 * Catálogo global de libros (t_ebooks). Cada institución ve solo los que el gestor le autoriza.
 * Los libros no se eliminan: se retiran del catálogo (ebook_available = false) y se pueden reactivar.
 */
class EbookController extends Controller
{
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
        return view('manager.ebooks.create', ['categories' => Catalog::orderBy('catalog_name')->get(['id', 'catalog_name'])]);
    }

    public function store(EbookRequest $request): RedirectResponse
    {
        $data = $request->safe()->except(['cover', 'remove_cover']);
        $data['ebook_tags'] = Tags::normalize($data['ebook_tags'] ?? null);

        $ebook = new Ebook($data);
        $ebook->ebook_code ??= $this->newCode();
        $ebook->ebook_alias = Str::slug($ebook->ebook_title);

        if ($request->hasFile('cover')) {
            $ebook->ebook_front_page = PublicImage::store($request->file('cover'), 'covers');
        }

        $ebook->save();

        return redirect()
            ->route('manager.ebooks.index')
            ->with('success', "Se creó el libro «{$ebook->ebook_title}». Autorízalo a las instituciones desde la ficha de cada una.");
    }

    public function edit(string $ebook): View
    {
        return view('manager.ebooks.edit', [
            'ebook' => Ebook::findOrFail($ebook),
            'categories' => Catalog::orderBy('catalog_name')->get(['id', 'catalog_name']),
        ]);
    }

    public function update(EbookRequest $request, string $ebook): RedirectResponse
    {
        $target = Ebook::findOrFail($ebook);

        $data = $request->safe()->except(['cover', 'remove_cover']);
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

        $target->save();

        return redirect()
            ->route('manager.ebooks.index')
            ->with('success', "Se actualizó el libro «{$target->ebook_title}».");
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
