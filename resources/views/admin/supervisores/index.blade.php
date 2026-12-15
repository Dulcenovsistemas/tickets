
@extends('layouts.app')

@section('content')
<div class="container-fluid px-4">

    {{-- Encabezado --}}
    <div class="d-flex flex-wrap justify-content-between align-items-center mb-4">
        <div>
            <h2 class="fw-bold mb-1">Supervisores</h2>
            <p class="text-muted mb-0">
                Administración de supervisores y zonas asignadas.
            </p>
        </div>

        <a href="{{ route('supervisores.create') }}" class="btn btn-pink">
            <i class="bi bi-plus-lg me-1"></i>
            Nuevo supervisor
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

        <div class="col-md-6">
            <div class="card dashboard-card h-100">
                <div class="card-body d-flex align-items-center">
                    <div class="dashboard-icon me-3">
                        <i class="bi bi-people"></i>
                    </div>
                    <div>
                        <p class="text-muted mb-1">Total de supervisores</p>
                        <h3 class="fw-bold mb-0">
                            {{ $supervisores->total() }}
                        </h3>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-md-6">
            <div class="card dashboard-card h-100">
                <div class="card-body d-flex align-items-center">
                    <div class="dashboard-icon me-3">
                        <i class="bi bi-geo-alt"></i>
                    </div>
                    <div>
                        <p class="text-muted mb-1">Zonas activas</p>
                        <h3 class="fw-bold mb-0">
                            {{ $totalZonas }}
                        </h3>
                    </div>
                </div>
            </div>
        </div>

    </div>

    {{-- Tabla --}}
    <div class="card dashboard-card">

        <div class="card-header bg-white py-3">
            <h5 class="fw-bold mb-0">Listado de supervisores</h5>
        </div>

        <div class="card-body p-0">

            <div class="table-responsive">
                <table class="table table-hover align-middle mb-0">

                    <thead class="table-light">
                        <tr>
                            <th class="ps-4">Supervisor</th>
                            <th>Correo electrónico</th>
                            <th>Zonas asignadas</th>
                            <th class="text-center">Total de zonas</th>
                            <th class="text-center">Acciones</th>
                        </tr>
                    </thead>

                    <tbody>

                        @forelse($supervisores as $supervisor)
                            <tr>
                                <td class="ps-4">
                                    <div class="d-flex align-items-center">
                                        <div class="dashboard-icon me-3">
                                            <i class="bi bi-person"></i>
                                        </div>
                                        <div class="fw-semibold">
                                            {{ $supervisor->name }}
                                        </div>
                                    </div>
                                </td>

                                <td>
                                    {{ $supervisor->email }}
                                </td>

                                <td>
                                    @forelse($supervisor->zonasSupervisadas as $zona)
                                        <span class="badge bg-primary-subtle text-primary mb-1">
                                            {{ $zona->nombre }}
                                        </span>
                                    @empty
                                        <span class="text-muted">
                                            Sin zonas asignadas
                                        </span>
                                    @endforelse
                                </td>

                                <td class="text-center">
                                    <span class="badge bg-secondary-subtle text-secondary">
                                        {{ $supervisor->zonasSupervisadas->count() }}
                                    </span>
                                </td>

                                <td class="text-center">
                                    <a href="{{ route('supervisores.edit', ['supervisor' => $supervisor->id]) }}"
                                       class="btn btn-sm btn-outline-primary"
                                       title="Editar supervisor">
                                        <i class="bi bi-pencil"></i>
                                    </a>
                                </td>
                            </tr>

                        @empty
                            <tr>
                                <td colspan="5" class="text-center py-5">
                                    <i class="bi bi-people fs-1 text-muted"></i>
                                    <p class="text-muted mt-2 mb-0">
                                        No hay supervisores registrados.
                                    </p>
                                </td>
                            </tr>
                        @endforelse

                    </tbody>

                </table>
            </div>

        </div>

        {{-- Paginación --}}
        @if($supervisores->hasPages())
            <div class="card-footer bg-white">
                <div class="d-flex justify-content-between align-items-center flex-wrap gap-2">
                    <small class="text-muted">
                        Mostrando {{ $supervisores->firstItem() }}
                        a {{ $supervisores->lastItem() }}
                        de {{ $supervisores->total() }} supervisores
                    </small>

                    {{ $supervisores->links() }}
                </div>
            </div>
        @endif

    </div>

</div>
@endsection
