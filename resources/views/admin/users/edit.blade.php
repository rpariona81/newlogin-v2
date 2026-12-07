@extends('admin.layouts.main')

@section('title', 'Editar usuario')

@section('content')
    <div class="row g-6">
        <!--begin::Datos-->
        <div class="col-lg-7">
            <div class="card">
                <div class="card-header pt-5 border-0">
                    <h3 class="card-title fw-bolder">Datos del usuario</h3>
                </div>
                <div class="card-body pt-0">
                    <form method="POST" action="{{ route('admin.users.update', $user) }}" novalidate>
                        @csrf
                        @method('PUT')

                        <div class="mb-6">
                            <label for="firstname" class="form-label fw-semibold required">Nombres</label>
                            <input type="text" id="firstname" name="firstname" value="{{ old('firstname', $user->firstname) }}"
                                class="form-control @error('firstname') is-invalid @enderror" required />
                            @error('firstname')
                                <div class="invalid-feedback d-block">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="mb-6">
                            <label for="lastname" class="form-label fw-semibold required">Apellidos</label>
                            <input type="text" id="lastname" name="lastname" value="{{ old('lastname', $user->lastname) }}"
                                class="form-control @error('lastname') is-invalid @enderror" required />
                            @error('lastname')
                                <div class="invalid-feedback d-block">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="mb-8">
                            <label for="email" class="form-label fw-semibold required">Correo electrónico</label>
                            <input type="email" id="email" name="email" value="{{ old('email', $user->email) }}"
                                class="form-control @error('email') is-invalid @enderror" required />
                            @error('email')
                                <div class="invalid-feedback d-block">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="d-flex gap-3">
                            <button type="submit" class="btn btn-primary">Guardar cambios</button>
                            <a href="{{ route('admin.users.index') }}" class="btn btn-light">Volver</a>
                        </div>
                    </form>
                </div>
            </div>
        </div>
        <!--end::Datos-->

        <!--begin::Cuenta-->
        <div class="col-lg-5">
            <div class="card mb-6">
                <div class="card-header pt-5 border-0">
                    <h3 class="card-title fw-bolder">Cuenta</h3>
                </div>
                <div class="card-body pt-0">
                    <div class="d-flex justify-content-between mb-4">
                        <span class="text-muted">Condición</span>
                        <span class="badge badge-light-{{ $user->status_color }}">{{ $user->status_label }}</span>
                    </div>
                    <div class="d-flex justify-content-between mb-4">
                        <span class="text-muted">Registrado</span>
                        <span>{{ $user->created_at->format('d/m/Y H:i') }}</span>
                    </div>
                    <div class="d-flex justify-content-between mb-4">
                        <span class="text-muted">Último acceso</span>
                        <span>{{ $user->last_login_at?->format('d/m/Y H:i') ?? 'Nunca' }}</span>
                    </div>
                    <div class="d-flex justify-content-between">
                        <span class="text-muted">Aprobado por</span>
                        <span>{{ $user->reviewer?->full_name ?? '—' }}</span>
                    </div>
                </div>
            </div>

            <div class="card">
                <div class="card-header pt-5 border-0">
                    <h3 class="card-title fw-bolder">Contraseña</h3>
                </div>
                <div class="card-body pt-0">
                    <p class="text-muted fs-6">
                        Por seguridad, la contraseña no se muestra ni se define aquí. Envía al usuario un enlace
                        para que elija una nueva.
                    </p>
                    <form method="POST" action="{{ route('admin.users.password-reset', $user) }}"
                        data-confirm="¿Enviar un enlace de restablecimiento a {{ $user->email }}?">
                        @csrf
                        <button type="submit" class="btn btn-light-primary">Enviar enlace de restablecimiento</button>
                    </form>
                </div>
            </div>
        </div>
        <!--end::Cuenta-->
    </div>
@endsection
