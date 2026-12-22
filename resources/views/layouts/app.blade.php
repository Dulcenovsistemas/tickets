
<!doctype html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>{{ config('app.name', 'Sistema de Tickets') }}</title>

    <link rel="dns-prefetch" href="//fonts.bunny.net">
    <link href="https://fonts.bunny.net/css?family=Nunito" rel="stylesheet">

    @vite(['resources/sass/app.scss', 'resources/js/app.js'])
</head>
<body>

<div id="app">

    @auth

    <div class="d-flex min-vh-100">

        {{-- Menú lateral --}}
        <aside class="bg-dark text-white p-3" style="width: 250px; flex-shrink: 0;">

            <div class="mb-4 pb-3 border-bottom border-secondary">
                <h5 class="fw-bold mb-1">
                    <i class="bi bi-ticket-perforated me-2"></i>
                    Sistema Tickets
                </h5>
                <small class="text-white-50">Panel de gestión</small>
            </div>

            {{-- Usuario --}}
            <div class="mb-4">
                <div class="fw-semibold">
                    {{ Auth::user()->name }}
                </div>
                <small class="text-white-50">
                    {{ Auth::user()->getRoleNames()->implode(', ') }}
                </small>
            </div>

            {{-- Navegación --}}
            <nav class="nav flex-column gap-1">

                <a href="{{ route('home') }}"
                   class="nav-link text-white rounded {{ request()->routeIs('home') ? 'bg-secondary' : '' }}">
                    <i class="bi bi-house-door me-2"></i>
                    Panel principal
                </a>

                @role('admin')

                    <div class="text-uppercase text-white-50 small fw-bold mt-4 mb-2">
                        Administración
                    </div>

                    <a href="{{ route('zonas.index') }}"
                       class="nav-link text-white rounded {{ request()->routeIs('zonas.*') ? 'bg-secondary' : '' }}">
                        <i class="bi bi-geo-alt me-2"></i>
                        Zonas
                    </a>

                    <a href="{{ route('sucursales.index') }}"
                       class="nav-link text-white rounded {{ request()->routeIs('sucursales.*') ? 'bg-secondary' : '' }}">
                        <i class="bi bi-shop me-2"></i>
                        Sucursales
                    </a>

                    <a href="{{ route('supervisores.index') }}"
                       class="nav-link text-white rounded {{ request()->routeIs('supervisores.*') ? 'bg-secondary' : '' }}">
                        <i class="bi bi-people me-2"></i>
                        Supervisores
                    </a>

                    <a href="{{ route('usuarios-sucursal.index') }}"
                    class="nav-link text-white rounded {{ request()->routeIs('usuarios-sucursal.*') ? 'bg-secondary' : '' }}">
                        <i class="bi bi-person-workspace me-2"></i>
                        Usuarios de sucursal
                    </a>

                    <a href="{{ route('tickets.index') }}"
                    class="nav-link text-white rounded {{ request()->routeIs('usuarios-sucursal.*') ? 'bg-secondary' : '' }}">
                        <i class="bi bi-journal-text me-2"></i>
                        Tickets
                    </a>

                    <a href="{{ route('manuales.index') }}"
                    class="nav-link text-white rounded {{ request()->routeIs('usuarios-sucursal.*') ? 'bg-secondary' : '' }}">
                        <i class="bi bi-book me-2"></i>
                        Manuales
                    </a>

                @endrole

                <div class="text-uppercase text-white-50 small fw-bold mt-4 mb-2">
                    Gestión
                </div>

                {{-- Aquí agregaremos el acceso a tickets --}}

            </nav>

            {{-- Cerrar sesión --}}
            <div class="mt-auto pt-4">
                <form action="{{ route('logout') }}" method="POST">
                    @csrf

                    <button type="submit" class="btn btn-outline-light w-100">
                        <i class="bi bi-box-arrow-right me-2"></i>
                        Cerrar sesión
                    </button>
                </form>
            </div>

        </aside>

        {{-- Contenido principal --}}
        <div class="flex-grow-1 bg-light">

            <main class="py-4">
                @yield('content')
            </main>

        </div>

    </div>

    @else

        <main>
            @yield('content')
        </main>

    @endauth

</div>

</body>
</html>
