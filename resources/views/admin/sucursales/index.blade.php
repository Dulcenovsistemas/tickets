
@extends('layouts.app')

@section('content')
<div class="container-fluid px-4">

    {{-- Encabezado --}}
    <div class="d-flex flex-wrap justify-content-between align-items-center mb-4">
        <div>
            <h2 class="fw-bold mb-1">Sucursales</h2>
            <p class="text-muted mb-0">
                Administración de sucursales registradas en el sistema.
            </p>
        </div>

        <a href="{{ route('sucursales.create') }}" class="btn btn-pink">
            <i class="bi bi-plus-lg me-1"></i>
            Nueva sucursal
        </a>
    </div>

    {{-- Mensajes --}}
    @if(session('success'))
        <div class="alert alert-success alert-dismissible fade show">
            {{ session('success') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    @endif

    {{-- Resumen --}}
    <div class="row g-3 mb-4">

        <div class="col-md-4">
            <div class="card dashboard-card h-100">
                <div class="card-body d-flex align-items-center">
                    <div class="dashboard-icon me-3">
                        <i class="bi bi-shop"></i>
                    </div>
                    <div>
                        <p class="text-muted mb-1">Total de sucursales</p>
                        <h3 class="fw-bold mb-0">
                            {{ $sucursales->total() }}
                        </h3>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-md-4">
            <div class="card dashboard-card h-100">
                <div class="card-body d-flex align-items-center">
                    <div class="dashboard-icon me-3">
                        <i class="bi bi-check-circle"></i>
                    </div>
                    <div>
                        <p class="text-muted mb-1">Sucursales activas</p>
                        <h3 class="fw-bold mb-0">
                            {{ \App\Models\Sucursal::where('activo', true)->count() }}
                        </h3>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-md-4">
            <div class="card dashboard-card h-100">
                <div class="card-body d-flex align-items-center">
                    <div class="dashboard-icon me-3">
                        <i class="bi bi-geo-alt"></i>
                    </div>
                    <div>
                        <p class="text-muted mb-1">Zonas registradas</p>
                        <h3 class="fw-bold mb-0">
                            {{ $zonas->count() }}
                        </h3>
                    </div>
                </div>
            </div>
        </div>

    </div>

    {{-- Filtros --}}
    <div class="card dashboard-card mb-4">
        <div class="card-body">

            <form action="{{ route('sucursales.index') }}" method="GET">
                <div class="row align-items-end g-3">

                    <div class="col-md-5">
                        <label class="form-label fw-semibold">Filtrar por zona</label>

                        <select name="zona_id" class="form-select">
                            <option value="">Todas las zonas</option>

                            @foreach($zonas as $zona)
                                <option value="{{ $zona->id }}"
                                    {{ request('zona_id') == $zona->id ? 'selected' : '' }}>
                                    {{ $zona->nombre }}
                                </option>
                            @endforeach
                        </select>
                    </div>

                    <div class="col-md-3">
                        <button type="submit" class="btn btn-dark w-100">
                            <i class="bi bi-funnel me-1"></i>
                            Filtrar
                        </button>
                    </div>

                    <div class="col-md-3">
                        <a href="{{ route('sucursales.index') }}"
                           class="btn btn-outline-secondary w-100">
                            <i class="bi bi-arrow-counterclockwise me-1"></i>
                            Limpiar filtros
                        </a>
                    </div>

                </div>
            </form>

        </div>
    </div>

    {{-- Tabla --}}
    <div class="card dashboard-card">

        <div class="card-header bg-white py-3">
            <h5 class="fw-bold mb-0">Listado de sucursales</h5>
        </div>

        <div class="card-body p-0">

            <div class="table-responsive">
                <table class="table table-hover align-middle mb-0">

                    <thead class="table-light">
                        <tr>
                            <th class="ps-4">Código</th>
                            <th>Sucursal</th>
                            <th>Zona</th>
                            <th>Teléfono</th>
                            <th>Estado</th>
                            <th class="text-center">Acciones</th>
                        </tr>
                    </thead>

                    <tbody>

                        @forelse($sucursales as $sucursal)
                            <tr>
                                <td class="ps-4 fw-semibold">
                                    {{ $sucursal->codigo }}
                                </td>

                                <td>
                                    <div class="fw-semibold">
                                        {{ $sucursal->nombre }}
                                    </div>
                                    <small class="text-muted">
                                        {{ $sucursal->direccion ?: 'Sin dirección registrada' }}
                                    </small>
                                </td>

                                <td>
                                    {{ $sucursal->zona->nombre ?? 'Sin zona' }}
                                </td>

                                <td>
                                    {{ $sucursal->telefono ?: '—' }}
                                </td>

                                <td>
                                    @if($sucursal->activo)
                                        <span class="badge bg-success-subtle text-success">
                                            Activa
                                        </span>
                                    @else
                                        <span class="badge bg-secondary-subtle text-secondary">
                                            Inactiva
                                        </span>
                                    @endif
                                </td>

                                <td class="text-center">
                                    <div class="d-flex justify-content-center gap-2">

                                        <a href="{{ route('sucursales.edit', $sucursal) }}"
                                           class="btn btn-sm btn-outline-primary"
                                           title="Editar">
                                            <i class="bi bi-pencil"></i>
                                        </a>

                                        <form action="{{ route('sucursales.estado', $sucursal) }}"
                                              method="POST">
                                            @csrf
                                            @method('PATCH')

                                            <button type="submit"
                                                class="btn btn-sm {{ $sucursal->activo ? 'btn-outline-danger' : 'btn-outline-success' }}"
                                                title="{{ $sucursal->activo ? 'Desactivar' : 'Activar' }}"
                                                onclick="return confirm('¿Deseas cambiar el estado de esta sucursal?')">

                                                <i class="bi {{ $sucursal->activo ? 'bi-toggle-on' : 'bi-toggle-off' }}"></i>
                                            </button>
                                        </form>

                                    </div>
                                </td>
                            </tr>

                        @empty
                            <tr>
                                <td colspan="6" class="text-center py-5">
                                    <i class="bi bi-shop fs-1 text-muted"></i>
                                    <p class="text-muted mt-2 mb-0">
                                        No hay sucursales registradas.
                                    </p>
                                </td>
                            </tr>
                        @endforelse

                    </tbody>

                </table>
            </div>

        </div>

        {{-- Paginación --}}
        @if($sucursales->hasPages())
            <div class="card-footer bg-white">
                <div class="d-flex justify-content-between align-items-center flex-wrap gap-2">
                    <small class="text-muted">
                        Mostrando {{ $sucursales->firstItem() }}
                        a {{ $sucursales->lastItem() }}
                        de {{ $sucursales->total() }} sucursales
                    </small>

                    {{ $sucursales->links() }}
                </div>
            </div>
        @endif

    </div>

</div>
@endsection

