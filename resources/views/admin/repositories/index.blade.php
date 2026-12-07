@extends('admin.layouts.main')

@section('title', 'Repositorio')

@section('content')
    <div class="card">
        <div class="card-header pt-5 border-0">
            <h3 class="card-title fw-bolder">Repositorio de documentos</h3>
        </div>

        <div class="card-body pt-0">
            <form method="GET" action="{{ route('admin.repositories.index') }}" class="d-flex flex-wrap gap-3 mb-6">
                <input type="search" name="q" value="{{ request('q') }}" class="form-control form-control-sm w-300px"
                    placeholder="Buscar por título, autor, ISBN, código o etiqueta" />
                <select name="etiqueta" class="form-select form-select-sm w-200px">
                    <option value="">Todas las etiquetas</option>
                    @foreach ($tags as $name)
                        <option value="{{ $name }}" @selected($tag === $name)>{{ $name }}</option>
                    @endforeach
                </select>
                <button type="submit" class="btn btn-sm btn-light-primary">Filtrar</button>
                @if (request()->filled('q') || $tag)
                    <a href="{{ route('admin.repositories.index') }}" class="btn btn-sm btn-light">Limpiar</a>
                @endif
            </form>

            <div class="table-responsive">
                <table class="table table-row-dashed align-middle gs-0 gy-3">
                    <thead>
                        <tr class="fw-bold text-muted">
                            <th>Código</th>
                            <th>Documento</th>
                            <th class="text-end">Páginas</th>
                            <th>Etiquetas</th>
                            <th>Archivo</th>
                            <th class="text-end">Acciones</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse ($repositories as $repo)
                            <tr>
                                <td>
                                    @if ($repo->repo_code)
                                        {{ $repo->repo_code }}
                                    @else
                                        <span class="badge badge-light-info">Disponible para editar</span>
                                    @endif
                                </td>
                                <td>
                                    <div class="d-flex flex-column">
                                        <a href="{{ route('admin.repositories.show', $repo) }}"
                                            class="text-gray-800 text-hover-primary fw-bold">{{ $repo->display_title }}</a>
                                        @if ($repo->repo_author)
                                            <span class="text-muted fs-7">{{ $repo->repo_author }}</span>
                                        @endif
                                    </div>
                                </td>
                                <td class="text-end">{{ $repo->repo_pages ?? '—' }}</td>
                                <td>
                                    @foreach (\App\Support\Tags::split($repo->repo_tags) as $label)
                                        <span class="badge badge-light-primary me-1">{{ $label }}</span>
                                    @endforeach
                                </td>
                                <td>
                                    @if ($repo->has_file)
                                        <span class="badge badge-light-success">PDF</span>
                                        <span class="text-muted fs-7 ms-1">{{ $repo->size_human }}</span>
                                    @else
                                        <span class="badge badge-light">Sin archivo</span>
                                    @endif
                                </td>
                                <td class="text-end">
                                    <div class="d-inline-flex gap-2">
                                        @if ($repo->has_file)
                                            <a href="{{ route('admin.repositories.show', $repo) }}"
                                                class="btn btn-sm btn-light-primary">Detalle</a>
                                        @endif
                                        <a href="{{ route('admin.repositories.edit', $repo) }}"
                                            class="btn btn-sm btn-light-warning">Editar</a>
                                    </div>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="6" class="text-center text-muted py-10">No se encontraron repositorios.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            <div class="mt-6">{{ $repositories->links('pagination::bootstrap-5') }}</div>
        </div>
    </div>
@endsection
