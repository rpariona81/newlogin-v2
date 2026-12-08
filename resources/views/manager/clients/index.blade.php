@extends('manager.layouts.main')

@section('title', 'Instituciones')

@section('content')
    <div class="card">
        <div class="card-header pt-5 border-0">
            <h3 class="card-title fw-bolder">Instituciones</h3>
            <div class="card-toolbar">
                <a href="{{ route('manager.clients.create') }}" class="btn btn-sm btn-primary">Nueva institución</a>
            </div>
        </div>

        <div class="card-body pt-0">
            <form method="GET" action="{{ route('manager.clients.index') }}" class="d-flex flex-wrap gap-3 mb-6">
                <input type="search" name="q" value="{{ request('q') }}" class="form-control form-control-sm w-300px"
                    placeholder="Buscar por nombre, host o correo" />
                <select name="estado" class="form-select form-select-sm w-200px" aria-label="Estado">
                    <option value="all" @selected($estado === 'all')>Todas</option>
                    <option value="active" @selected($estado === 'active')>Activas</option>
                    <option value="suspended" @selected($estado === 'suspended')>Suspendidas</option>
                </select>
                <button type="submit" class="btn btn-sm btn-light-primary">Filtrar</button>
            </form>

            <div class="table-responsive">
                <table class="table table-row-dashed align-middle gs-0 gy-3">
                    <thead>
                        <tr class="fw-bold text-muted">
                            <th>Institución</th>
                            <th>Licencia</th>
                            <th class="text-end">Usuarios</th>
                            <th class="text-end">Libros</th>
                            <th class="text-end">Cupos</th>
                            <th>Estado</th>
                            <th class="text-end">Acciones</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse ($clients as $client)
                            @php $license = $client->license_status; @endphp
                            <tr>
                                <td>
                                    <div class="d-flex flex-column">
                                        <a href="{{ route('manager.clients.show', $client) }}"
                                            class="text-gray-800 text-hover-primary fw-bold">{{ $client->client_display }}</a>
                                        <span class="text-muted fs-7">{{ $client->client_subdomain }}</span>
                                    </div>
                                </td>
                                <td><span class="badge badge-light-{{ $license['color'] }}">{{ $license['label'] }}</span></td>
                                <td class="text-end">
                                    {{ $client->users_count }}@if ($client->client_max_users)<span class="text-muted"> / {{ $client->client_max_users }}</span>@endif
                                </td>
                                <td class="text-end">{{ $client->books_count }}</td>
                                <td class="text-end">{{ $client->slots_used }}<span class="text-muted"> / {{ $client->slots_total }}</span></td>
                                <td>
                                    <span class="badge badge-light-{{ $client->status ? 'success' : 'danger' }}">
                                        {{ $client->status ? 'Activa' : 'Suspendida' }}
                                    </span>
                                </td>
                                <td class="text-end">
                                    <div class="d-inline-flex flex-wrap justify-content-end gap-2">
                                        <a href="{{ route('manager.clients.show', $client) }}"
                                            class="btn btn-sm btn-light-primary">Gestionar</a>
                                        <a href="{{ route('manager.clients.edit', $client) }}"
                                            class="btn btn-sm btn-light-warning">Editar</a>
                                        @if ($client->status)
                                            <form method="POST" action="{{ route('manager.clients.disable', $client) }}"
                                                data-confirm="¿Suspender «{{ $client->client_display }}»? Dejará de aceptar nuevos registros.">
                                                @csrf
                                                <button type="submit" class="btn btn-sm btn-light-danger">Suspender</button>
                                            </form>
                                        @else
                                            <form method="POST" action="{{ route('manager.clients.enable', $client) }}">
                                                @csrf
                                                <button type="submit" class="btn btn-sm btn-light-success">Activar</button>
                                            </form>
                                        @endif
                                    </div>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="7" class="text-center text-muted py-10">No se encontraron instituciones.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            <div class="mt-6">{{ $clients->links('pagination::bootstrap-5') }}</div>
        </div>
    </div>
@endsection
