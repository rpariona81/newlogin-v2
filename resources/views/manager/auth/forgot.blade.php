@extends('auth.layouts.creative.main')

@section('title', 'Recuperar contraseña')

@section('content')
    <!--begin::Authentication - Password reset request-->
    <div class="d-flex flex-column flex-lg-row-fluid w-lg-50 p-10 order-2 order-lg-1">
        <div class="d-flex flex-center flex-column flex-lg-row-fluid">
            <div class="w-lg-500px p-10">

                <form class="form w-100" id="kt_forgot_form" action="{{ route('manager.password.email') }}" method="POST" novalidate>
                    @csrf

                    <!--begin::Heading-->
                    <div class="text-center mb-10">
                        <h1 class="text-dark fw-bolder mb-3">¿Olvidaste tu contraseña?</h1>
                        <div class="text-gray-500 fw-semibold fs-6">
                            Ingresa tu correo y te enviaremos un enlace para restablecerla.
                        </div>
                    </div>
                    <!--end::Heading-->

                    @if (session('status'))
                        <div class="alert alert-success d-flex align-items-center p-4 mb-8" role="status">
                            <span class="fs-6">{{ session('status') }}</span>
                        </div>
                    @endif

                    <div class="fv-row mb-8">
                        <x-auth.input name="email" type="email" placeholder="Correo electrónico" autocomplete="email"
                            autofocus />
                    </div>

                    <x-recaptcha action="manager_forgot_password" form="kt_forgot_form" />

                    <!--begin::Acciones-->
                    <div class="d-flex flex-wrap justify-content-center gap-4 pb-lg-0">
                        <button type="submit" id="kt_forgot_submit" class="btn btn-primary">
                            <span class="indicator-label">Enviar enlace</span>
                            <span class="indicator-progress">Enviando...
                                <span class="spinner-border spinner-border-sm align-middle ms-2"></span>
                            </span>
                        </button>
                        <a href="{{ route('manager.login') }}" class="btn btn-light">Volver</a>
                    </div>
                    <!--end::Acciones-->
                </form>
            </div>
        </div>

        @include('auth.partials.footer')
    </div>
    <!--end::Authentication - Password reset request-->

    @include('auth.partials.loading-script', ['formId' => 'kt_forgot_form', 'buttonId' => 'kt_forgot_submit'])
@endsection
