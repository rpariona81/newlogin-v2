@extends('admin.layouts.main')

@section('title', 'Panel de administración')

@section('content')
    <div class="row g-6 mb-10">
        <div class="col-md-6 col-xl-3">
            <a href="{{ route('admin.users.index') }}" class="card bg-light-success hover-elevate-up h-100">
                <div class="card-body">
                    <div class="fs-2hx fw-bolder text-success">{{ $activeUsers }}</div>
                    <div class="fw-semibold text-gray-700 fs-5">Usuarios activos</div>
                </div>
            </a>
        </div>
        <div class="col-md-6 col-xl-3">
            <a href="{{ route('admin.requests.index') }}" class="card bg-light-warning hover-elevate-up h-100">
                <div class="card-body">
                    <div class="fs-2hx fw-bolder text-warning">{{ $pendingRequests }}</div>
                    <div class="fw-semibold text-gray-700 fs-5">Solicitudes pendientes</div>
                </div>
            </a>
        </div>
        <div class="col-md-6 col-xl-3">
            <div class="card bg-light-primary h-100">
                <div class="card-body">
                    <div class="fs-2hx fw-bolder text-primary">{{ $ebooks }}</div>
                    <div class="fw-semibold text-gray-700 fs-5">Libros disponibles</div>
                </div>
            </div>
        </div>
        <div class="col-md-6 col-xl-3">
            <a href="{{ route('admin.programs.index') }}" class="card bg-light-danger hover-elevate-up h-100">
                <div class="card-body">
                    <div class="fs-2hx fw-bolder text-danger">{{ $programs }}</div>
                    <div class="fw-semibold text-gray-700 fs-5">Programas ofertados</div>
                </div>
            </a>
        </div>
    </div>


    <div class="card">
        <div class="card-header">
            <h3 class="card-title fw-bolder">Últimos libros consultados</h3>
        </div>
        <div class="card-body">
            @if ($lastViews->isEmpty())
                <div class="text-muted">Aún no hay consultas registradas.</div>
            @else
                <div class="table-responsive">
                    <table class="table table-row-dashed align-middle gs-0 gy-3">
                        <thead>
                            <tr class="fw-bold text-muted">
                                <th>Libro</th>
                                <th>Usuario</th>
                                <th>Fecha</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach ($lastViews as $view)
                                <tr>
                                    <td>{{ $view->ebook?->ebook_title ?? '—' }}</td>
                                    <td>{{ $view->user?->full_name ?? '—' }}</td>
                                    <td>{{ $view->created_at->format('d/m/Y H:i') }}</td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            @endif
        </div>
    </div>
@endsection
