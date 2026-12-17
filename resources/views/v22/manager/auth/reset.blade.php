@extends('auth.layouts.creative.main')

@section('title', 'Nueva contraseña')

@section('content')
    <!--begin::Authentication - New password-->
    <div class="d-flex flex-column flex-lg-row-fluid w-lg-50 p-10 order-2 order-lg-1">
        <div class="d-flex flex-center flex-column flex-lg-row-fluid">
            <div class="w-lg-500px p-10">

                <form class="form w-100" id="kt_reset_form" action="{{ route('manager.password.update') }}" method="POST" novalidate>
                    @csrf
                    <input type="hidden" name="token" value="{{ $token }}">

                    <!--begin::Heading-->
                    <div class="text-center mb-10">
                        <h1 class="text-dark fw-bolder mb-3">Nueva contraseña</h1>
                        <div class="text-gray-500 fw-semibold fs-6">Elige una contraseña segura para tu cuenta.</div>
                    </div>
                    <!--end::Heading-->

                    <div class="fv-row mb-8">
                        <x-auth.input name="email" type="email" placeholder="Correo electrónico" autocomplete="username"
                            :value="$email" readonly />
                    </div>

                    <div class="fv-row mb-3">
                        <x-auth.password-input name="password" placeholder="Nueva contraseña" autocomplete="new-password"
                            autofocus />
                    </div>
                    <div class="text-muted fs-7 mb-8">Mínimo 8 caracteres, con letras y números.</div>

                    <div class="fv-row mb-10">
                        <x-auth.password-input name="password_confirmation" placeholder="Confirmar contraseña"
                            autocomplete="new-password" />
                    </div>

                    <div class="d-grid mb-10">
                        <button type="submit" id="kt_reset_submit" class="btn btn-primary">
                            <span class="indicator-label">Restablecer contraseña</span>
                            <span class="indicator-progress">Guardando...
                                <span class="spinner-border spinner-border-sm align-middle ms-2"></span>
                            </span>
                        </button>
                    </div>

                    <div class="text-gray-500 text-center fw-semibold fs-6">
                        <a href="{{ route('manager.login') }}" class="link-primary fw-semibold">Volver al inicio de sesión</a>
                    </div>
                </form>
            </div>
        </div>

        @include('auth.partials.footer')
    </div>
    <!--end::Authentication - New password-->

    @include('auth.partials.loading-script', ['formId' => 'kt_reset_form', 'buttonId' => 'kt_reset_submit'])
@endsection
