
@extends('layouts.app')

@section('content')

<div class="container-fluid px-4 py-4">

    {{-- Encabezado --}}
    <div class="d-flex flex-wrap justify-content-between align-items-center mb-4">

        <div>
            <h2 class="fw-bold mb-1">
                <i class="bi bi-person-badge-fill me-2"></i>
                Gestores de manuales
            </h2>

            <p class="text-muted mb-0">
                Administra los usuarios que tienen acceso a la biblioteca.
            </p>
        </div>

        <a href="{{ route('gestores-manuales.create') }}"
           class="btn btn-pink mt-3 mt-md-0">
            <i class="bi bi-plus-lg me-1"></i>
            Nuevo gestor
        </a>

    </div>

    {{-- Mensaje de éxito --}}
    @if(session('success'))
        <div class="alert alert-success alert-dismissible fade show">
            {{ session('success') }}

            <button type="button"
                    class="btn-close"
                    data-bs-dismiss="alert"></button>
        </div>
    @endif

    {{-- Errores --}}
    @if($errors->any())
        <div class="alert alert-danger">
            <ul class="mb-0">
                @foreach($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    {{-- Resumen --}}
    <div class="row g-3 mb-4">

        <div class="col-md-4">
            <div class="card dashboard-card">
                <div class="card-body">
                    <span class="text-muted">Gestores registrados</span>

                    <h3 class="fw-bold mt-2">
                        {{ $gestores->total() }}
                    </h3>
                </div>
            </div>
        </div>

        <div class="col-md-4">
            <div class="card dashboard-card">
                <div class="card-body">
                    <span class="text-muted">Rol asignado</span>

                    <h5 class="fw-bold mt-3 text-primary">
                        Gestor de manuales
                    </h5>
                </div>
            </div>
        </div>

        <div class="col-md-4">
            <div class="card dashboard-card">
                <div class="card-body">
                    <span class="text-muted">Acceso</span>

                    <h5 class="fw-bold mt-3 text-success">
                        Administración de biblioteca
                    </h5>
                </div>
            </div>
        </div>

    </div>

    {{-- Tabla --}}
    <div class="card dashboard-card">
        <div class="card-body">

            <div class="table-responsive">

                <table class="table align-middle">

                    <thead>
                        <tr>
                            <th>Usuario</th>
                            <th>Correo electrónico</th>
                            <th>Rol</th>
                            <th class="text-end">Acciones</th>
                        </tr>
                    </thead>

                    <tbody>

                        @forelse($gestores as $gestor)

                            <tr>

                                <td>
                                    <div class="d-flex align-items-center gap-2">

                                        <div class="rounded-circle bg-light p-2">
                                            <i class="bi bi-person-fill text-secondary"></i>
                                        </div>

                                        <span class="fw-semibold">
                                            {{ $gestor->name }}
                                        </span>

                                    </div>
                                </td>

                                <td>
                                    {{ $gestor->email }}
                                </td>

                                <td>
                                    <span class="badge bg-primary">
                                        Gestor de manuales
                                    </span>
                                </td>

                                <td class="text-end">

                                    <a href="{{ route('gestores-manuales.edit', $gestor) }}"
                                       class="btn btn-sm btn-outline-primary"
                                       title="Editar usuario">

                                        <i class="bi bi-pencil"></i>

                                    </a>

                                </td>

                            </tr>

                        @empty

                            <tr>
                                <td colspan="4" class="text-center py-5">

                                    <i class="bi bi-people fs-1 text-muted"></i>

                                    <h5 class="fw-bold mt-3">
                                        No hay gestores registrados
                                    </h5>

                                    <p class="text-muted mb-0">
                                        Registra el primer gestor de manuales.
                                    </p>

                                </td>
                            </tr>

                        @endforelse

                    </tbody>

                </table>

            </div>

            {{-- Paginación --}}
            <div class="mt-3">
                {{ $gestores->links() }}
            </div>

        </div>
    </div>

</div>

@endsection
