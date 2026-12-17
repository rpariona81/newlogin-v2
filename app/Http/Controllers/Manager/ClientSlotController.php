<?php

namespace App\Http\Controllers\Manager;

use App\Http\Controllers\Controller;
use App\Http\Requests\Manager\SlotRequest;
use App\Models\Client;
use App\Models\ClientRepository;
use App\Support\ClientSchema;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\View\View;

/**
 * Cupos de repositorio de una institución. El gestor define cuántos tiene; el administrador de la
 * institución solo los completa (título, datos y PDF). Un cupo "vacío" no tiene título ni archivo.
 */
class ClientSlotController extends Controller
{
    private function slots(Client $client): Builder
    {
        return ClientRepository::query()->ofClient($client->id);
    }

    private function client(string $client): Client
    {
        $institution = Client::findOrFail($client);
        ClientSchema::setForClient($institution);
        return $institution;
    }

    private function onlyEmpty(Builder $query): Builder
    {
        return $query->whereNull('repo_title')->whereNull('repo_file');
    }

    public function index(Request $request, string $client): View
    {
        $institution = $this->client($client);
        $estado = in_array($request->query('estado'), ['used', 'empty'], true) ? $request->query('estado') : 'all';

        $total = $this->slots($institution)->count();
        $empty = $this->onlyEmpty($this->slots($institution))->count();

        $slots = $this->slots($institution)
            ->when($estado === 'empty', fn ($q) => $this->onlyEmpty($q))
            ->when($estado === 'used', fn ($q) => $q->where(fn ($w) => $w->whereNotNull('repo_title')->orWhereNotNull('repo_file')))
            ->orderBy('created_at')
            ->orderBy('id')
            ->paginate(15)
            ->withQueryString();

        return view('manager.clients.slots.index', [
            'client' => $institution,
            'slots' => $slots,
            'estado' => $estado,
            'stats' => [
                'total' => $total,
                'empty' => $empty,
                'used' => $total - $empty,
                'files' => $this->slots($institution)->whereNotNull('repo_file')->count(),
            ],
        ]);
    }

    /** Agrega N cupos vacíos. */
    public function store(SlotRequest $request, string $client): RedirectResponse
    {
        $institution = $this->client($client);
        $quantity = (int) $request->validated('quantity');

        DB::transaction(function () use ($institution, $quantity) {
            for ($i = 0; $i < $quantity; $i++) {
                // client_id no es asignable en masa: se asigna de forma explícita
                (new ClientRepository())->forceFill([
                    'client_id' => $institution->id,
                    'repo_available' => true,
                ])->save();
            }
        });

        return back()->with('success', "Se agregaron {$quantity} cupos de repositorio.");
    }

    /** Quita hasta N cupos VACÍOS (los más recientes). Los cupos con datos o archivo no se tocan. */
    public function destroyEmpty(SlotRequest $request, string $client): RedirectResponse
    {
        $institution = $this->client($client);
        $quantity = (int) $request->validated('quantity');

        $ids = $this->onlyEmpty($this->slots($institution))
            ->orderByDesc('created_at')
            ->limit($quantity)
            ->pluck('id');

        if ($ids->isEmpty()) {
            return back()->with('error', 'No hay cupos vacíos para quitar.');
        }

        ClientRepository::whereIn('id', $ids)->delete(); // eliminación lógica (SoftDeletes)

        return back()->with('success', "Se quitaron {$ids->count()} cupos vacíos.");
    }

    public function destroy(string $client, string $slot): RedirectResponse
    {
        $institution = $this->client($client);
        $target = $this->slots($institution)->findOrFail($slot);

        if (filled($target->repo_title) || filled($target->repo_file)) {
            return back()->with('error', 'Ese cupo ya tiene datos o un archivo: solo se pueden quitar cupos vacíos.');
        }

        $target->delete();

        return back()->with('success', 'Se quitó el cupo.');
    }
}
