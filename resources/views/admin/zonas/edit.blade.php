
@extends('layouts.app')

@section('content')

<div class="container py-4">

    <div class="mb-4">
        <a href="{{ route('zonas.index') }}" class="text-decoration-none">
            <i class="bi bi-arrow-left"></i> Regresar a zonas
        </a>

        <h2 class="fw-bold mt-3">Editar zona</h2>
        <p class="text-muted">Modifica la información de la zona.</p>
    </div>

    <div class="card dashboard-card">
        <div class="card-body p-4">

            <form action="{{ route('zonas.update', $zona) }}" method="POST">
                @csrf
                @method('PUT')

                <div class="mb-3">
                    <label class="form-label">Nombre de la zona</label>

                    <input
                        type="text"
                        name="nombre"
                        class="form-control @error('nombre') is-invalid @enderror"
                        value="{{ old('nombre', $zona->nombre) }}"
                        required
                    >

                    @error('nombre')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                <div class="mb-4">
                    <label class="form-label">Descripción</label>

                    <textarea
                        name="descripcion"
                        class="form-control"
                        rows="4"
                    >{{ old('descripcion', $zona->descripcion) }}</textarea>
                </div>

                <div class="d-flex justify-content-end gap-2">
                    <a href="{{ route('zonas.index') }}"
                       class="btn btn-outline-secondary">
                        Cancelar
                    </a>

                    <button type="submit" class="btn btn-pink">
                        <i class="bi bi-save me-2"></i>
                        Actualizar zona
                    </button>
                </div>

            </form>

        </div>
    </div>

</div>

@endsection
