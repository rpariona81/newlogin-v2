@extends('admin.layouts.main')

@section('title', 'Solicitudes')

@section('content')
    <div class="card">
        <div class="card-header pt-5 border-0">
            <h3 class="card-title fw-bolder">Solicitudes de nuevos usuarios</h3>
        </div>

        <div class="card-body pt-0">
            <!--begin::Pestañas-->
            <ul class="nav nav-tabs nav-line-tabs mb-6 fs-6">
                <li class="nav-item">
                    <a class="nav-link {{ $estado === 'pending' ? 'active' : '' }}"
                        href="{{ route('admin.requests.index', ['q' => request('q')]) }}">
                        Pendientes <span class="badge badge-light-warning ms-2">{{ $pendingCount }}</span>
                    </a>
                </li>
                <li class="nav-item">
                    <a class="nav-link {{ $estado === 'rejected' ? 'active' : '' }}"
                        href="{{ route('admin.requests.index', ['estado' => 'rejected', 'q' => request('q')]) }}">
                        No aceptadas <span class="badge badge-light ms-2">{{ $rejectedCount }}</span>
                    </a>
                </li>
            </ul>
            <!--end::Pestañas-->

            <form method="GET" action="{{ route('admin.requests.index') }}" class="d-flex gap-3 mb-6">
                @if ($estado === 'rejected')
                    <input type="hidden" name="estado" value="rejected">
                @endif
                <input type="search" name="q" value="{{ request('q') }}" class="form-control form-control-sm w-300px"
                    placeholder="Buscar por nombre o correo" />
                <button type="submit" class="btn btn-sm btn-light-primary">Buscar</button>
            </form>

            <div class="table-responsive">
                <table class="table table-row-dashed align-middle gs-0 gy-3">
                    <thead>
                        <tr class="fw-bold text-muted">
                            <th>Solicitante</th>
                            <th>Fecha de solicitud</th>
                            <th>Condición</th>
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
                                <td>{{ $user->created_at->format('d/m/Y H:i') }}</td>
                                <td>
                                    <span class="badge badge-light-{{ $user->status_color }}">{{ $user->status_label }}</span>
                                </td>
                                <td class="text-end">
                                    <div class="d-inline-flex gap-2">
                                        <form method="POST" action="{{ route('admin.requests.approve', $user) }}"
                                            data-confirm="¿Aprobar la solicitud de {{ $user->full_name }}?">
                                            @csrf
                                            <button type="submit" class="btn btn-sm btn-light-success">Aprobar</button>
                                        </form>
                                        @if ($estado === 'pending')
                                            <form method="POST" action="{{ route('admin.requests.reject', $user) }}"
                                                data-confirm="¿Rechazar la solicitud de {{ $user->full_name }}?">
                                                @csrf
                                                <button type="submit" class="btn btn-sm btn-light-danger">Rechazar</button>
                                            </form>
                                        @endif
                                    </div>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="4" class="text-center text-muted py-10">
                                    No hay solicitudes {{ $estado === 'pending' ? 'pendientes' : 'no aceptadas' }}.
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            <div class="mt-6">{{ $users->links('pagination::bootstrap-5') }}</div>
        </div>
    </div>
@endsection
