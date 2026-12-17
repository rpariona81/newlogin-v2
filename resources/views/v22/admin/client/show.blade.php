@extends('admin.layouts.main')

@section('title', 'Información de la institución')

@section('content')
    @php
        $license = $client->license_status;
        $max = $client->client_max_users;
        $percent = $max ? min(100, (int) round($activeUsers / $max * 100)) : null;
        $barColor = $percent === null ? 'primary' : ($percent >= 100 ? 'danger' : ($percent >= 80 ? 'warning' : 'primary'));
    @endphp

    <div class="card mb-6">
        <div class="card-header pt-5 border-0">
            <h3 class="card-title fw-bolder">Información de la institución</h3>
        </div>

        <div class="card-body pt-0">
            @if ($client->logo_url)
                <div class="mb-8">
                    <img src="{{ $client->logo_url }}" alt="Logo de {{ $client->client_display }}" class="mw-200px mh-100px" />
                </div>
            @endif

            @foreach ([
                'Nombre o razón social' => $client->client_display,
                'RUC / Identificador' => $client->client_ruc_uid,
                'Correo electrónico' => $client->client_email,
                'Teléfono' => $client->client_phone,
                'País' => $client->client_country,
                'Comunicación' => $client->client_communication,
            ] as $label => $value)
                <div class="row mb-6">
                    <label class="col-lg-4 fw-bold text-muted">{{ $label }}</label>
                    <div class="col-lg-8">
                        <span class="fw-bold fs-6 text-gray-800">{{ $value ?: '—' }}</span>
                    </div>
                </div>
            @endforeach

            <div class="row mb-8">
                <label class="col-lg-4 fw-bold text-muted">Sitio web</label>
                <div class="col-lg-8">
                    @if ($client->web_url)
                        <a href="{{ $client->web_url }}" target="_blank" rel="noopener noreferrer"
                            class="fw-bold fs-6 text-gray-800 text-hover-primary">{{ $client->client_weburl }}</a>
                    @else
                        <span class="fw-bold fs-6 text-gray-800">{{ $client->client_weburl ?: '—' }}</span>
                    @endif
                </div>
            </div>

            <!--begin::Licencia-->
            <div class="notice d-flex bg-light-warning rounded border-warning border border-dashed p-6">
                <div class="fw-bold flex-grow-1">
                    <h4 class="text-gray-900 fw-bolder mb-4">Licencia</h4>

                    <div class="d-flex flex-wrap align-items-center gap-3 mb-4">
                        <span class="fs-6 text-gray-700">
                            @if ($client->client_date_license)
                                Vigente hasta el {{ $client->client_date_license->format('d/m/Y') }}
                            @else
                                Sin fecha de vencimiento registrada
                            @endif
                        </span>
                        <span class="badge badge-light-{{ $license['color'] }}">{{ $license['label'] }}</span>
                    </div>

                    <div class="fs-6 text-gray-700 mb-2">
                        @if ($max)
                            Para {{ $max }} usuarios · {{ $activeUsers }} en uso
                        @else
                            Usuarios en uso: {{ $activeUsers }} (sin límite registrado)
                        @endif
                    </div>

                    @if ($percent !== null)
                        <div class="progress h-8px bg-light-{{ $barColor }}" role="progressbar"
                            aria-valuenow="{{ $percent }}" aria-valuemin="0" aria-valuemax="100"
                            aria-label="Usuarios en uso de la licencia">
                            <div class="progress-bar bg-{{ $barColor }}" style="width: {{ $percent }}%"></div>
                        </div>
                    @endif
                </div>
            </div>
            <!--end::Licencia-->
        </div>
    </div>

    <div class="text-muted fs-7">
        Estos datos los administra la plataforma. Para modificarlos, comunícate con el administrador general.
    </div>
@endsection
