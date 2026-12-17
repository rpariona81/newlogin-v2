@extends('admin.layouts.main')

@section('title', 'Programas de estudios')

@section('content')
    <div class="card">
        <div class="card-header pt-5 border-0">
            <h3 class="card-title fw-bolder">Programas ofertados</h3>
            <div class="card-toolbar">
                <a href="{{ route('admin.programs.create') }}" class="btn btn-sm btn-primary">Nuevo programa</a>
            </div>
        </div>

        <div class="card-body pt-0">
            <form method="GET" action="{{ route('admin.programs.index') }}" class="d-flex gap-3 mb-6">
                <input type="search" name="q" value="{{ request('q') }}" class="form-control form-control-sm w-300px"
                    placeholder="Buscar por nombre o código" />
                <button type="submit" class="btn btn-sm btn-light-primary">Buscar</button>
                @if (request()->filled('q'))
                    <a href="{{ route('admin.programs.index') }}" class="btn btn-sm btn-light">Limpiar</a>
                @endif
            </form>

            <div class="table-responsive">
                <table class="table table-row-dashed align-middle gs-0 gy-3">
                    <thead>
                        <tr class="fw-bold text-muted">
                            <th class="w-125px">Código</th>
                            <th>Programa de estudios</th>
                            <th class="text-end">Acciones</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse ($programs as $program)
                            <tr>
                                <td>{{ $program->display_code }}</td>
                                <td class="fw-semibold text-gray-800">{{ $program->career_offered }}</td>
                                <td class="text-end">
                                    <div class="d-inline-flex gap-2">
                                        <a href="{{ route('admin.programs.edit', $program) }}"
                                            class="btn btn-sm btn-light-warning">Editar</a>
                                        <form method="POST" action="{{ route('admin.programs.destroy', $program) }}"
                                            data-confirm="¿Eliminar el programa «{{ $program->career_offered }}»? Esta acción no se puede deshacer.">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="btn btn-sm btn-light-danger">Eliminar</button>
                                        </form>
                                    </div>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="3" class="text-center text-muted py-10">
                                    @if (request()->filled('q'))
                                        No se encontraron programas con ese criterio.
                                    @else
                                        Aún no registraste programas de estudios.
                                    @endif
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            <div class="mt-6">{{ $programs->links('pagination::bootstrap-5') }}</div>
        </div>
    </div>
@endsection
