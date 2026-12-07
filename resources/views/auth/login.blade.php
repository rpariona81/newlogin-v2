@extends('auth.layouts.creative.main')

@section('title', 'Iniciar sesión')

@section('content')
    <!--begin::Authentication - Sign-in-->
    <div class="d-flex flex-column flex-lg-row-fluid w-lg-50 p-10 order-2 order-lg-1">
        <!--begin::Form-->
        <div class="d-flex flex-center flex-column flex-lg-row-fluid">
            <div class="w-lg-500px p-10">

                <form class="form w-100" id="kt_sign_in_form" action="{{ route('login') }}" method="POST" novalidate>
                    @csrf

                    <!--begin::Heading-->
                    <div class="text-center mb-11">
                        <h1 class="text-dark fw-bolder mb-3">Bienvenido</h1>
                        <div class="text-gray-500 fw-semibold fs-6">Ingresa tus credenciales para continuar</div>
                    </div>
                    <!--end::Heading-->

                    <!--begin::Mensajes de estado (ej. "contraseña actualizada")-->
                    @if (session('status'))
                        <div class="alert alert-success d-flex align-items-center p-4 mb-8" role="status">
                            <span class="fs-6">{{ session('status') }}</span>
                        </div>
                    @endif
                    <!--end::Mensajes de estado-->

                    <!--begin::Email-->
                    <div class="fv-row mb-8">
                        <label for="email" class="visually-hidden">Correo electrónico</label>
                        <input type="email" id="email" name="email" value="{{ old('email') }}"
                            placeholder="Correo electrónico" autocomplete="username" autofocus required
                            class="form-control bg-transparent @error('email') is-invalid @enderror"
                            @error('email') aria-invalid="true" aria-describedby="email-error" @enderror />
                        @error('email')
                            <div id="email-error" class="invalid-feedback d-block" role="alert">{{ $message }}</div>
                        @enderror
                    </div>
                    <!--end::Email-->

                    <!--begin::Password-->
                    <div class="fv-row mb-3">
                        <label for="password" class="visually-hidden">Contraseña</label>
                        <div class="position-relative">
                            <input type="password" id="password" name="password" placeholder="Contraseña"
                                autocomplete="current-password" required
                                class="form-control bg-transparent pe-12 @error('password') is-invalid @enderror"
                                @error('password') aria-invalid="true" aria-describedby="password-error" @enderror />
                            <button type="button" id="toggle_password"
                                class="btn btn-icon btn-sm position-absolute top-50 end-0 translate-middle-y me-2"
                                aria-label="Mostrar contraseña" aria-pressed="false">
                                {{-- SVG inline: no depende de la fuente de íconos de Metronic --}}
                                <svg data-icon="show" class="text-gray-500" width="22" height="22" viewBox="0 0 24 24"
                                    fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round"
                                    stroke-linejoin="round" aria-hidden="true">
                                    <path d="M2 12s3.6-7 10-7 10 7 10 7-3.6 7-10 7S2 12 2 12z" />
                                    <circle cx="12" cy="12" r="3" />
                                </svg>
                                <svg data-icon="hide" class="text-gray-500 d-none" width="22" height="22"
                                    viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8"
                                    stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                    <path d="M17.9 17.9A10.1 10.1 0 0 1 12 19c-6.4 0-10-7-10-7a18.5 18.5 0 0 1 5.1-5.9" />
                                    <path d="M9.9 5.2A9.7 9.7 0 0 1 12 5c6.4 0 10 7 10 7a18.6 18.6 0 0 1-2.2 3.2" />
                                    <path d="M14.1 14.1A3 3 0 0 1 9.9 9.9" />
                                    <path d="M2 2l20 20" />
                                </svg>
                            </button>
                        </div>
                        @error('password')
                            <div id="password-error" class="invalid-feedback d-block" role="alert">{{ $message }}</div>
                        @enderror
                    </div>
                    <!--end::Password-->

                    <!--begin::Opciones-->
                    <div class="d-flex justify-content-end fs-base fw-semibold mb-8">
                        @if (Route::has('password.request'))
                            <a href="{{ route('password.request') }}" class="link-primary">¿Olvidaste tu contraseña?</a>
                        @endif
                    </div>
                    <!--end::Opciones-->

                    <!--begin::Submit-->
                    <div class="d-grid mb-10">
                        <button type="submit" id="kt_sign_in_submit" class="btn btn-primary">
                            <span class="indicator-label">Iniciar sesión</span>
                            <span class="indicator-progress">Verificando...
                                <span class="spinner-border spinner-border-sm align-middle ms-2"></span>
                            </span>
                        </button>
                    </div>
                    <!--end::Submit-->

                    <!--begin::Registro-->
                    @if (Route::has('register'))
                        <div class="text-gray-500 text-center fw-semibold fs-6">
                            ¿Aún no tienes cuenta?
                            <a href="{{ route('register') }}" class="link-primary">Regístrate</a>
                        </div>
                    @endif
                    <!--end::Registro-->
                </form>
            </div>
        </div>
        <!--end::Form-->

        <!--begin::Footer-->
        <div class="w-lg-500px d-flex flex-center px-10 mx-auto">
            <div class="d-flex fw-semibold text-primary fs-base gap-5">
                {{-- Reemplaza los "#" por tus rutas reales --}}
                <a href="#">Términos</a>
                <a href="#">Contacto</a>
            </div>
        </div>
        <!--end::Footer-->
    </div>
    <!--end::Authentication - Sign-in-->

    {{--
        Se reemplaza general.js de la demo de Metronic: ese script intercepta el submit y
        hace una petición AJAX simulada, lo que interfiere con el login real de Laravel.
        Este script solo muestra el estado de carga y permite ver/ocultar la contraseña.
    --}}
    <script>
        (function() {
            const form = document.getElementById('kt_sign_in_form');
            const submitBtn = document.getElementById('kt_sign_in_submit');
            const pwd = document.getElementById('password');
            const toggle = document.getElementById('toggle_password');

            form.addEventListener('submit', function() {
                submitBtn.setAttribute('data-kt-indicator', 'on');
                submitBtn.disabled = true;
            });

            // Si el usuario vuelve con el botón "atrás", se restablece el botón
            window.addEventListener('pageshow', function() {
                submitBtn.removeAttribute('data-kt-indicator');
                submitBtn.disabled = false;
            });

            toggle.addEventListener('click', function() {
                const show = pwd.type === 'password';
                pwd.type = show ? 'text' : 'password';
                toggle.setAttribute('aria-pressed', String(show));
                toggle.setAttribute('aria-label', show ? 'Ocultar contraseña' : 'Mostrar contraseña');
                toggle.querySelector('[data-icon="show"]').classList.toggle('d-none', show);
                toggle.querySelector('[data-icon="hide"]').classList.toggle('d-none', !show);
            });
        })();
    </script>
@endsection