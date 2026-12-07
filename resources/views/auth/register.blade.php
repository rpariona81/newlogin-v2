@extends('auth.layouts.creative.main')

@section('title', 'Solicitar acceso')

@section('content')
    <!--begin::Authentication - Sign-up-->
    <div class="d-flex flex-column flex-lg-row-fluid w-lg-50 p-10 order-2 order-lg-1">
        <div class="d-flex flex-center flex-column flex-lg-row-fluid">
            <div class="w-lg-500px p-10">

                <form class="form w-100" id="kt_sign_up_form" action="{{ route('register') }}" method="POST" novalidate>
                    @csrf

                    <!--begin::Heading-->
                    <div class="text-center mb-11">
                        <h1 class="text-dark fw-bolder mb-3">Solicitar acceso</h1>
                        <div class="text-gray-500 fw-semibold fs-6">Completa tus datos. Un administrador aprobará tu cuenta.
                        </div>
                    </div>
                    <!--end::Heading-->

                    @error('client')
                        <div class="alert alert-danger d-flex align-items-center p-4 mb-8" role="alert">
                            <span class="fs-6">{{ $message }}</span>
                        </div>
                    @enderror

                    <!--begin::Nombres y apellidos-->
                    <div class="row fv-row mb-8">
                        <div class="col-xl-6 mb-8 mb-xl-0">
                            <x-auth.input name="firstname" placeholder="Nombres" autocomplete="given-name" autofocus />
                        </div>
                        <div class="col-xl-6">
                            <x-auth.input name="lastname" placeholder="Apellidos" autocomplete="family-name" />
                        </div>
                    </div>
                    <!--end::Nombres y apellidos-->

                    <div class="fv-row mb-8">
                        <x-auth.input name="email" type="email" placeholder="Correo electrónico" autocomplete="username" />
                    </div>

                    <div class="fv-row mb-3">
                        <x-auth.password-input name="password" placeholder="Contraseña" autocomplete="new-password" />
                    </div>
                    <div class="text-muted fs-7 mb-8">Mínimo 8 caracteres, con letras y números.</div>

                    <div class="fv-row mb-10">
                        <x-auth.password-input name="password_confirmation" placeholder="Confirmar contraseña"
                            autocomplete="new-password" />
                    </div>

                    <!--begin::Submit-->
                    <div class="d-grid mb-10">
                        <button type="submit" id="kt_sign_up_submit" class="btn btn-primary">
                            <span class="indicator-label">Enviar solicitud</span>
                            <span class="indicator-progress">Enviando...
                                <span class="spinner-border spinner-border-sm align-middle ms-2"></span>
                            </span>
                        </button>
                    </div>
                    <!--end::Submit-->

                    <div class="text-gray-500 text-center fw-semibold fs-6">
                        ¿Ya tienes cuenta?
                        <a href="{{ route('login') }}" class="link-primary fw-semibold">Inicia sesión</a>
                    </div>
                </form>
            </div>
        </div>

        @include('auth.partials.footer')
    </div>
    <!--end::Authentication - Sign-up-->

    @include('auth.partials.loading-script', ['formId' => 'kt_sign_up_form', 'buttonId' => 'kt_sign_up_submit'])
@endsection
