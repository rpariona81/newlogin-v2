<?php

namespace App\Http\Controllers\Admin;

use App\Http\Requests\Admin\ProgramRequest;
use App\Models\OfferClient;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

/** Programas de estudios ofertados por el cliente del administrador. */
class ProgramController extends AdminController
{
    private function clientId(): string
    {
        return auth()->user()->client_id;
    }

    /**
     * Solo programas del cliente del administrador. Todas las búsquedas por id parten de aquí:
     * en CI3 editar y eliminar usaban findOrFail($id) a secas, así que cualquier administrador
     * podía modificar o borrar programas de otro cliente cambiando el id.
     */
    private function managedPrograms(): Builder
    {
        return OfferClient::query()->ofClient($this->clientId());
    }

    public function index(Request $request): View
    {
        $programs = $this->managedPrograms()
            ->search($request->query('q'))
            ->orderBy('career_offered')
            ->paginate(15)
            ->withQueryString();

        return view('admin.programs.index', ['programs' => $programs]);
    }

    public function create(): View
    {
        return view('admin.programs.create');
    }

    public function store(ProgramRequest $request): RedirectResponse
    {
        $program = new OfferClient($request->validated());
        $program->client_id = $this->clientId();
        $program->save();

        return redirect()
            ->route('admin.programs.index')
            ->with('success', "Se creó el programa «{$program->career_offered}».");
    }

    public function edit(string $program): View
    {
        return view('admin.programs.edit', [
            'program' => $this->managedPrograms()->findOrFail($program),
        ]);
    }

    public function update(ProgramRequest $request, string $program): RedirectResponse
    {
        $target = $this->managedPrograms()->findOrFail($program);
        $target->update($request->validated());

        return redirect()
            ->route('admin.programs.index')
            ->with('success', "Se actualizó el programa «{$target->career_offered}».");
    }

    public function destroy(string $program): RedirectResponse
    {
        $target = $this->managedPrograms()->findOrFail($program);
        $name = $target->career_offered;
        $target->delete();

        return redirect()
            ->route('admin.programs.index')
            ->with('success', "Se eliminó el programa «{$name}».");
    }
}
