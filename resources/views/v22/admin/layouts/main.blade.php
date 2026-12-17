<!DOCTYPE html>
<html lang="es">
<!--begin::Head-->

<head>
    <meta charset="utf-8" />
    <meta name="description" content="Panel de administración" />
    <meta name="keywords" content="New Login v2" />
    <meta name="viewport" content="width=device-width, initial-scale=1" />
    <meta name="csrf-token" content="{{ csrf_token() }}" />

    <title>@yield('title', 'Panel de administración') · {{ config('app.name') }}</title>

    @php $assets = trim(config('newlogin.assets_path', 'v22'), '/'); @endphp
    <link rel="shortcut icon" href="{{ asset($assets . '/media/logos/favicon.ico') }}" />

    <!--begin::Fonts(mandatory for all pages)-->
    <link rel="stylesheet" href="https://fonts.googleapis.com/css?family=Inter:300,400,500,600,700" />
    <!--end::Fonts-->
    <!--begin::Global Stylesheets Bundle(mandatory for all pages)-->
    <link href="{{ asset($assets . '/plugins/global/plugins.bundle.css') }}" rel="stylesheet" type="text/css" />
    <link href="{{ asset($assets . '/css/style.bundle.css') }}" rel="stylesheet" type="text/css" />
    <!--end::Global Stylesheets Bundle-->
    {{-- <link href="{{ asset($assets . '/css/style.blue.css') }}" rel="stylesheet" type="text/css" /> --}}
    {{-- CSS de plugins solo para ciertas páginas: @push('styles') ... @endpush --}}
    @stack('styles')
</head>
<!--end::Head-->
<!--begin::Body-->

<body id="kt_app_body" data-kt-app-header-stacked="true" data-kt-app-header-primary-enabled="true"
    data-kt-app-header-secondary-enabled="true" data-kt-app-toolbar-enabled="true" class="app-default">
    <!--begin::Theme mode setup on page load-->
    <script>
        var defaultThemeMode = "light";
        var themeMode;
        if (document.documentElement) {
            if (document.documentElement.hasAttribute("data-bs-theme-mode")) {
                themeMode = document.documentElement.getAttribute("data-bs-theme-mode");
            } else {
                if (localStorage.getItem("data-bs-theme") !== null) {
                    themeMode = localStorage.getItem("data-bs-theme");
                } else {
                    themeMode = defaultThemeMode;
                }
            }
            if (themeMode === "system") {
                themeMode = window.matchMedia("(prefers-color-scheme: dark)").matches ? "dark" : "light";
            }
            document.documentElement.setAttribute("data-bs-theme", themeMode);
        }
    </script>
    <!--end::Theme mode setup on page load-->
    <!--begin::App-->
    <div class="d-flex flex-column flex-root app-root" id="kt_app_root">
        <!--begin::Page-->
        <div class="app-page flex-column flex-column-fluid" id="kt_app_page">
            <!--begin::Header-->
            <div id="kt_app_header" class="app-header">
                <!--begin::Header primary-->
                <div class="app-header-primary">
                    <!--begin::Header primary container-->
                    <div class="app-container container-xxl d-flex align-items-stretch justify-content-between">
                        <!--begin::Logo-->
                        <div class="d-flex flex-stack align-items-stretch flex-grow-1 flex-lg-grow-0">
                            <div class="d-flex align-items-center me-7">
                                <!--begin::Header secondary toggle (móvil)-->
                                <button
                                    class="d-lg-none btn btn-icon btn-color-white bg-hover-white bg-hover-opacity-10 ms-n3 me-2"
                                    id="kt_header_secondary_toggle" aria-label="Abrir menú">
                                    <i class="ki-duotone ki-abstract-14 fs-1">
                                        <span class="path1"></span>
                                        <span class="path2"></span>
                                    </i>
                                </button>
                                <!--end::Header secondary toggle-->
                                <a href="{{ route('admin.dashboard') }}" class="d-flex align-items-center">
                                    {{--<img alt="Logo"
                                        src="{{ asset('custom-user/banner_horizontal_transp-Photoroom.png') }}"
                                        class="h-25px h-lg-30px" />--}}
                                    <img alt="Logo"
                                        src="{{ asset(auth()->user()->client()->first()->client_logo) }}"
                                        class="h-25px h-lg-30px" />
                                        
                                </a>
                            </div>
                        </div>
                        <!--end::Logo-->
                        <!--begin::Navbar-->
                        <div class="app-navbar gap-2">
                            <!--begin::User-->
                            <div class="app-navbar-item" id="kt_header_user_menu_toggle">
                                <!--begin::User info-->
                                <div class="btn btn-flex align-items-center bg-hover-white bg-hover-opacity-10 py-2 ps-3 pe-1"
                                    data-kt-menu-trigger="click" data-kt-menu-attach="parent"
                                    data-kt-menu-placement="bottom-end">
                                    <div
                                        class="d-none d-md-flex flex-column align-items-end justify-content-center me-2 me-md-4">
                                        <span class="text-white fs-8 fw-bold lh-1 mb-1">{{ auth()->user()->shortName() }}</span>
                                        <span class="text-white fs-8 opacity-75 fw-semibold lh-1">
                                            {{ auth()->user()->client?->client_display ?? 'Administrador' }}
                                        </span>
                                    </div>
                                    <div class="symbol symbol-circle symbol-30px symbol-md-40px">
                                        <span class="symbol-label bg-primary text-inverse-primary fw-bold fs-6">
                                            {{ auth()->user()->initials() }}
                                        </span>
                                    </div>
                                </div>
                                <!--end::User info-->
                                <!--begin::User account menu-->
                                <div class="menu menu-sub menu-sub-dropdown menu-column menu-rounded menu-gray-800 menu-state-bg menu-state-color fw-semibold py-4 fs-6 w-275px"
                                    data-kt-menu="true">
                                    <div class="menu-item px-3">
                                        <div class="menu-content d-flex align-items-center px-3">
                                            <div class="symbol symbol-circle symbol-50px me-5">
                                                <span class="symbol-label bg-primary text-inverse-primary fw-bold fs-4">
                                                    {{ auth()->user()->initials() }}
                                                </span>
                                            </div>
                                            <div class="d-flex flex-column">
                                                <div class="fw-bold d-flex align-items-center fs-5">
                                                    {{ auth()->user()->shortName() }}
                                                </div>
                                                <span class="fw-semibold text-muted fs-7">{{ auth()->user()->email }}</span>
                                            </div>
                                        </div>
                                    </div>

                                    <div class="separator my-2"></div>

                                    {{-- Aquí irán "Mi perfil" y "Configuración" cuando exista ese módulo --}}
                                    <!--begin::Menu item-->
                                    <div class="menu-item px-5">
                                        <a href="{{ route('admin.profile.show') }}" class="menu-link px-5">Mi
                                            perfil</a>
                                    </div>
                                    <!--end::Menu item-->
                                    {{-- Aquí irán "Mi institución" cuando exista ese módulo --}}
                                    <div class="menu-item px-5">
                                        <a href="{{ route('admin.institution') }}" class="menu-link px-5">Mi
                                            institución</a>
                                    </div>

                                    <div class="menu-item px-5">
                                        <form id="logout-form" action="{{ route('logout') }}" method="POST"
                                            style="display: none;">
                                            @csrf
                                        </form>
                                        <a href="#" class="menu-link px-5"
                                            onclick="event.preventDefault(); document.getElementById('logout-form').submit();">Cerrar
                                            sesión</a>
                                    </div>
                                </div>
                                <!--end::User account menu-->
                            </div>
                            <!--end::User -->
                        </div>
                        <!--end::Navbar-->
                    </div>
                    <!--end::Header primary container-->
                </div>
                <!--end::Header primary-->
                <!--begin::Header secondary-->
                <div class="app-header-secondary app-header-mobile-drawer" data-kt-drawer="true"
                    data-kt-drawer-name="app-header-menu" data-kt-drawer-activate="{default: true, lg: false}"
                    data-kt-drawer-overlay="true" data-kt-drawer-width="250px" data-kt-drawer-direction="start"
                    data-kt-drawer-toggle="#kt_header_secondary_toggle" data-kt-sticky="true"
                    data-kt-sticky-name="app-header-secondary-sticky"
                    data-kt-sticky-offset="{default: 'false', lg: '300px'}" data-kt-swapper="true"
                    data-kt-swapper-mode="append"
                    data-kt-swapper-parent="{default: '#kt_app_body', lg: '#kt_app_header'}">
                    <div class="app-container container-xxl app-container-fit-mobile d-flex align-items-stretch">
                        <div class="header-menu d-flex align-items-stretch w-100">
                            <!--begin::Menu-->
                            {{-- IMPORTANTE: los ítems sin submenú son <a class="menu-link"> y NO llevan
                                 data-kt-menu-trigger; ese atributo hace que el JS de Metronic cancele el clic
                                 y el enlace no navegue. --}}
                            <div class="menu menu-lg-rounded menu-column menu-lg-row menu-state-bg menu-state-primary menu-title-gray-700 menu-arrow-gray-400 menu-bullet-gray-400 fw-semibold my-5 my-lg-0 align-items-stretch"
                                id="kt_header_menu" data-kt-menu="true">

                                <div class="menu-item me-0 me-lg-2">
                                    <a class="menu-link py-3 {{ request()->routeIs('admin.dashboard') ? 'active' : '' }}"
                                        href="{{ route('admin.dashboard') }}">
                                        <span class="menu-title">Inicio
                                            <span class="menu-desc">Resumen y reportes</span>
                                        </span>
                                    </a>
                                </div>

                                <div class="menu-item me-0 me-lg-2">
                                    <a class="menu-link py-3 {{ request()->routeIs('admin.requests.*') ? 'active' : '' }}"
                                        href="{{ route('admin.requests.index') }}">
                                        <span class="menu-title">Solicitudes
                                            <span class="menu-desc">Registro de solicitudes</span>
                                        </span>
                                    </a>
                                </div>

                                <div class="menu-item me-0 me-lg-2">
                                    <a class="menu-link py-3 {{ request()->routeIs('admin.users.*') ? 'active' : '' }}"
                                        href="{{ route('admin.users.index') }}">
                                        <span class="menu-title">Usuarios
                                            <span class="menu-desc">Gestión de usuarios</span>
                                        </span>
                                    </a>
                                </div>

                                @if (Route::has('admin.catalog.index'))
                                    <div class="menu-item me-0 me-lg-2">
                                        <a class="menu-link py-3 {{ request()->routeIs('admin.catalog.*') ? 'active' : '' }}"
                                            href="{{ route('admin.catalog.index') }}">
                                            <span class="menu-title">Catálogo
                                                <span class="menu-desc">Libros autorizados</span>
                                            </span>
                                        </a>
                                    </div>
                                @endif

                                @if (Route::has('admin.programs.index'))
                                    <div class="menu-item me-0 me-lg-2">
                                        <a class="menu-link py-3 {{ request()->routeIs('admin.programs.*') ? 'active' : '' }}"
                                            href="{{ route('admin.programs.index') }}">
                                            <span class="menu-title">Programas
                                                <span class="menu-desc">Programas de estudios</span>
                                            </span>
                                        </a>
                                    </div>
                                @endif

                                @if (Route::has('admin.repositories.index'))
                                    <div class="menu-item me-0 me-lg-2">
                                        <a class="menu-link py-3 {{ request()->routeIs('admin.repositories.*') ? 'active' : '' }}"
                                            href="{{ route('admin.repositories.index') }}">
                                            <span class="menu-title">Repositorio
                                                <span class="menu-desc">Documentos propios</span>
                                            </span>
                                        </a>
                                    </div>
                                @endif
                            </div>
                            <!--end::Menu-->
                        </div>
                    </div>
                </div>
                <!--end::Header secondary-->
            </div>
            <!--end::Header-->
            <!--begin::Wrapper-->
            <div class="app-wrapper flex-column flex-row-fluid" id="kt_app_wrapper">
                <div class="app-container container-xxl d-flex flex-row flex-column-fluid">
                    <!--begin::Main-->
                    <div class="app-main flex-column flex-row-fluid" id="kt_app_main">
                        <div class="d-flex flex-column flex-column-fluid">
                            <!--begin::Toolbar (título y migas de pan según la página)-->
                            <div id="kt_app_toolbar"
                                class="app-toolbar align-items-center justify-content-between py-2 py-lg-4">
                                <div class="d-flex flex-grow-1 flex-stack flex-wrap gap-2" id="kt_toolbar">
                                    <div class="d-flex flex-column align-items-start me-3 gap-2">
                                        <h1 class="d-flex text-dark fw-bold m-0 fs-3">
                                            @yield('title', 'Panel de administración')
                                        </h1>
                                        <ul class="breadcrumb breadcrumb-dot fw-semibold text-gray-600 fs-7">
                                            <li class="breadcrumb-item text-gray-600">
                                                <a href="{{ route('admin.dashboard') }}"
                                                    class="text-gray-600 text-hover-primary">Inicio</a>
                                            </li>
                                            @unless (request()->routeIs('admin.dashboard'))
                                                <li class="breadcrumb-item text-gray-500">@yield('title')</li>
                                            @endunless
                                        </ul>
                                    </div>
                                    {{-- Botones de acción por página: @yield('toolbar_actions') --}}
                                    <div class="d-flex align-items-center">@yield('toolbar_actions')</div>
                                </div>
                            </div>
                            <!--end::Toolbar-->
                            <!--begin::Content-->
                            <div id="kt_app_content" class="app-content flex-column-fluid">
                                @include('admin.partials.flash')
                                @yield('content')
                            </div>
                            <!--end::Content-->
                        </div>
                        <!--begin::Footer-->
                        <div id="kt_app_footer" class="app-footer align-items-center justify-content-between">
                            <div class="text-dark order-2 order-md-1">
                                <span class="text-muted fw-semibold me-1">{{ date('Y') }}&copy;</span>
                                <span class="text-gray-800">{{ config('app.name') }}</span>
                            </div>
                        </div>
                        <!--end::Footer-->
                    </div>
                    <!--end:::Main-->
                </div>
            </div>
            <!--end::Wrapper-->
        </div>
        <!--end::Page-->
    </div>
    <!--end::App-->

    <!--begin::Javascript-->
    <script>
        var hostUrl = "{{ asset($assets) }}/";
    </script>
    <script src="{{ asset($assets . '/plugins/global/plugins.bundle.js') }}"></script>
    <script src="{{ asset($assets . '/js/scripts.bundle.js') }}"></script>

    <script>
        // Confirmación para formularios con data-confirm="mensaje" (aprobar, rechazar, suspender...)
        document.addEventListener('submit', function(e) {
            const msg = e.target.dataset.confirm;
            if (msg && !window.confirm(msg)) {
                e.preventDefault();
            }
        });
    </script>

    {{-- JS de plugins solo para ciertas páginas: @push('scripts') ... @endpush --}}
    @stack('scripts')
    <!--end::Javascript-->
</body>
<!--end::Body-->

</html>
