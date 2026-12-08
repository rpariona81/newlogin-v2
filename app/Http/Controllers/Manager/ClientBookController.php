<?php

namespace App\Http\Controllers\Manager;

use App\Http\Controllers\Controller;
use App\Http\Requests\Manager\BookAuthorizationRequest;
use App\Models\Client;
use App\Models\ClientEbook;
use App\Models\Ebook;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\View\View;

/** Qué libros del catálogo global puede ver cada institución (t_client_ebook.authorized). */
class ClientBookController extends Controller
{
    public function index(Request $request, string $client): View
    {
        $institution = Client::findOrFail($client);
        $estado = in_array($request->query('estado'), ['authorized', 'not_authorized'], true) ? $request->query('estado') : 'all';

        $books = Ebook::query()
            ->leftJoin('t_client_ebook as ce', function ($join) use ($institution) {
                $join->on('ce.ebook_id', '=', 't_ebooks.id')->where('ce.client_id', '=', $institution->id);
            })
            ->select('t_ebooks.*', 'ce.authorized as client_authorized')
            ->where('t_ebooks.ebook_available', true)
            ->search($request->query('q'))
            ->when($estado === 'authorized', fn ($q) => $q->where('ce.authorized', true))
            ->when($estado === 'not_authorized', fn ($q) => $q->where(fn ($w) => $w->whereNull('ce.id')->orWhere('ce.authorized', false)))
            ->orderBy('t_ebooks.ebook_title')
            ->paginate(15)
            ->withQueryString();

        return view('manager.clients.books.index', [
            'client' => $institution,
            'books' => $books,
            'estado' => $estado,
            'authorizedCount' => ClientEbook::where('client_id', $institution->id)->where('authorized', true)->count(),
        ]);
    }

    public function update(BookAuthorizationRequest $request, string $client): RedirectResponse
    {
        $institution = Client::findOrFail($client);
        $ids = array_values(array_unique($request->validated('ebooks')));
        $action = $request->validated('action');

        DB::transaction(function () use ($institution, $ids, $action) {
            $rows = ClientEbook::where('client_id', $institution->id)->whereIn('ebook_id', $ids);

            if ($action === 'revoke') {
                // Solo cambia el indicador: se conservan las etiquetas que la institución ya había puesto
                $rows->update(['authorized' => false]);

                return;
            }

            $existing = (clone $rows)->pluck('ebook_id')->all();

            if ($existing) {
                ClientEbook::where('client_id', $institution->id)->whereIn('ebook_id', $existing)->update(['authorized' => true]);
            }

            foreach (array_diff($ids, $existing) as $ebookId) {
                ClientEbook::create(['client_id' => $institution->id, 'ebook_id' => $ebookId, 'authorized' => true]);
            }
        });

        $n = count($ids);

        return back()->with('success', $action === 'revoke'
            ? "Se retiró el acceso a {$n} " . ($n === 1 ? 'libro.' : 'libros.')
            : "Se autorizó {$n} " . ($n === 1 ? 'libro.' : 'libros.'));
    }
}
