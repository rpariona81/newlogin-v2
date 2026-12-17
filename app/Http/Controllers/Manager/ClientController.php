<?php

namespace App\Http\Controllers\Manager;

use App\Http\Controllers\Controller;
use App\Http\Requests\Manager\ClientRequest;
use App\Models\Client;
use App\Support\ClientSchema;
use App\Support\PublicImage;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\View\View;

/** Instituciones (clientes) de la plataforma. No se eliminan: se suspenden, para conservar su historial. */
class ClientController extends Controller
{
    /** Conteos que se muestran en el listado y en la ficha de la institución. */
    private function counts(): array
    {
        return [
            'ebooks as books_count' => fn ($q) => $q->where('t_client_ebook.authorized', true),
        ];
    }

    /** Carga conteos de tablas por-schema para un cliente. */
    private function hydrateSchemaCounts(Client $client): Client
    {
        $client->books_count = $client->books_count ?? $client->ebooks()->where('t_client_ebook.authorized', true)->count();
        if (blank($client->client_schemadb)) {
            $client->admins_count = 0;
            $client->users_count = 0;
            $client->slots_total = 0;
            $client->slots_used = 0;
            return $client;
        }

        ClientSchema::runFor($client, function () use ($client) {
            $client->admins_count = \App\Models\User::query()->ofClient($client->id)->withRole('admin')->count();
            $client->users_count = \App\Models\User::query()->ofClient($client->id)->withRole('user')->approved()->where('enabled', true)->count();
            $client->slots_total = \App\Models\ClientRepository::query()->ofClient($client->id)->count();
            $client->slots_used = \App\Models\ClientRepository::query()->ofClient($client->id)->whereNotNull('repo_file')->count();
        });

        return $client;
    }

    public function index(Request $request): View
    {
        $estado = in_array($request->query('estado'), ['active', 'suspended'], true) ? $request->query('estado') : 'all';
        $text = trim((string) $request->query('q'));

        $clients = Client::query()
            ->withCount($this->counts())
            ->when($text !== '', function ($query) use ($text) {
                $like = '%' . $text . '%';
                $query->where(fn ($w) => $w->whereLike('client_display', $like, caseSensitive: false)
                    ->orWhereLike('client_name', $like, caseSensitive: false)
                    ->orWhereLike('client_subdomain', $like, caseSensitive: false)
                    ->orWhereLike('client_email', $like, caseSensitive: false));
            })
            ->when($estado === 'active', fn ($query) => $query->where('status', true))
            ->when($estado === 'suspended', fn ($query) => $query->where('status', false))
            ->orderBy('client_display')
            ->paginate(15)
            ->withQueryString();

        $clients->getCollection()->transform(fn ($c) => $this->hydrateSchemaCounts($c));
        ClientSchema::reset();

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

        DB::transaction(function () use ($client) {
            $client->save();
            // Crea el schema PostgreSQL del cliente y sus tablas base.
            ClientSchema::provision($client->client_schemadb);
        });

        return redirect()
            ->route('manager.clients.show', $client)
            ->with('success', "Se creó la institución «{$client->client_display}». Ahora agrega sus administradores, cupos y libros.");
    }

    public function show(string $client): View
    {
        $institution = Client::withCount($this->counts())->findOrFail($client);
        $this->hydrateSchemaCounts($institution);
        ClientSchema::reset();

        return view('manager.clients.show', [
            'client' => $institution,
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

        DB::transaction(function () use ($target) {
            $target->save();
            // Garantiza que el schema (nuevo o existente) esté provisionado.
            ClientSchema::provision($target->client_schemadb);
        });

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
