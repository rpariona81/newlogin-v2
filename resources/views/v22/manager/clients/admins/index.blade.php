@extends('manager.layouts.main')

@section('title', 'Administradores · ' . $client->client_display)

@section('content')
    <div class="card">
        <div class="card-header pt-5 border-0">
            <h3 class="card-title fw-bolder">Administradores de {{ $client->client_display }}</h3>
            <div class="card-toolbar gap-2">
                <a href="{{ route('manager.clients.show', $client) }}" class="btn btn-sm btn-light">Volver a la institución</a>
                <a href="{{ route('manager.clients.admins.create', $client) }}" class="btn btn-sm btn-primary">Nuevo administrador</a>
            </div>
        </div>

        <div class="card-body pt-0">
            <form method="GET" action="{{ route('manager.clients.admins.index', $client) }}" class="d-flex gap-3 mb-6">
                <input type="search" name="q" value="{{ request('q') }}" class="form-control form-control-sm w-300px"
                    placeholder="Buscar por nombre o correo" />
                <button type="submit" class="btn btn-sm btn-light-primary">Buscar</button>
            </form>

            <div class="table-responsive">
                <table class="table table-row-dashed align-middle gs-0 gy-3">
                    <thead>
                        <tr class="fw-bold text-muted">
                            <th>Administrador</th>
                            <th>Condición</th>
                            <th>Último acceso</th>
                            <th class="text-end">Acciones</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse ($admins as $admin)
                            <tr>
                                <td>
                                    <div class="d-flex flex-column">
                                        <strong class="text-gray-800">{{ $admin->full_name }}</strong>
                                        <span class="text-muted">{{ $admin->email }}</span>
                                    </div>
                                </td>
                                <td>
                                    <span class="badge badge-light-{{ $admin->enabled ? 'success' : 'danger' }}">
                                        {{ $admin->enabled ? 'Activo' : 'Suspendido' }}
                                    </span>
                                </td>
                                <td>{{ $admin->last_login_at?->format('d/m/Y H:i') ?? 'Nunca' }}</td>
                                <td class="text-end">
                                    <div class="d-inline-flex flex-wrap justify-content-end gap-2">
                                        <a href="{{ route('manager.clients.admins.edit', [$client, $admin]) }}"
                                            class="btn btn-sm btn-light-primary">Editar</a>
                                        <form method="POST" action="{{ route('manager.clients.admins.password-reset', [$client, $admin]) }}"
                                            data-confirm="¿Enviar un enlace de restablecimiento a {{ $admin->email }}?">
                                            @csrf
                                            <button type="submit" class="btn btn-sm btn-light-warning">Enviar enlace</button>
                                        </form>
                                        @if ($admin->enabled)
                                            <form method="POST" action="{{ route('manager.clients.admins.disable', [$client, $admin]) }}"
                                                data-confirm="¿Suspender el acceso de {{ $admin->full_name }}?">
                                                @csrf
                                                <button type="submit" class="btn btn-sm btn-light-danger">Suspender</button>
                                            </form>
                                        @else
                                            <form method="POST" action="{{ route('manager.clients.admins.enable', [$client, $admin]) }}">
                                                @csrf
                                                <button type="submit" class="btn btn-sm btn-light-success">Activar</button>
                                            </form>
                                        @endif
                                    </div>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="4" class="text-center text-muted py-10">
                                    Esta institución todavía no tiene administradores.
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            <div class="mt-6">{{ $admins->links('pagination::bootstrap-5') }}</div>
        </div>
    </div>
@endsection
