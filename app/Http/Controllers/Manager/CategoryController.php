<?php

namespace App\Http\Controllers\Manager;

use App\Http\Controllers\Controller;
use App\Http\Requests\Manager\CategoryRequest;
use App\Models\Catalog;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Illuminate\View\View;

/** Categorías de libros (tabla t_catalogs). */
class CategoryController extends Controller
{
    public function index(Request $request): View
    {
        $text = trim((string) $request->query('q'));

        $categories = Catalog::query()
            ->withCount('ebooks')
            ->when($text !== '', fn ($q) => $q->where(fn ($w) => $w
                ->whereLike('catalog_name', '%' . $text . '%', caseSensitive: false)
                ->orWhereLike('catalog_code', '%' . $text . '%', caseSensitive: false)))
            ->orderBy('catalog_name')
            ->paginate(15)
            ->withQueryString();

        return view('manager.categories.index', ['categories' => $categories]);
    }

    public function create(): View
    {
        return view('manager.categories.create');
    }

    public function store(CategoryRequest $request): RedirectResponse
    {
        $category = new Catalog($request->validated());
        $category->catalog_alias = Str::slug($category->catalog_name);
        $category->save();

        return redirect()->route('manager.categories.index')->with('success', "Se creó la categoría «{$category->catalog_name}».");
    }

    public function edit(string $category): View
    {
        return view('manager.categories.edit', ['category' => Catalog::findOrFail($category)]);
    }

    public function update(CategoryRequest $request, string $category): RedirectResponse
    {
        $target = Catalog::findOrFail($category);
        $target->fill($request->validated());
        $target->catalog_alias = Str::slug($target->catalog_name);
        $target->save();

        return redirect()->route('manager.categories.index')->with('success', "Se actualizó la categoría «{$target->catalog_name}».");
    }

    /** Solo se elimina una categoría sin libros. */
    public function destroy(string $category): RedirectResponse
    {
        $target = Catalog::withCount('ebooks')->findOrFail($category);

        if ($target->ebooks_count > 0) {
            return back()->with('error', "«{$target->catalog_name}» tiene {$target->ebooks_count} libros: muévelos a otra categoría antes de eliminarla.");
        }

        $target->delete();

        return back()->with('success', "Se eliminó la categoría «{$target->catalog_name}».");
    }
}
