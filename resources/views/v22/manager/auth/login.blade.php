@extends('auth.layouts.creative.main')

@section('title', 'Acceso de gestión')

@section('content')
    <!--begin::Manager sign-in-->
    <div class="d-flex flex-column flex-lg-row-fluid w-lg-50 p-10 order-2 order-lg-1">
        <div class="d-flex flex-center flex-column flex-lg-row-fluid">
            <div class="w-lg-500px p-10">

                <form class="form w-100" id="kt_manager_sign_in_form" action="{{ route('manager.login') }}" method="POST"
                    novalidate>
                    @csrf

                    <div class="text-center mb-11">
                        <h1 class="text-dark fw-bolder mb-3">Gestión de la plataforma</h1>
                        <div class="text-gray-500 fw-semibold fs-6">Acceso para super administradores</div>
                    </div>

                    @if (session('status'))
                        <div class="alert alert-success d-flex align-items-center p-4 mb-8" role="status">
                            <span class="fs-6">{{ session('status') }}</span>
                        </div>
                    @endif

                    <div class="fv-row mb-8">
                        <x-auth.input name="email" type="email" placeholder="Correo electrónico" autocomplete="username"
                            autofocus />
                    </div>

                    <div class="fv-row mb-3">
                        <x-auth.password-input name="password" placeholder="Contraseña" autocomplete="current-password" />
                    </div>

                    <div class="d-flex justify-content-end fs-base fw-semibold mb-8">
                        <a href="{{ route('manager.password.request') }}" class="link-primary">¿Olvidaste tu contraseña?</a>
                    </div>

                    <x-recaptcha action="manager_login" form="kt_manager_sign_in_form" />
                    
                    <div class="d-grid mb-10">
                        <button type="submit" id="kt_manager_sign_in_submit" class="btn btn-primary">
                            <span class="indicator-label">Iniciar sesión</span>
                            <span class="indicator-progress">Verificando...
                                <span class="spinner-border spinner-border-sm align-middle ms-2"></span>
                            </span>
                        </button>
                    </div>
                </form>
            </div>
        </div>

        @include('auth.partials.footer')
    </div>
    <!--end::Manager sign-in-->

    @include('auth.partials.loading-script', [
        'formId' => 'kt_manager_sign_in_form',
        'buttonId' => 'kt_manager_sign_in_submit',
    ])
@endsection
