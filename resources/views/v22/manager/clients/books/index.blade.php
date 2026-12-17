@extends('manager.layouts.main')

@section('title', 'Libros · ' . $client->client_display)

@section('content')
    <div class="card">
        <div class="card-header pt-5 border-0">
            <h3 class="card-title fw-bolder">
                Libros de {{ $client->client_display }}
                <span class="badge badge-light-primary ms-3">{{ $authorizedCount }} autorizados</span>
            </h3>
            <div class="card-toolbar">
                <a href="{{ route('manager.clients.show', $client) }}" class="btn btn-sm btn-light">Volver a la institución</a>
            </div>
        </div>

        <div class="card-body pt-0">
            <form method="GET" action="{{ route('manager.clients.books.index', $client) }}" class="d-flex flex-wrap gap-3 mb-6">
                <input type="search" name="q" value="{{ request('q') }}" class="form-control form-control-sm w-300px"
                    placeholder="Buscar por título, autor, editorial o etiqueta" />
                <select name="estado" class="form-select form-select-sm w-200px" aria-label="Estado">
                    <option value="all" @selected($estado === 'all')>Todos</option>
                    <option value="authorized" @selected($estado === 'authorized')>Autorizados</option>
                    <option value="not_authorized" @selected($estado === 'not_authorized')>No autorizados</option>
                </select>
                <button type="submit" class="btn btn-sm btn-light-primary">Filtrar</button>
            </form>

            @error('ebooks')
                <div class="alert alert-danger" role="alert">{{ $message }}</div>
            @enderror

            <form method="POST" action="{{ route('manager.clients.books.update', $client) }}" id="bulk-form">
                @csrf
                @method('PUT')

                <div class="d-flex flex-wrap gap-3 mb-4">
                    <button type="submit" name="action" value="authorize" class="btn btn-sm btn-success">Autorizar seleccionados</button>
                    <button type="submit" name="action" value="revoke" class="btn btn-sm btn-light-danger"
                        data-confirm="¿Retirar el acceso a los libros seleccionados? La institución dejará de verlos.">Retirar seleccionados</button>
                </div>

                <div class="table-responsive">
                    <table class="table table-row-dashed align-middle gs-0 gy-3">
                        <thead>
                            <tr class="fw-bold text-muted">
                                <th class="w-30px">
                                    <input type="checkbox" class="form-check-input" id="select-all" aria-label="Seleccionar todos los de la página" />
                                </th>
                                <th>Código</th>
                                <th>Libro</th>
                                <th class="text-end">Páginas</th>
                                <th>Acceso</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse ($books as $book)
                                <tr>
                                    <td>
                                        <input type="checkbox" class="form-check-input book-check" name="ebooks[]" value="{{ $book->id }}"
                                            aria-label="Seleccionar {{ $book->ebook_title }}" />
                                    </td>
                                    <td>{{ $book->ebook_code ?? '—' }}</td>
                                    <td>
                                        <div class="d-flex flex-column">
                                            <span class="fw-semibold text-gray-800">{{ $book->ebook_display ?: $book->ebook_title }}</span>
                                            @if ($book->ebook_author)
                                                <span class="text-muted fs-7">{{ $book->ebook_author }}</span>
                                            @endif
                                        </div>
                                    </td>
                                    <td class="text-end">{{ $book->ebook_pages ?? '—' }}</td>
                                    <td>
                                        @if ($book->client_authorized)
                                            <span class="badge badge-light-success">Autorizado</span>
                                        @else
                                            <span class="badge badge-light">No autorizado</span>
                                        @endif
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
            </form>

            <div class="mt-6">{{ $books->links('pagination::bootstrap-5') }}</div>
        </div>
    </div>

    <script>
        (function() {
            const form = document.getElementById('bulk-form');
            const all = document.getElementById('select-all');
            const checks = () => Array.from(form.querySelectorAll('.book-check'));

            all.addEventListener('change', () => checks().forEach(c => c.checked = all.checked));

            form.addEventListener('submit', function(e) {
                if (!checks().some(c => c.checked)) {
                    e.preventDefault();
                    alert('Selecciona al menos un libro.');
                    return;
                }
                // Confirmación solo para el botón que la pida (retirar)
                const message = e.submitter && e.submitter.dataset.confirm;
                if (message && !window.confirm(message)) {
                    e.preventDefault();
                }
            });
        })();
    </script>
@endsection
