@extends('manager.layouts.main')

@section('title', 'Catálogo global de libros')

@section('content')
    <div class="card">
        <div class="card-header pt-5 border-0">
            <h3 class="card-title fw-bolder">Libros</h3>
            <div class="card-toolbar gap-2">
                <a href="{{ route('manager.categories.index') }}" class="btn btn-sm btn-light">Categorías</a>
                <a href="{{ route('manager.ebooks.create') }}" class="btn btn-sm btn-primary">Nuevo libro</a>
            </div>
        </div>

        <div class="card-body pt-0">
            <form method="GET" action="{{ route('manager.ebooks.index') }}" class="d-flex flex-wrap gap-3 mb-6">
                <input type="search" name="q" value="{{ request('q') }}" class="form-control form-control-sm w-300px"
                    placeholder="Buscar por título, autor, editorial o etiqueta" />
                <select name="categoria" class="form-select form-select-sm w-200px" aria-label="Categoría">
                    <option value="">Todas las categorías</option>
                    @foreach ($categories as $cat)
                        <option value="{{ $cat->id }}" @selected($category === $cat->id)>{{ $cat->catalog_name }}</option>
                    @endforeach
                </select>
                <select name="estado" class="form-select form-select-sm w-200px" aria-label="Estado">
                    <option value="all" @selected($estado === 'all')>Todos</option>
                    <option value="available" @selected($estado === 'available')>Disponibles</option>
                    <option value="unavailable" @selected($estado === 'unavailable')>Retirados</option>
                </select>
                <button type="submit" class="btn btn-sm btn-light-primary">Filtrar</button>
            </form>

            <div class="table-responsive">
                <table class="table table-row-dashed align-middle gs-0 gy-3">
                    <thead>
                        <tr class="fw-bold text-muted">
                            <th>Código</th>
                            <th>Libro</th>
                            <th>Categoría</th>
                            <th class="text-end">Instituciones</th>
                            <th>Estado</th>
                            <th class="text-end">Acciones</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse ($ebooks as $ebook)
                            <tr>
                                <td>{{ $ebook->ebook_code ?? '—' }}</td>
                                <td>
                                    <div class="d-flex flex-column">
                                        <span class="fw-bold text-gray-800">{{ $ebook->ebook_display ?: $ebook->ebook_title }}</span>
                                        @if ($ebook->ebook_author)
                                            <span class="text-muted fs-7">{{ $ebook->ebook_author }}</span>
                                        @endif
                                    </div>
                                </td>
                                <td>{{ $ebook->catalog?->catalog_name ?? '—' }}</td>
                                <td class="text-end">{{ $ebook->clients_count }}</td>
                                <td>
                                    <span class="badge badge-light-{{ $ebook->ebook_available ? 'success' : 'secondary' }}">
                                        {{ $ebook->ebook_available ? 'Disponible' : 'Retirado' }}
                                    </span>
                                </td>
                                <td class="text-end">
                                    <div class="d-inline-flex gap-2">
                                        <a href="{{ route('manager.ebooks.edit', $ebook) }}" class="btn btn-sm btn-light-primary">Editar</a>
                                        @if ($ebook->ebook_available)
                                            <form method="POST" action="{{ route('manager.ebooks.toggle', $ebook) }}"
                                                data-confirm="¿Retirar «{{ $ebook->ebook_title }}» del catálogo? Dejará de verse en todas las instituciones ({{ $ebook->clients_count }} lo tienen autorizado).">
                                                @csrf
                                                <button type="submit" class="btn btn-sm btn-light-danger">Retirar</button>
                                            </form>
                                        @else
                                            <form method="POST" action="{{ route('manager.ebooks.toggle', $ebook) }}">
                                                @csrf
                                                <button type="submit" class="btn btn-sm btn-light-success">Reactivar</button>
                                            </form>
                                        @endif
                                    </div>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="6" class="text-center text-muted py-10">No se encontraron libros.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            <div class="mt-6">{{ $ebooks->links('pagination::bootstrap-5') }}</div>
        </div>
    </div>
@endsection
