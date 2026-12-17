@extends('admin.layouts.main')

@section('title', 'Usuarios')

@section('content')
    <div class="card">
        <div class="card-header pt-5 border-0">
            <h3 class="card-title fw-bolder">Usuarios registrados</h3>
        </div>

        <div class="card-body pt-0">
            <form method="GET" action="{{ route('admin.users.index') }}" class="d-flex flex-wrap gap-3 mb-6">
                <input type="search" name="q" value="{{ request('q') }}" class="form-control form-control-sm w-300px"
                    placeholder="Buscar por nombre o correo" />
                <select name="estado" class="form-select form-select-sm w-200px">
                    <option value="all" @selected($estado === 'all')>Todos</option>
                    <option value="active" @selected($estado === 'active')>Activos</option>
                    <option value="suspended" @selected($estado === 'suspended')>Suspendidos</option>
                </select>
                <button type="submit" class="btn btn-sm btn-light-primary">Filtrar</button>
            </form>

            <div class="table-responsive">
                <table class="table table-row-dashed align-middle gs-0 gy-3">
                    <thead>
                        <tr class="fw-bold text-muted">
                            <th>Usuario</th>
                            <th>Condición</th>
                            <th>Último acceso</th>
                            <th>Actualizado</th>
                            <th class="text-end">Acciones</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse ($users as $user)
                            <tr>
                                <td>
                                    <div class="d-flex flex-column">
                                        <strong class="text-gray-800">{{ $user->full_name }}</strong>
                                        <span class="text-muted">{{ $user->email }}</span>
                                    </div>
                                </td>
                                <td>
                                    <span class="badge badge-light-{{ $user->status_color }}">{{ $user->status_label }}</span>
                                </td>
                                <td>{{ $user->last_login_at?->format('d/m/Y H:i') ?? 'Nunca' }}</td>
                                <td>{{ $user->updated_at->format('d/m/Y') }}</td>
                                <td class="text-end">
                                    <div class="d-inline-flex gap-2">
                                        <a href="{{ route('admin.users.edit', $user) }}"
                                            class="btn btn-sm btn-light-primary">Editar</a>

                                        @if ($user->enabled)
                                            <form method="POST" action="{{ route('admin.users.disable', $user) }}"
                                                data-confirm="¿Suspender el acceso de {{ $user->full_name }}?">
                                                @csrf
                                                <button type="submit" class="btn btn-sm btn-light-danger">Suspender</button>
                                            </form>
                                        @else
                                            <form method="POST" action="{{ route('admin.users.enable', $user) }}">
                                                @csrf
                                                <button type="submit" class="btn btn-sm btn-light-success">Activar</button>
                                            </form>
                                        @endif
                                    </div>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="5" class="text-center text-muted py-10">No se encontraron usuarios.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            <div class="mt-6">{{ $users->links('pagination::bootstrap-5') }}</div>
        </div>
    </div>
@endsection
