@extends('admin.layouts.main')

@section('title', $repo->display_title)

@section('content')
    <div class="card mb-6">
        <div class="card-body">
            <div class="d-flex flex-wrap justify-content-between align-items-start gap-4 mb-6">
                <div>
                    <h2 class="fw-bolder mb-1">{{ $repo->display_title }}</h2>
                    @if ($repo->repo_editorial)
                        <div class="text-gray-500 fw-bold fs-5">{{ $repo->repo_editorial }}</div>
                    @endif
                    <div class="text-muted fs-7 mt-1">
                        @if ($repo->repo_code)
                            Código {{ $repo->repo_code }}
                        @else
                            Disponible para editar
                        @endif
                    </div>
                </div>
                <div class="d-flex flex-wrap gap-2">
                    <a href="{{ route('admin.repositories.edit', $repo) }}" class="btn btn-light-warning">Editar</a>
                    @if ($repo->has_file)
                        <a href="{{ route('admin.repositories.download', $repo) }}" class="btn btn-light-primary">Descargar PDF</a>
                    @endif
                    <a href="{{ route('admin.repositories.index') }}" class="btn btn-light">Volver al listado</a>
                </div>
            </div>

            <div class="row g-4 mb-6">
                @foreach ([
                    'Título' => $repo->repo_title,
                    'Autor' => $repo->repo_author,
                    'ISBN' => $repo->repo_isbn,
                    'Año' => $repo->repo_year,
                    'Páginas' => $repo->repo_pages,
                    'Tamaño del archivo' => $repo->size_human,
                ] as $label => $value)
                    <div class="col-md-4">
                        <div class="text-muted fs-7">{{ $label }}</div>
                        <div class="fw-semibold text-gray-800">{{ $value ?: '—' }}</div>
                    </div>
                @endforeach
            </div>

            <div>
                <div class="fw-bold text-gray-700 mb-2">Etiquetas</div>
                @forelse (\App\Support\Tags::split($repo->repo_tags) as $label)
                    <span class="badge badge-light-primary me-1">{{ $label }}</span>
                @empty
                    <span class="text-muted">Sin etiquetas.</span>
                @endforelse
            </div>
        </div>
    </div>

    <div class="card">
        <div class="card-header pt-5 border-0">
            <h3 class="card-title fw-bolder">Vista del documento</h3>
        </div>
        <div class="card-body pt-0">
            @if ($repo->has_file)
                <object data="{{ route('admin.repositories.file', $repo) }}" type="application/pdf" class="w-100"
                    style="height: 75vh;">
                    <p>
                        Este navegador no puede mostrar el PDF en línea.
                        <a href="{{ route('admin.repositories.download', $repo) }}">Descárgalo aquí</a>.
                    </p>
                </object>
            @else
                <div class="text-muted">Este repositorio todavía no tiene un archivo. Súbelo desde «Editar».</div>
            @endif
        </div>
    </div>
@endsection
