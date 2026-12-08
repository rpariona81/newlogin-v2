<?php

namespace App\Http\Controllers\User;

use App\Http\Controllers\Controller;
use App\Models\ClientEbook;
use App\Models\ClientRepository;
use App\Support\Tags;
use App\Support\UserCatalog;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Illuminate\View\View;

/** Catálogo del usuario: libros autorizados + documentos del repositorio de su institución. */
class CatalogController extends Controller
{
    public function index(Request $request): View
    {
        $clientId = $request->user()->client_id;

        $q = Str::limit(trim((string) $request->query('q')), 100, '');
        $tag = Tags::sanitize($request->query('etiqueta'));

        return view('user.catalog.index', [
            'items' => UserCatalog::paginate($clientId, $q !== '' ? $q : null, $tag),
            'tags' => Tags::unique(ClientEbook::tagsFor($clientId)->merge(ClientRepository::tagsFor($clientId))),
            'tag' => $tag,
            'q' => $q,
        ]);
    }
}
