<?php

namespace App\Http\Controllers\Manager;

use App\Http\Controllers\Controller;
use App\Http\Requests\Manager\ClientRequest;
use App\Models\Client;
use App\Support\PublicImage;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

/** Instituciones (clientes) de la plataforma. No se eliminan: se suspenden, para conservar su historial. */
class ClientController extends Controller
{
    /** Conteos que se muestran en el listado y en la ficha de la institución. */
    private function counts(): array
    {
        return [
            'users as admins_count' => fn ($q) => $q->withRole('admin'),
            'users as users_count' => fn ($q) => $q->withRole('user')->approved()->where('enabled', true),
            'repositories as slots_total',
            'repositories as slots_used' => fn ($q) => $q->whereNotNull('repo_file'),
            'ebooks as books_count' => fn ($q) => $q->where('t_client_ebook.authorized', true),
        ];
    }

    public function index(Request $request): View
    {
        $estado = in_array($request->query('estado'), ['active', 'suspended'], true) ? $request->query('estado') : 'all';
        $text = trim((string) $request->query('q'));

        $clients = Client::query()
            ->withCount($this->counts())
            ->when($text !== '', function ($query) use ($text) {
                $like = '%' . $text . '%';
                $query->where(fn ($w) => $w->where('client_display', 'like', $like)
                    ->orWhere('client_name', 'like', $like)
                    ->orWhere('client_subdomain', 'like', $like)
                    ->orWhere('client_email', 'like', $like));
            })
            ->when($estado === 'active', fn ($query) => $query->where('status', true))
            ->when($estado === 'suspended', fn ($query) => $query->where('status', false))
            ->orderBy('client_display')
            ->paginate(15)
            ->withQueryString();

        return view('manager.clients.index', ['clients' => $clients, 'estado' => $estado]);
    }

    public function create(): View
    {
        return view('manager.clients.create');
    }

    public function store(ClientRequest $request): RedirectResponse
    {
        $client = new Client($request->safe()->except(['logo', 'remove_logo']));

        if ($request->hasFile('logo')) {
            $client->client_logo = PublicImage::store($request->file('logo'), 'logos');
        }

        $client->save();

        return redirect()
            ->route('manager.clients.show', $client)
            ->with('success', "Se creó la institución «{$client->client_display}». Ahora agrega sus administradores, cupos y libros.");
    }

    public function show(string $client): View
    {
        return view('manager.clients.show', [
            'client' => Client::withCount($this->counts())->findOrFail($client),
        ]);
    }

    public function edit(string $client): View
    {
        return view('manager.clients.edit', ['client' => Client::findOrFail($client)]);
    }

    public function update(ClientRequest $request, string $client): RedirectResponse
    {
        $target = Client::findOrFail($client);
        $target->fill($request->safe()->except(['logo', 'remove_logo']));

        if ($request->hasFile('logo')) {
            PublicImage::delete($target->client_logo);
            $target->client_logo = PublicImage::store($request->file('logo'), 'logos');
        } elseif ($request->boolean('remove_logo')) {
            PublicImage::delete($target->client_logo);
            $target->client_logo = null;
        }

        $target->save();

        return redirect()
            ->route('manager.clients.show', $target)
            ->with('success', "Se actualizaron los datos de «{$target->client_display}».");
    }

    public function enable(string $client): RedirectResponse
    {
        $target = Client::findOrFail($client);
        $target->forceFill(['status' => true])->save();

        return back()->with('success', "«{$target->client_display}» fue activada.");
    }

    public function disable(string $client): RedirectResponse
    {
        $target = Client::findOrFail($client);
        $target->forceFill(['status' => false])->save();

        return back()->with('success', "«{$target->client_display}» fue suspendida.");
    }
}
