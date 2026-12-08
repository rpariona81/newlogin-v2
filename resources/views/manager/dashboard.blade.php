@extends('manager.layouts.main')

@section('title', 'Resumen de la plataforma')

@section('content')
    <div class="row g-6 mb-10">
        <div class="col-md-6 col-xl-4">
            <div class="card bg-light-primary h-100">
                <div class="card-body">
                    <div class="fs-2hx fw-bolder text-primary">{{ $activeClients }}<span class="fs-4 text-muted"> / {{ $clients }}</span></div>
                    <div class="fw-semibold text-gray-700 fs-5">Instituciones activas</div>
                </div>
            </div>
        </div>
        <div class="col-md-6 col-xl-4">
            <div class="card bg-light-success h-100">
                <div class="card-body">
                    <div class="fs-2hx fw-bolder text-success">{{ $admins }}</div>
                    <div class="fw-semibold text-gray-700 fs-5">Administradores de instituciones</div>
                </div>
            </div>
        </div>
        <div class="col-md-6 col-xl-4">
            <div class="card bg-light-info h-100">
                <div class="card-body">
                    <div class="fs-2hx fw-bolder text-info">{{ $users }}</div>
                    <div class="fw-semibold text-gray-700 fs-5">Usuarios activos</div>
                </div>
            </div>
        </div>
        <div class="col-md-6 col-xl-4">
            <div class="card bg-light-warning h-100">
                <div class="card-body">
                    <div class="fs-2hx fw-bolder text-warning">{{ $pending }}</div>
                    <div class="fw-semibold text-gray-700 fs-5">Solicitudes pendientes (todas las instituciones)</div>
                </div>
            </div>
        </div>
        <div class="col-md-6 col-xl-4">
            <div class="card bg-light-danger h-100">
                <div class="card-body">
                    <div class="fs-2hx fw-bolder text-danger">{{ $ebooks }}</div>
                    <div class="fw-semibold text-gray-700 fs-5">Libros en el catálogo global</div>
                </div>
            </div>
        </div>
        <div class="col-md-6 col-xl-4">
            <div class="card bg-light-dark h-100">
                <div class="card-body">
                    <div class="fs-2hx fw-bolder text-dark">{{ $slotsUsed }}<span class="fs-4 text-muted"> / {{ $slotsTotal }}</span></div>
                    <div class="fw-semibold text-gray-700 fs-5">Cupos de repositorio usados</div>
                </div>
            </div>
        </div>
    </div>

    <div class="card">
        <div class="card-header pt-5 border-0">
            <h3 class="card-title fw-bolder">Licencias vencidas o por vencer (30 días)</h3>
        </div>
        <div class="card-body pt-0">
            @if ($licenses->isEmpty())
                <div class="text-muted">Ninguna licencia vence en los próximos 30 días.</div>
            @else
                <div class="table-responsive">
                    <table class="table table-row-dashed align-middle gs-0 gy-3">
                        <thead>
                            <tr class="fw-bold text-muted">
                                <th>Institución</th>
                                <th>Vence</th>
                                <th>Estado</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach ($licenses as $client)
                                @php $license = $client->license_status; @endphp
                                <tr>
                                    <td class="fw-semibold text-gray-800">{{ $client->client_display }}</td>
                                    <td>{{ $client->client_date_license->format('d/m/Y') }}</td>
                                    <td><span class="badge badge-light-{{ $license['color'] }}">{{ $license['label'] }}</span></td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            @endif
        </div>
    </div>
@endsection
