<!DOCTYPE html>
<html lang="es">

<head>
    <meta charset="utf-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1" />
    <meta name="csrf-token" content="{{ csrf_token() }}" />
    <title>@yield('title', 'Panel de administración') · {{ config('app.name') }}</title>

    @php $assets = trim(config('newlogin.assets_path', 'v22'), '/'); @endphp
    <link rel="stylesheet" href="https://fonts.googleapis.com/css?family=Poppins:300,400,500,600,700" />
    <link href="{{ asset($assets . '/plugins/global/plugins.bundle.css') }}" rel="stylesheet" type="text/css" />
    <link href="{{ asset($assets . '/css/style.bundle.css') }}" rel="stylesheet" type="text/css" />
    @stack('styles')
</head>

<body id="kt_body" class="bg-light">
    {{-- Si ya tienes tu layout de Metronic para el panel, reemplaza este archivo por el tuyo
         conservando @yield('content'), @include('admin.partials.flash') y @stack('scripts'). --}}

    <!--begin::Header-->
    <header class="bg-white border-bottom">
        <div class="container d-flex flex-wrap align-items-center justify-content-between py-4 gap-4">
            <div class="d-flex align-items-center gap-6">
                <a href="{{ route('admin.dashboard') }}" class="fw-bolder fs-3 text-dark text-hover-primary">
                    {{ config('app.name') }}
                </a>
                <nav class="nav nav-pills gap-2">
                    <a class="nav-link btn btn-sm btn-active-light-primary {{ request()->routeIs('admin.dashboard') ? 'active' : '' }}"
                        href="{{ route('admin.dashboard') }}">Inicio</a>
                    <a class="nav-link btn btn-sm btn-active-light-primary {{ request()->routeIs('admin.requests.*') ? 'active' : '' }}"
                        href="{{ route('admin.requests.index') }}">Solicitudes</a>
                    <a class="nav-link btn btn-sm btn-active-light-primary {{ request()->routeIs('admin.users.*') ? 'active' : '' }}"
                        href="{{ route('admin.users.index') }}">Usuarios</a>
                </nav>
            </div>

            <div class="d-flex align-items-center gap-4">
                <span class="text-gray-700 fw-semibold fs-6">{{ auth()->user()->full_name }}</span>
                <form method="POST" action="{{ route('logout') }}">
                    @csrf
                    <button type="submit" class="btn btn-sm btn-light-danger">Cerrar sesión</button>
                </form>
            </div>
        </div>
    </header>
    <!--end::Header-->

    <main class="container py-10">
        @include('admin.partials.flash')
        @yield('content')
    </main>

    <script src="{{ asset($assets . '/plugins/global/plugins.bundle.js') }}"></script>
    <script src="{{ asset($assets . '/js/scripts.bundle.js') }}"></script>
    <script>
        // Confirmación para formularios con data-confirm="mensaje"
        document.addEventListener('submit', function(e) {
            const msg = e.target.dataset.confirm;
            if (msg && !window.confirm(msg)) {
                e.preventDefault();
            }
        });
    </script>
    @stack('scripts')
</body>

</html>
