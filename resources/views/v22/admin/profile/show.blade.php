@extends('admin.layouts.main')

@section('title', 'Mi perfil')

@section('content')
    <div class="row g-6">
        <!--begin::Datos personales-->
        <div class="col-lg-6">
            <div class="card h-100">
                <div class="card-header pt-5 border-0">
                    <h3 class="card-title fw-bolder">Datos personales</h3>
                </div>
                <div class="card-body pt-0">
                    <form method="POST" action="{{ route('admin.profile.update') }}" novalidate>
                        @csrf
                        @method('PUT')

                        <div class="mb-6">
                            <label for="firstname" class="form-label fw-semibold required">Nombres</label>
                            <input type="text" id="firstname" name="firstname" maxlength="255" required
                                autocomplete="given-name" value="{{ old('firstname', $user->firstname) }}"
                                class="form-control @error('firstname') is-invalid @enderror" />
                            @error('firstname')
                                <div class="invalid-feedback d-block">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="mb-6">
                            <label for="lastname" class="form-label fw-semibold required">Apellidos</label>
                            <input type="text" id="lastname" name="lastname" maxlength="255" required
                                autocomplete="family-name" value="{{ old('lastname', $user->lastname) }}"
                                class="form-control @error('lastname') is-invalid @enderror" />
                            @error('lastname')
                                <div class="invalid-feedback d-block">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="mb-8">
                            <label for="email" class="form-label fw-semibold">Correo electrónico</label>
                            <input type="email" id="email" class="form-control" value="{{ $user->email }}" disabled />
                            <div class="text-muted fs-7 mt-1">El correo es tu usuario de acceso y no se cambia desde aquí.</div>
                        </div>

                        <button type="submit" class="btn btn-primary">Actualizar datos</button>
                    </form>

                    <div class="separator my-8"></div>

                    <div class="d-flex justify-content-between mb-3">
                        <span class="text-muted">Institución</span>
                        <span class="fw-semibold">{{ $user->client?->client_display ?? '—' }}</span>
                    </div>
                    <div class="d-flex justify-content-between mb-3">
                        <span class="text-muted">Usuario desde</span>
                        <span class="fw-semibold">{{ $user->created_at->format('d/m/Y') }}</span>
                    </div>
                    <div class="d-flex justify-content-between">
                        <span class="text-muted">Sesión iniciada</span>
                        <span class="fw-semibold">{{ $user->last_login_at?->format('d/m/Y H:i') ?? '—' }}</span>
                    </div>
                </div>
            </div>
        </div>
        <!--end::Datos personales-->

        <!--begin::Contraseña-->
        <div class="col-lg-6">
            <div class="card h-100">
                <div class="card-header pt-5 border-0">
                    <h3 class="card-title fw-bolder">Cambiar contraseña</h3>
                </div>
                <div class="card-body pt-0">
                    <form method="POST" action="{{ route('admin.profile.password') }}" novalidate>
                        @csrf
                        @method('PUT')

                        <div class="mb-6">
                            <x-admin.password-field name="current_password" label="Contraseña actual"
                                autocomplete="current-password" bag="updatePassword" />
                        </div>

                        <div class="mb-6">
                            <x-admin.password-field name="password" label="Nueva contraseña" autocomplete="new-password"
                                bag="updatePassword" hint="Mínimo 8 caracteres, con letras y números." />
                        </div>

                        <div class="mb-8">
                            <x-admin.password-field name="password_confirmation" label="Repite la nueva contraseña"
                                autocomplete="new-password" bag="updatePassword" />
                        </div>

                        <button type="submit" class="btn btn-primary">Cambiar contraseña</button>
                        <div class="text-muted fs-7 mt-4">
                            Al cambiarla se cerrarán tus otras sesiones abiertas en otros dispositivos.
                        </div>
                    </form>
                </div>
            </div>
        </div>
        <!--end::Contraseña-->
    </div>
@endsection
