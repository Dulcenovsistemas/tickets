
@extends('layouts.app')

@section('content')

<div class="container-fluid px-4 py-4">

    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h2 class="fw-bold mb-1">Categorías de manuales</h2>
            <p class="text-muted mb-0">
                Organiza los documentos y manuales del sistema.
            </p>
        </div>

        <button class="btn btn-pink"
                data-bs-toggle="modal"
                data-bs-target="#modalCategoria">
            <i class="bi bi-plus-lg me-2"></i>
            Nueva categoría
        </button>
    </div>

    @if(session('success'))
        <div class="alert alert-success alert-dismissible fade show">
            {{ session('success') }}
            <button type="button" class="btn-close"
                    data-bs-dismiss="alert"></button>
        </div>
    @endif

    @if($errors->any())
        <div class="alert alert-danger">
            <ul class="mb-0">
                @foreach($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <div class="row g-3 mb-4">

        <div class="col-md-4">
            <div class="card dashboard-card">
                <div class="card-body">
                    <span class="text-muted">Total de categorías</span>
                    <h3 class="fw-bold mt-2">{{ $categorias->count() }}</h3>
                </div>
            </div>
        </div>

        <div class="col-md-4">
            <div class="card dashboard-card">
                <div class="card-body">
                    <span class="text-muted">Categorías activas</span>
                    <h3 class="fw-bold mt-2 text-success">
                        {{ $categorias->where('activo', true)->count() }}
                    </h3>
                </div>
            </div>
        </div>

        <div class="col-md-4">
            <div class="card dashboard-card">
                <div class="card-body">
                    <span class="text-muted">Manuales registrados</span>
                    <h3 class="fw-bold mt-2">
                        {{ $categorias->sum('manuales_count') }}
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
                            <th>Categoría</th>
                            <th>Descripción</th>
                            <th>Manuales</th>
                            <th>Estado</th>
                            <th class="text-end">Acciones</th>
                        </tr>
                    </thead>

                    <tbody>

                        @forelse($categorias as $categoria)

                            <tr>
                                <td class="fw-semibold">
                                    <i class="bi bi-folder2-open me-2 text-muted"></i>
                                    {{ $categoria->nombre }}
                                </td>

                                <td>
                                    {{ $categoria->descripcion ?: 'Sin descripción' }}
                                </td>

                                <td>
                                    <span class="badge bg-secondary">
                                        {{ $categoria->manuales_count }}
                                    </span>
                                </td>

                                <td>
                                    @if($categoria->activo)
                                        <span class="badge bg-success">Activa</span>
                                    @else
                                        <span class="badge bg-danger">Inactiva</span>
                                    @endif
                                </td>

                                <td class="text-end">

                                    <button class="btn btn-sm btn-outline-primary"
                                            data-bs-toggle="modal"
                                            data-bs-target="#editarCategoria{{ $categoria->id }}">
                                        <i class="bi bi-pencil"></i>
                                    </button>

                                    <form action="{{ route('manuales.categorias.toggle', $categoria) }}"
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

                                </td>
                            </tr>

                        @empty

                            <tr>
                                <td colspan="5" class="text-center py-5">
                                    <i class="bi bi-folder2 fs-1 text-muted"></i>
                                    <p class="mt-2 mb-0">
                                        Todavía no hay categorías registradas.
                                    </p>
                                </td>
                            </tr>

                        @endforelse

                    </tbody>
                </table>
            </div>

        </div>
    </div>

</div>


                        
                    @foreach($categorias as $categoria)
                        <!-- Modal editar categoría -->
                            <div class="modal fade"
                                 id="editarCategoria{{ $categoria->id }}"
                                 tabindex="-1">

                                <div class="modal-dialog">
                                    <div class="modal-content">

                                        <form action="{{ route('manuales.categorias.update', $categoria) }}"
                                              method="POST">
                                            @csrf
                                            @method('PUT')

                                            <div class="modal-header">
                                                <h5 class="modal-title">
                                                    Editar categoría
                                                </h5>
                                                <button type="button"
                                                        class="btn-close"
                                                        data-bs-dismiss="modal"></button>
                                            </div>

                                            <div class="modal-body">

                                                <div class="mb-3">
                                                    <label class="form-label">
                                                        Nombre
                                                    </label>

                                                    <input type="text"
                                                           name="nombre"
                                                           class="form-control"
                                                           value="{{ $categoria->nombre }}"
                                                           required>
                                                </div>

                                                <div class="mb-3">
                                                    <label class="form-label">
                                                        Descripción
                                                    </label>

                                                    <textarea name="descripcion"
                                                              class="form-control"
                                                              rows="3">{{ $categoria->descripcion }}</textarea>
                                                </div>

                                            </div>

                                            <div class="modal-footer">
                                                <button type="button"
                                                        class="btn btn-secondary"
                                                        data-bs-dismiss="modal">
                                                    Cancelar
                                                </button>

                                                <button type="submit"
                                                        class="btn btn-pink">
                                                    Guardar cambios
                                                </button>
                                            </div>

                                        </form>

                                    </div>
                                </div>
                            </div>

                        @endforeach

<!-- Modal nueva categoría -->
<div class="modal fade" id="modalCategoria" tabindex="-1">

    <div class="modal-dialog">
        <div class="modal-content">

            <form action="{{ route('manuales.categorias.store') }}"
                  method="POST">

                @csrf

                <div class="modal-header">
                    <h5 class="modal-title">Nueva categoría</h5>

                    <button type="button"
                            class="btn-close"
                            data-bs-dismiss="modal"></button>
                </div>

                <div class="modal-body">

                    <div class="mb-3">
                        <label class="form-label">Nombre</label>

                        <input type="text"
                               name="nombre"
                               class="form-control"
                               placeholder="Ej. Operaciones"
                               required>
                    </div>

                    <div class="mb-3">
                        <label class="form-label">Descripción</label>

                        <textarea name="descripcion"
                                  class="form-control"
                                  rows="3"
                                  placeholder="Descripción de la categoría">
                        </textarea>
                    </div>

                </div>

                <div class="modal-footer">

                    <button type="button"
                            class="btn btn-secondary"
                            data-bs-dismiss="modal">
                        Cancelar
                    </button>

                    <button type="submit" class="btn btn-pink">
                        Guardar categoría
                    </button>

                </div>

            </form>

        </div>
    </div>
</div>

@endsection
