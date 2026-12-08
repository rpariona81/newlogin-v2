@extends('manager.layouts.main')

@section('title', 'Categorías de libros')

@section('content')
    <div class="card">
        <div class="card-header pt-5 border-0">
            <h3 class="card-title fw-bolder">Categorías</h3>
            <div class="card-toolbar gap-2">
                <a href="{{ route('manager.ebooks.index') }}" class="btn btn-sm btn-light">Volver a los libros</a>
                <a href="{{ route('manager.categories.create') }}" class="btn btn-sm btn-primary">Nueva categoría</a>
            </div>
        </div>

        <div class="card-body pt-0">
            <form method="GET" action="{{ route('manager.categories.index') }}" class="d-flex gap-3 mb-6">
                <input type="search" name="q" value="{{ request('q') }}" class="form-control form-control-sm w-300px"
                    placeholder="Buscar por nombre o código" />
                <button type="submit" class="btn btn-sm btn-light-primary">Buscar</button>
            </form>

            <div class="table-responsive">
                <table class="table table-row-dashed align-middle gs-0 gy-3">
                    <thead>
                        <tr class="fw-bold text-muted">
                            <th>Código</th>
                            <th>Nombre</th>
                            <th class="text-end">Libros</th>
                            <th class="text-end">Acciones</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse ($categories as $category)
                            <tr>
                                <td>{{ $category->catalog_code ?? '—' }}</td>
                                <td>
                                    <div class="d-flex flex-column">
                                        <span class="fw-bold text-gray-800">{{ $category->catalog_name }}</span>
                                        @if ($category->catalog_description)
                                            <span class="text-muted fs-7">{{ $category->catalog_description }}</span>
                                        @endif
                                    </div>
                                </td>
                                <td class="text-end">{{ $category->ebooks_count }}</td>
                                <td class="text-end">
                                    <div class="d-inline-flex gap-2">
                                        <a href="{{ route('manager.categories.edit', $category) }}" class="btn btn-sm btn-light-primary">Editar</a>
                                        @if ($category->ebooks_count === 0)
                                            <form method="POST" action="{{ route('manager.categories.destroy', $category) }}"
                                                data-confirm="¿Eliminar la categoría «{{ $category->catalog_name }}»?">
                                                @csrf
                                                @method('DELETE')
                                                <button type="submit" class="btn btn-sm btn-light-danger">Eliminar</button>
                                            </form>
                                        @endif
                                    </div>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="4" class="text-center text-muted py-10">Aún no hay categorías.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            <div class="mt-6">{{ $categories->links('pagination::bootstrap-5') }}</div>
        </div>
    </div>
@endsection
