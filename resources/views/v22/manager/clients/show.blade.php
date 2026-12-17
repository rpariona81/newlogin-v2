@extends('manager.layouts.main')

@section('title', $client->client_display)

@section('content')
    @php $license = $client->license_status; @endphp

    <div class="card mb-6">
        <div class="card-body">
            <div class="d-flex flex-wrap justify-content-between align-items-start gap-4">
                <div class="d-flex align-items-center gap-5">
                    @if ($client->logo_url)
                        <img src="{{ $client->logo_url }}" alt="Logo de {{ $client->client_display }}" class="mw-100px mh-75px" />
                    @endif
                    <div>
                        <h2 class="fw-bolder mb-1">{{ $client->client_display }}</h2>
                        <div class="text-muted">{{ $client->client_subdomain }} · {{ $client->client_email }}</div>
                        <div class="mt-2">
                            <span class="badge badge-light-{{ $client->status ? 'success' : 'danger' }}">{{ $client->status ? 'Activa' : 'Suspendida' }}</span>
                            <span class="badge badge-light-{{ $license['color'] }}">Licencia: {{ $license['label'] }}</span>
                        </div>
                    </div>
                </div>
                <div class="d-flex flex-wrap gap-2">
                    <a href="{{ route('manager.clients.edit', $client) }}" class="btn btn-light-warning">Editar datos</a>
                    <a href="{{ route('manager.clients.index') }}" class="btn btn-light">Volver al listado</a>
                </div>
            </div>
        </div>
    </div>

    <div class="row g-6 mb-6">
        <div class="col-md-6 col-xl-3">
            <a href="{{ route('manager.clients.admins.index', $client) }}" class="card bg-light-success hover-elevate-up h-100">
                <div class="card-body">
                    <div class="fs-2hx fw-bolder text-success">{{ $client->admins_count }}</div>
                    <div class="fw-semibold text-gray-700 fs-5">Administradores</div>
                </div>
            </a>
        </div>
        <div class="col-md-6 col-xl-3">
            <a href="{{ route('manager.clients.books.index', $client) }}" class="card bg-light-primary hover-elevate-up h-100">
                <div class="card-body">
                    <div class="fs-2hx fw-bolder text-primary">{{ $client->books_count }}</div>
                    <div class="fw-semibold text-gray-700 fs-5">Libros autorizados</div>
                </div>
            </a>
        </div>
        <div class="col-md-6 col-xl-3">
            <a href="{{ route('manager.clients.slots.index', $client) }}" class="card bg-light-warning hover-elevate-up h-100">
                <div class="card-body">
                    <div class="fs-2hx fw-bolder text-warning">{{ $client->slots_used }}<span class="fs-4 text-muted"> / {{ $client->slots_total }}</span></div>
                    <div class="fw-semibold text-gray-700 fs-5">Cupos de repositorio usados</div>
                </div>
            </a>
        </div>
        <div class="col-md-6 col-xl-3">
            <div class="card bg-light-info h-100">
                <div class="card-body">
                    <div class="fs-2hx fw-bolder text-info">{{ $client->users_count }}@if ($client->client_max_users)<span class="fs-4 text-muted"> / {{ $client->client_max_users }}</span>@endif</div>
                    <div class="fw-semibold text-gray-700 fs-5">Usuarios activos</div>
                </div>
            </div>
        </div>
    </div>

    <div class="card">
        <div class="card-header pt-5 border-0">
            <h3 class="card-title fw-bolder">Datos de la institución</h3>
        </div>
        <div class="card-body pt-0">
            <div class="row g-4">
                @foreach ([
                    'Nombre corto' => $client->client_name,
                    'RUC / Identificador' => $client->client_ruc_uid,
                    'Schema BD' => $client->client_schemadb,
                    'Teléfono' => $client->client_phone,
                    'País' => $client->client_country,
                    'Comunicación' => $client->client_communication,
                    'Sitio web' => $client->client_weburl,
                    'Licencia vence' => $client->client_date_license?->format('d/m/Y'),
                    'Tiempo de atención' => $client->client_attention_time,
                ] as $label => $value)
                    <div class="col-md-6 col-xl-3">
                        <div class="text-muted fs-7">{{ $label }}</div>
                        <div class="fw-semibold text-gray-800">{{ $value ?: '—' }}</div>
                    </div>
                @endforeach
            </div>
        </div>
    </div>
@endsection
