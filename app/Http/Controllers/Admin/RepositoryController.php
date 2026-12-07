<?php

namespace App\Http\Controllers\Admin;

use App\Http\Requests\Admin\RepositoryRequest;
use App\Models\ClientRepository;
use App\Support\Tags;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Filesystem\FilesystemAdapter;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Illuminate\View\View;
use Symfony\Component\HttpFoundation\StreamedResponse;

/**
 * Repositorios del cliente: documentos propios en PDF.
 * Los PDF se guardan en un disco PRIVADO y solo se sirven a través de este controlador, tras
 * verificar que pertenecen al cliente del administrador (en CI3 quedaban en una carpeta pública).
 */
class RepositoryController extends AdminController
{
    private function clientId(): string
    {
        return auth()->user()->client_id;
    }

    private function disk(): FilesystemAdapter
    {
        return Storage::disk(config('newlogin.repository.disk', 'local'));
    }

    /** Solo repositorios del cliente del administrador (evita ver o editar los de otros clientes). */
    private function managedRepositories(): Builder
    {
        return ClientRepository::query()->ofClient($this->clientId());
    }

    public function index(Request $request): View
    {
        $tag = Tags::sanitize($request->query('etiqueta'));

        $repositories = $this->managedRepositories()
            ->where('repo_available', true)
            ->search($request->query('q'))
            ->withTag($tag)
            ->orderByRaw('CASE WHEN repo_title IS NULL THEN 1 ELSE 0 END') // cupos vacíos al final
            ->orderBy('repo_title')
            ->orderBy('created_at')
            ->paginate(15)
            ->withQueryString();

        return view('admin.repositories.index', [
            'repositories' => $repositories,
            'tags' => ClientRepository::tagsFor($this->clientId()),
            'tag' => $tag,
        ]);
    }

    public function show(string $repository): View
    {
        return view('admin.repositories.show', [
            'repo' => $this->managedRepositories()->findOrFail($repository),
        ]);
    }

    public function edit(string $repository): View
    {
        return view('admin.repositories.edit', [
            'repo' => $this->managedRepositories()->findOrFail($repository),
            'tags' => ClientRepository::tagsFor($this->clientId()),
            'maxMb' => RepositoryRequest::maxMegabytes(),
        ]);
    }

    public function update(RepositoryRequest $request, string $repository): RedirectResponse
    {
        $repo = $this->managedRepositories()->findOrFail($repository);

        $data = $request->safe()->only([
            'repo_title', 'repo_display', 'repo_isbn', 'repo_author', 'repo_editorial', 'repo_year', 'repo_pages',
        ]);
        $data['repo_tags'] = Tags::normalize($request->validated('repo_tags'));

        $oldPath = $repo->repo_file;
        $newPath = null;

        if ($request->hasFile('repo_file')) {
            $file = $request->file('repo_file');
            $size = $file->getSize();

            // Nombre interno aleatorio: nunca se usa el nombre que envía el usuario.
            $newPath = $file->storeAs(
                'repositories/' . $this->clientId(),
                Str::uuid() . '.pdf',
                ['disk' => config('newlogin.repository.disk', 'local')]
            );

            if ($newPath === false) {
                return back()->withInput()->withErrors(['repo_file' => 'No se pudo guardar el archivo. Intenta nuevamente.']);
            }

            $data['repo_file'] = $newPath;
            $data['repo_size'] = (string) $size;
            $data['repo_format'] = 'PDF';

            // El código se genera la primera vez que el cupo recibe un archivo
            $repo->repo_code ??= $this->newCode();
        }

        try {
            $repo->fill($data)->save();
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
            ->route('admin.repositories.show', $repo)
            ->with('success', $newPath ? 'Datos actualizados y archivo reemplazado.' : 'Datos actualizados. El archivo no se modificó.');
    }

    /** PDF en línea (lo usa el visor de la página de detalle). */
    public function file(string $repository): StreamedResponse
    {
        $repo = $this->managedRepositories()->findOrFail($repository);
        abort_unless($repo->has_file && $this->disk()->exists($repo->repo_file), 404);

        return $this->disk()->response($repo->repo_file, $repo->download_name, [
            'Content-Type' => 'application/pdf',
            'X-Content-Type-Options' => 'nosniff',
            'Cache-Control' => 'private, no-store',
        ]);
    }

    public function download(string $repository): StreamedResponse
    {
        $repo = $this->managedRepositories()->findOrFail($repository);
        abort_unless($repo->has_file && $this->disk()->exists($repo->repo_file), 404);

        return $this->disk()->download($repo->repo_file, $repo->download_name, [
            'X-Content-Type-Options' => 'nosniff',
        ]);
    }

    private function newCode(): string
    {
        do {
            $code = 'REP-' . strtoupper(Str::random(8));
        } while (ClientRepository::withTrashed()->where('repo_code', $code)->exists());

        return $code;
    }
}
