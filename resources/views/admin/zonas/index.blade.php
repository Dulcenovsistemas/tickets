
@extends('layouts.app')

@section('content')

<div class="container-fluid px-4 py-4">

    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h2 class="fw-bold mb-1">Zonas</h2>
            <p class="text-muted mb-0">
                Administración de zonas y sucursales.
            </p>
        </div>

        <a href="{{ route('zonas.create') }}" class="btn btn-pink">
            <i class="bi bi-plus-lg me-2"></i>
            Nueva zona
        </a>
    </div>

    @if(session('success'))
        <div class="alert alert-success alert-dismissible fade show">
            {{ session('success') }}
            <button type="button" class="btn-close"
                    data-bs-dismiss="alert"></button>
        </div>
    @endif

    <div class="row g-3 mb-4">

        <div class="col-md-4">
            <div class="card dashboard-card">
                <div class="card-body">
                    <span class="text-muted">Total de zonas</span>
                    <h3 class="fw-bold mt-2">{{ $zonas->total() }}</h3>
                </div>
            </div>
        </div>

        <div class="col-md-4">
            <div class="card dashboard-card">
                <div class="card-body">
                    <span class="text-muted">Zonas activas</span>
                    <h3 class="fw-bold mt-2 text-success">
                        {{ \App\Models\Zona::where('activo', true)->count() }}
                    </h3>
                </div>
            </div>
        </div>

        <div class="col-md-4">
            <div class="card dashboard-card">
                <div class="card-body">
                    <span class="text-muted">Sucursales registradas</span>
                    <h3 class="fw-bold mt-2">
                        {{ \App\Models\Sucursal::count() }}
                    </h3>
                </div>
            </div>
        </div>

    </div>

    <div class="card dashboard-card">
        <div class="card-body">

            <div class="table-responsive">
                <table class="table align-middle">
                    <thead>
                        <tr>
                            <th>Zona</th>
                            <th>Descripción</th>
                            <th>Sucursales</th>
                            <th>Estado</th>
                            <th class="text-end">Acciones</th>
                        </tr>
                    </thead>

                    <tbody>
                        @forelse($zonas as $zona)
                            <tr>
                                <td class="fw-semibold">
                                    {{ $zona->nombre }}
                                </td>

                                <td>
                                    {{ $zona->descripcion ?: 'Sin descripción' }}
                                </td>

                                <td>
                                    <span class="badge bg-secondary">
                                        {{ $zona->sucursales_count }}
                                    </span>
                                </td>

                                <td>
                                    @if($zona->activo)
                                        <span class="badge bg-success">
                                            Activa
                                        </span>
                                    @else
                                        <span class="badge bg-danger">
                                            Inactiva
                                        </span>
                                    @endif
                                </td>

                                <td class="text-end">
                                    <a href="{{ route('zonas.edit', $zona) }}"
                                       class="btn btn-sm btn-outline-primary">
                                        <i class="bi bi-pencil"></i>
                                    </a>

                                    <form action="{{ route('zonas.estado', $zona) }}"
                                          method="POST"
                                          class="d-inline">
                                        @csrf
                                        @method('PATCH')

                                        <button type="submit"
                                                class="btn btn-sm btn-outline-secondary"
                                                title="Cambiar estado">
                                            <i class="bi bi-power"></i>
                                        </button>
                                    </form>

                                    <a href="{{ route('sucursales.index', ['zona_id' => $zona->id]) }}"
                                    class="btn btn-sm btn-outline-primary">
                                        <i class="bi bi-shop"></i> Sucursales
                                    </a>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="5" class="text-center py-5">
                                    <i class="bi bi-map fs-1 text-muted"></i>
                                    <p class="mt-2 mb-0">
                                        Todavía no hay zonas registradas.
                                    </p>
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            {{ $zonas->links() }}

        </div>
    </div>

</div>

@endsection
