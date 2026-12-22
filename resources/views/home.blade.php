
@extends('layouts.app')

@section('content')

<div class="container-fluid px-4 py-4">

    {{-- Encabezado --}}
    <div class="mb-4">
        <h2 class="fw-bold">Panel de control</h2>
        <p class="text-muted mb-0">
            Bienvenido, {{ Auth::user()->name }}.
            Aquí puedes administrar el sistema de tickets.
        </p>
    </div>

    {{-- Indicadores --}}
    <div class="row g-3 mb-4">

        <div class="col-md-3">
            <div class="card dashboard-card">
                <div class="card-body">
                    <div class="d-flex justify-content-between">
                        <div>
                            <span class="text-muted">Zonas registradas</span>
                            <h2 class="fw-bold mt-2">
                                {{ $totalZonas }}
                            </h2>
                        </div>
                        <i class="bi bi-map dashboard-icon"></i>
                    </div>
                    <small class="text-success">
                        {{ $zonasActivas }} zonas activas
                    </small>
                </div>
            </div>
        </div>

        <div class="col-md-3">
            <div class="card dashboard-card">
                <div class="card-body">
                    <div class="d-flex justify-content-between">
                        <div>
                            <span class="text-muted">Sucursales</span>
                            <h2 class="fw-bold mt-2">
                                {{ $totalSucursales }}
                            </h2>
                        </div>
                        <i class="bi bi-shop dashboard-icon"></i>
                    </div>
                    <small class="text-success">
                        {{ $sucursalesActivas }} sucursales activas
                    </small>
                </div>
            </div>
        </div>

        <div class="col-md-3">
            <div class="card dashboard-card">
                <div class="card-body">
                    <div class="d-flex justify-content-between">
                        <div>
                            <span class="text-muted">Tickets registrados</span>
                            <h2 class="fw-bold mt-2">0</h2>
                        </div>
                        <i class="bi bi-ticket-perforated dashboard-icon"></i>
                    </div>
                    <small class="text-muted">Próximamente</small>
                </div>
            </div>
        </div>

        <div class="col-md-3">
            <div class="card dashboard-card">
                <div class="card-body">
                    <div class="d-flex justify-content-between">
                        <div>
                            <span class="text-muted">Pendientes</span>
                            <h2 class="fw-bold mt-2">0</h2>
                        </div>
                        <i class="bi bi-clock-history dashboard-icon"></i>
                    </div>
                    <small class="text-muted">Próximamente</small>
                </div>
            </div>
        </div>

    </div>

    {{-- Módulos --}}
    <h5 class="fw-bold mb-3">Administración</h5>

    <div class="row g-3">

        @role('admin')

        <div class="col-md-4">
            <a href="{{ route('zonas.index') }}"
               class="module-card">

                <div class="module-icon">
                    <i class="bi bi-map"></i>
                </div>

                <h5>Zonas</h5>

                <p>
                    Administra las zonas de operación y sus sucursales.
                </p>

                <span>Administrar <i class="bi bi-arrow-right"></i></span>
            </a>
        </div>

        @endrole

        <div class="col-md-4">
            <a href="{{ route('sucursales.index') }}"
            class="module-card">
                    <div class="module-icon">
                        <i class="bi bi-shop"></i>
                    </div>

                    <h5>Sucursales</h5>

                    <p>
                        Consulta y administra las sucursales registradas.
                    </p>

                    <span>Administrar <i class="bi bi-arrow-right"></i></span>
            </a>
        </div>

        <div class="col-md-4">
            <div class="module-card module-disabled">
                <div class="module-icon">
                    <i class="bi bi-people"></i>
                </div>

                <h5>Usuarios</h5>

                <p>
                    Administra usuarios, roles y permisos.
                </p>

                <span>Próximamente</span>
            </div>
        </div>

        <div class="col-md-4">
            <a href="{{ route('tickets.index') }}"
            class="module-card">
                <div class="module-icon">
                    <i class="bi bi-ticket-perforated"></i>
                </div>

                <h5>Tickets</h5>

                <p>
                    Consulta y da seguimiento a los reportes.
                </p>

                <span>Administrar <i class="bi bi-arrow-right"></i></span>
            </a>
        </div>

        <div class="col-md-4">
            <a href="{{ route('manuales.index') }}"
            class="module-card">
                <div class="module-icon">
                    <i class="bi bi-receipt"></i>
                </div>

                <h5>Manuales</h5>

                <p>
                    Consulta e ingreso de documentos 
                </p>

                <span>Administrar <i class="bi bi-arrow-right"></i></span>
            </a>
        </div>

    </div>

</div>

@endsection
