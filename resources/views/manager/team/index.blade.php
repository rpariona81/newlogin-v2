@extends('manager.layouts.main')

@section('title', 'Equipo de la plataforma')

@section('content')
    <div class="card">
        <div class="card-header pt-5 border-0">
            <h3 class="card-title fw-bolder">Gestores</h3>
            <div class="card-toolbar">
                <a href="{{ route('manager.team.create') }}" class="btn btn-sm btn-primary">Nuevo gestor</a>
            </div>
        </div>

        <div class="card-body pt-0">
            <form method="GET" action="{{ route('manager.team.index') }}" class="d-flex gap-3 mb-6">
                <input type="search" name="q" value="{{ request('q') }}" class="form-control form-control-sm w-300px"
                    placeholder="Buscar por nombre o correo" />
                <button type="submit" class="btn btn-sm btn-light-primary">Buscar</button>
                @if (request()->filled('q'))
                    <a href="{{ route('manager.team.index') }}" class="btn btn-sm btn-light">Limpiar</a>
                @endif
            </form>

            <div class="table-responsive">
                <table class="table table-row-dashed align-middle gs-0 gy-3">
                    <thead>
                        <tr class="fw-bold text-muted">
                            <th>Gestor</th>
                            <th>Condición</th>
                            <th>Último acceso</th>
                            <th class="text-end">Acciones</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse ($managers as $manager)
                            @php $isSelf = $manager->is(auth('manager')->user()); @endphp
                            <tr>
                                <td>
                                    <div class="d-flex flex-column">
                                        <strong class="text-gray-800">
                                            {{ $manager->full_name }}
                                            @if ($isSelf)
                                                <span class="badge badge-light-primary ms-1">Tú</span>
                                            @endif
                                        </strong>
                                        <span class="text-muted">{{ $manager->email }}</span>
                                    </div>
                                </td>
                                <td>
                                    <span class="badge badge-light-{{ $manager->enabled ? 'success' : 'danger' }}">
                                        {{ $manager->enabled ? 'Activo' : 'Suspendido' }}
                                    </span>
                                </td>
                                <td>{{ $manager->last_login_at?->format('d/m/Y H:i') ?? 'Nunca' }}</td>
                                <td class="text-end">
                                    <div class="d-inline-flex flex-wrap justify-content-end gap-2">
                                        <a href="{{ route('manager.team.edit', $manager) }}"
                                            class="btn btn-sm btn-light-primary">Editar</a>

                                        <form method="POST" action="{{ route('manager.team.password-reset', $manager) }}"
                                            data-confirm="¿Enviar un enlace de restablecimiento a {{ $manager->email }}?">
                                            @csrf
                                            <button type="submit" class="btn btn-sm btn-light-warning">Enviar enlace</button>
                                        </form>

                                        @if (! $isSelf)
                                            @if ($manager->enabled)
                                                <form method="POST" action="{{ route('manager.team.disable', $manager) }}"
                                                    data-confirm="¿Suspender el acceso de {{ $manager->full_name }}?">
                                                    @csrf
                                                    <button type="submit" class="btn btn-sm btn-light-danger">Suspender</button>
                                                </form>
                                            @else
                                                <form method="POST" action="{{ route('manager.team.enable', $manager) }}">
                                                    @csrf
                                                    <button type="submit" class="btn btn-sm btn-light-success">Activar</button>
                                                </form>
                                            @endif
                                        @endif
                                    </div>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="4" class="text-center text-muted py-10">No se encontraron gestores.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            <div class="mt-6">{{ $managers->links('pagination::bootstrap-5') }}</div>
        </div>
    </div>
@endsection
