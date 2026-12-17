@extends('manager.layouts.main')

@section('title', 'Cupos · ' . $client->client_display)

@section('content')
    <div class="row g-6 mb-6">
        @foreach ([
            ['Total de cupos', $stats['total'], 'primary'],
            ['Con datos o archivo', $stats['used'], 'success'],
            ['Vacíos', $stats['empty'], 'warning'],
            ['Con PDF subido', $stats['files'], 'info'],
        ] as [$label, $value, $color])
            <div class="col-6 col-xl-3">
                <div class="card bg-light-{{ $color }} h-100">
                    <div class="card-body">
                        <div class="fs-2hx fw-bolder text-{{ $color }}">{{ $value }}</div>
                        <div class="fw-semibold text-gray-700 fs-5">{{ $label }}</div>
                    </div>
                </div>
            </div>
        @endforeach
    </div>

    <div class="row g-6 mb-6">
        <div class="col-lg-6">
            <div class="card h-100">
                <div class="card-body">
                    <h4 class="fw-bolder mb-4">Agregar cupos</h4>
                    <form method="POST" action="{{ route('manager.clients.slots.store', $client) }}" class="d-flex flex-wrap gap-3">
                        @csrf
                        <input type="number" name="quantity" min="1" max="100" value="{{ old('quantity', 10) }}"
                            class="form-control w-150px" aria-label="Cantidad a agregar" required />
                        <button type="submit" class="btn btn-primary">Agregar</button>
                    </form>
                    <div class="text-muted fs-7 mt-2">Hasta 100 por operación. Nacen vacíos: el administrador de la institución los completa.</div>
                </div>
            </div>
        </div>
        <div class="col-lg-6">
            <div class="card h-100">
                <div class="card-body">
                    <h4 class="fw-bolder mb-4">Quitar cupos vacíos</h4>
                    <form method="POST" action="{{ route('manager.clients.slots.destroy-empty', $client) }}" class="d-flex flex-wrap gap-3"
                        data-confirm="¿Quitar cupos vacíos? Los cupos con datos o archivo no se tocan.">
                        @csrf
                        @method('DELETE')
                        <input type="number" name="quantity" min="1" max="100" value="1"
                            class="form-control w-150px" aria-label="Cantidad a quitar" required />
                        <button type="submit" class="btn btn-light-danger">Quitar</button>
                    </form>
                    <div class="text-muted fs-7 mt-2">Quita los más recientes. Solo afecta cupos sin título ni archivo.</div>
                </div>
            </div>
        </div>
    </div>

    @error('quantity')
        <div class="alert alert-danger" role="alert">{{ $message }}</div>
    @enderror

    <div class="card">
        <div class="card-header pt-5 border-0">
            <h3 class="card-title fw-bolder">Cupos de {{ $client->client_display }}</h3>
            <div class="card-toolbar">
                <a href="{{ route('manager.clients.show', $client) }}" class="btn btn-sm btn-light">Volver a la institución</a>
            </div>
        </div>
        <div class="card-body pt-0">
            <form method="GET" action="{{ route('manager.clients.slots.index', $client) }}" class="d-flex gap-3 mb-6">
                <select name="estado" class="form-select form-select-sm w-200px" aria-label="Estado">
                    <option value="all" @selected($estado === 'all')>Todos</option>
                    <option value="used" @selected($estado === 'used')>Con datos o archivo</option>
                    <option value="empty" @selected($estado === 'empty')>Vacíos</option>
                </select>
                <button type="submit" class="btn btn-sm btn-light-primary">Filtrar</button>
            </form>

            <div class="table-responsive">
                <table class="table table-row-dashed align-middle gs-0 gy-3">
                    <thead>
                        <tr class="fw-bold text-muted">
                            <th>Código</th>
                            <th>Documento</th>
                            <th>Archivo</th>
                            <th>Creado</th>
                            <th class="text-end">Acciones</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse ($slots as $slot)
                            @php $isEmpty = blank($slot->repo_title) && blank($slot->repo_file); @endphp
                            <tr>
                                <td>{{ $slot->repo_code ?? '—' }}</td>
                                <td>
                                    @if ($isEmpty)
                                        <span class="badge badge-light-warning">Vacío</span>
                                    @else
                                        <span class="fw-semibold text-gray-800">{{ $slot->display_title }}</span>
                                    @endif
                                </td>
                                <td>
                                    @if ($slot->has_file)
                                        <span class="badge badge-light-success">PDF</span>
                                        <span class="text-muted fs-7 ms-1">{{ $slot->size_human }}</span>
                                    @else
                                        <span class="text-muted">—</span>
                                    @endif
                                </td>
                                <td>{{ $slot->created_at->format('d/m/Y') }}</td>
                                <td class="text-end">
                                    @if ($isEmpty)
                                        <form method="POST" action="{{ route('manager.clients.slots.destroy', [$client, $slot]) }}"
                                            data-confirm="¿Quitar este cupo vacío?">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="btn btn-sm btn-light-danger">Quitar</button>
                                        </form>
                                    @endif
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="5" class="text-center text-muted py-10">No hay cupos con ese criterio.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            <div class="mt-6">{{ $slots->links('pagination::bootstrap-5') }}</div>
        </div>
    </div>
@endsection
