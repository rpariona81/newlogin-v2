<!DOCTYPE html>
<html lang="es">
<!--begin::Head-->
<head>
    <meta charset="utf-8" />
    <meta name="description" content="Catálogo de lectura" />
    <meta name="keywords" content="New Login v2" />
    <meta name="viewport" content="width=device-width, initial-scale=1" />
    <meta name="csrf-token" content="{{ csrf_token() }}" />

    <title>@yield('title', 'Catálogo') · {{ config('app.name') }}</title>

    @php $assets = trim(config('newlogin.assets_path', 'v38'), '/'); @endphp
    <link rel="shortcut icon" href="{{ asset($assets . '/media/logos/favicon.ico') }}" />

    <link rel="stylesheet" href="https://fonts.googleapis.com/css?family=Inter:300,400,500,600,700" />
    <link href="{{ asset($assets . '/plugins/global/plugins.bundle.css') }}" rel="stylesheet" type="text/css" />
    <link href="{{ asset($assets . '/css/style.bundle.css') }}" rel="stylesheet" type="text/css" />
    @stack('styles')
</head>
<body id="kt_app_body" data-kt-app-header-fixed="true" data-kt-app-header-fixed-mobile="true"
    data-kt-app-sidebar-enabled="true" data-kt-app-sidebar-fixed="true" data-kt-app-sidebar-hoverable="true"
    data-kt-app-sidebar-push-header="true" data-kt-app-sidebar-push-toolbar="true"
    data-kt-app-sidebar-push-footer="true" class="app-default">
    <script>
        var defaultThemeMode = "light";
        var themeMode;
        if (document.documentElement) {
            if (document.documentElement.hasAttribute("data-bs-theme-mode")) { themeMode = document.documentElement.getAttribute("data-bs-theme-mode"); }
            else { themeMode = localStorage.getItem("data-bs-theme") !== null ? localStorage.getItem("data-bs-theme") : "light"; }
            if (themeMode === "system") { themeMode = window.matchMedia("(prefers-color-scheme: dark)").matches ? "dark" : "light"; }
            document.documentElement.setAttribute("data-bs-theme", themeMode);
        }
    </script>
    <div class="d-flex flex-column flex-root app-root" id="kt_app_root">
        <div class="app-page flex-column flex-column-fluid" id="kt_app_page">
            <!--begin::Header-->
            <div id="kt_app_header" class="app-header">
                <div class="app-container container-fluid d-flex align-items-stretch flex-stack" id="kt_app_header_container">
                    <div class="d-flex align-items-center d-block d-lg-none ms-n3">
                        <div class="btn btn-icon btn-active-color-primary w-35px h-35px me-2" id="kt_app_sidebar_mobile_toggle">
                            <i class="ki-outline ki-abstract-14 fs-2"></i>
                        </div>
                        <a href="{{ route('user.catalog') }}">
                            <img alt="Logo" src="{{ asset('custom-user/banner_horizontal_transp-Photoroom.png') }}" class="h-30px" />
                        </a>
                    </div>
                    <div class="app-navbar flex-lg-grow-1" id="kt_app_header_navbar">
                        <div class="app-navbar-item d-flex align-items-stretch flex-lg-grow-1"></div>
                        <div class="app-navbar-item ms-1 ms-md-3" id="kt_header_user_menu_toggle">
                            <!--begin::Menu wrapper-->
                            <div class="cursor-pointer d-flex align-items-center"
                                data-kt-menu-trigger="{default: 'click', lg: 'hover'}" data-kt-menu-attach="parent"
                                data-kt-menu-placement="bottom-end">
                                <div class="symbol symbol-circle symbol-35px symbol-md-45px">
                                    <span class="symbol-label bg-primary text-inverse-primary fw-bold fs-6">
                                        {{ auth()->user()->initials() }}
                                    </span>
                                </div>
                                <div class="d-none d-md-flex flex-column align-items-start ms-2">
                                    <span class="text-gray-900 fs-7 fw-bold lh-1">
                                        {{ auth()->user()->shortName() }}
                                    </span>
                                </div>
                            </div>
                            <!--begin::User account menu-->
                            <div class="menu menu-sub menu-sub-dropdown menu-column menu-rounded menu-gray-800 menu-state-bg menu-state-color fw-semibold py-4 fs-6 w-275px" data-kt-menu="true">
                                <div class="menu-item px-3">
                                    <div class="menu-content d-flex align-items-center px-3">
                                        <div class="symbol symbol-circle symbol-50px me-5">
                                            <span class="symbol-label bg-primary text-inverse-primary fw-bold fs-4">
                                                {{ auth()->user()->initials() }}
                                            </span>
                                        </div>
                                        <div class="d-flex flex-column">
                                            <div class="fw-bold d-flex align-items-center fs-5">{{ auth()->user()->shortName() }}</div>
                                            <span class="fw-semibold text-muted fs-7">{{ auth()->user()->email }}</span>
                                            <span class="fw-semibold text-muted fs-8 mt-1">{{ auth()->user()->client?->client_display ?? 'Usuario' }}</span>
                                        </div>
                                    </div>
                                </div>
                                <div class="separator my-2"></div>
                                <div class="menu-item px-5">
                                    <a href="{{ route('user.profile.show') }}" class="menu-link px-5">Mi perfil</a>
                                </div>
                                <div class="separator my-2"></div>
                                <div class="menu-item px-5">
                                    <form id="logout-form" action="{{ route('logout') }}" method="POST" style="display: none;">@csrf</form>
                                    <a href="#" class="menu-link px-5" onclick="event.preventDefault(); document.getElementById('logout-form').submit();">Cerrar sesión</a>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <!--end::Header-->
            <div class="app-wrapper flex-column flex-row-fluid" id="kt_app_wrapper">
                <!--begin::Sidebar-->
                <div id="kt_app_sidebar" class="app-sidebar flex-column" data-kt-drawer="true"
                    data-kt-drawer-name="app-sidebar" data-kt-drawer-activate="{default: true, lg: false}"
                    data-kt-drawer-overlay="true" data-kt-drawer-width="250px" data-kt-drawer-direction="start"
                    data-kt-drawer-toggle="#kt_app_sidebar_mobile_toggle">
                    <div class="app-sidebar-header d-flex flex-stack d-none d-lg-flex pt-8 pb-2" id="kt_app_sidebar_header">
                        <a href="{{ route('user.catalog') }}" class="app-sidebar-logo">
                            <img alt="Logo" src="{{ asset('custom-user/banner_horizontal_transp-Photoroom.png') }}" class="h-25px d-none d-sm-inline app-sidebar-logo-default theme-light-show" />
                            <img alt="Logo" src="{{ asset('custom-user/banner_horizontal_transp-Photoroom.png') }}" class="h-20px h-lg-25px theme-dark-show" />
                        </a>
                        <div id="kt_app_sidebar_toggle" class="app-sidebar-toggle btn btn-sm btn-icon bg-light btn-color-gray-700 btn-active-color-primary d-none d-lg-flex rotate"
                            data-kt-toggle="true" data-kt-toggle-state="active" data-kt-toggle-target="body" data-kt-toggle-name="app-sidebar-minimize">
                            <i class="ki-outline ki-text-align-right rotate-180 fs-1"></i>
                        </div>
                    </div>
                    <div class="app-sidebar-navs flex-column-fluid py-6" id="kt_app_sidebar_navs">
                        <div id="kt_app_sidebar_navs_wrappers" class="app-sidebar-wrapper hover-scroll-y my-2" data-kt-scroll="true"
                            data-kt-scroll-activate="true" data-kt-scroll-height="auto"
                            data-kt-scroll-dependencies="#kt_app_sidebar_header" data-kt-scroll-wrappers="#kt_app_sidebar_navs"
                            data-kt-scroll-offset="5px">
                            <div id="kt_app_sidebar_menu" data-kt-menu="true" data-kt-menu-expand="false"
                                class="app-sidebar-menu-primary menu menu-column menu-rounded menu-sub-indention menu-state-bullet-primary">

                                <div class="menu-item mb-2">
                                    <div class="menu-heading text-uppercase fs-7 fw-bold">Menú</div>
                                    <div class="app-sidebar-separator separator"></div>
                                </div>

                                <div class="menu-item">
                                    <a class="menu-link {{ request()->routeIs('user.catalog') ? 'active' : '' }}" href="{{ route('user.catalog') }}">
                                        <span class="menu-icon"><i class="ki-outline ki-book fs-2"></i></span>
                                        <span class="menu-title">Catálogo</span>
                                    </a>
                                </div>

                                <div class="menu-item">
                                    <a class="menu-link {{ request()->routeIs('user.profile.*') ? 'active' : '' }}" href="{{ route('user.profile.show') }}">
                                        <span class="menu-icon"><i class="ki-outline ki-user fs-2"></i></span>
                                        <span class="menu-title">Mi perfil</span>
                                    </a>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                <!--end::Sidebar-->
                <!--begin::Main-->
                <div class="app-main flex-column flex-row-fluid" id="kt_app_main">
                    <div class="d-flex flex-column flex-column-fluid">
                        <div id="kt_app_toolbar" class="app-toolbar pt-7 pt-lg-10">
                            <div id="kt_app_toolbar_container" class="app-container container-fluid d-flex align-items-stretch">
                                <div class="app-toolbar-wrapper d-flex flex-stack flex-wrap gap-4 w-100">
                                    <div class="page-title d-flex flex-column justify-content-center gap-1 me-3">
                                        <h1 class="page-heading d-flex flex-column justify-content-center text-dark fw-bold fs-3 m-0">
                                            @yield('title', 'Catálogo')
                                        </h1>
                                        <ul class="breadcrumb breadcrumb-separatorless fw-semibold fs-7 my-0">
                                            <li class="breadcrumb-item text-muted">
                                                <a href="{{ route('user.catalog') }}" class="text-muted text-hover-primary">Catálogo</a>
                                            </li>
                                            @unless (request()->routeIs('user.catalog'))
                                                <li class="breadcrumb-item"><span class="bullet bg-gray-400 w-5px h-2px"></span></li>
                                                <li class="breadcrumb-item text-muted">@yield('title')</li>
                                            @endunless
                                        </ul>
                                    </div>
                                    <div class="d-flex align-items-center gap-2 gap-lg-3">@yield('toolbar_actions')</div>
                                </div>
                            </div>
                        </div>
                        <div id="kt_app_content" class="app-content flex-column-fluid">
                            <div id="kt_app_content_container" class="app-container container-fluid">
                                @yield('content')
                            </div>
                        </div>
                    </div>
                    <div id="kt_app_footer" class="app-footer">
                        <div class="app-container container-fluid d-flex flex-column flex-md-row flex-center flex-md-stack py-3">
                            <div class="text-dark order-2 order-md-1">
                                <span class="text-muted fw-semibold me-1">{{ date('Y') }}&copy;</span>
                                <span class="text-gray-800">{{ config('app.name') }}</span>
                            </div>
                        </div>
                    </div>
                </div>
                <!--end:::Main-->
            </div>
        </div>
    </div>
    <script>var hostUrl = "{{ asset($assets) }}/";</script>
    <script src="{{ asset($assets . '/plugins/global/plugins.bundle.js') }}"></script>
    <script src="{{ asset($assets . '/js/scripts.bundle.js') }}"></script>
    @stack('scripts')
</body>
</html>
