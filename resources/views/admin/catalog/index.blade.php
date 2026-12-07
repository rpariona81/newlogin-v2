@extends('admin.layouts.main')

@section('title', 'Catálogo')

@section('content')
    <div class="card">
        <div class="card-header pt-5 border-0">
            <h3 class="card-title fw-bolder">Libros disponibles</h3>
        </div>

        <div class="card-body pt-0">
            <form method="GET" action="{{ route('admin.catalog.index') }}" class="d-flex flex-wrap gap-3 mb-6">
                <input type="search" name="q" value="{{ request('q') }}" class="form-control form-control-sm w-300px"
                    placeholder="Buscar por título, autor, editorial o etiqueta" />
                <select name="etiqueta" class="form-select form-select-sm w-200px">
                    <option value="">Todas las etiquetas</option>
                    @foreach ($tags as $name)
                        <option value="{{ $name }}" @selected($tag === $name)>{{ $name }}</option>
                    @endforeach
                </select>
                <button type="submit" class="btn btn-sm btn-light-primary">Filtrar</button>
                @if (request()->filled('q') || $tag)
                    <a href="{{ route('admin.catalog.index') }}" class="btn btn-sm btn-light">Limpiar</a>
                @endif
            </form>

            <div class="table-responsive">
                <table class="table table-row-dashed align-middle gs-0 gy-3">
                    <thead>
                        <tr class="fw-bold text-muted">
                            <th>Código</th>
                            <th>Libro</th>
                            <th class="text-end">Páginas</th>
                            <th>Etiquetas</th>
                            <th class="text-end">Acciones</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse ($ebooks as $ebook)
                            @php $title = $ebook->ebook_display ?: $ebook->ebook_title; @endphp
                            <tr>
                                <td>{{ $ebook->ebook_code ?? '—' }}</td>
                                <td>
                                    <div class="d-flex align-items-center">
                                        <div class="symbol symbol-50px me-3">
                                            @if ($ebook->cover_url)
                                                <img src="{{ $ebook->cover_url }}" alt="Portada de {{ $title }}"
                                                    loading="lazy" />
                                            @else
                                                <span class="symbol-label bg-light-primary text-primary fw-bold">
                                                    {{ \Illuminate\Support\Str::upper(\Illuminate\Support\Str::substr($title ?? '?', 0, 2)) }}
                                                </span>
                                            @endif
                                        </div>
                                        <div class="d-flex flex-column">
                                            <a href="{{ route('admin.catalog.show', $ebook) }}"
                                                class="text-gray-800 text-hover-primary fw-bold">{{ $title }}</a>
                                            @if ($ebook->ebook_author)
                                                <span class="text-muted fs-7">{{ $ebook->ebook_author }}</span>
                                            @endif
                                        </div>
                                    </div>
                                </td>
                                <td class="text-end">{{ $ebook->ebook_pages ?? '—' }}</td>
                                <td>
                                    @foreach (\App\Models\ClientEbook::splitTags($ebook->client_tags) as $label)
                                        <span class="badge badge-light-primary me-1">{{ $label }}</span>
                                    @endforeach
                                </td>
                                <td class="text-end">
                                    <div class="d-inline-flex gap-2">
                                        <a href="{{ route('admin.catalog.show', $ebook) }}"
                                            class="btn btn-sm btn-light-primary">Detalle</a>
                                        <a href="{{ route('admin.catalog.edit', $ebook) }}"
                                            class="btn btn-sm btn-light-warning">Etiquetas</a>
                                    </div>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="5" class="text-center text-muted py-10">No se encontraron libros.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            <div class="mt-6">{{ $ebooks->links('pagination::bootstrap-5') }}</div>
        </div>
    </div>
@endsection
