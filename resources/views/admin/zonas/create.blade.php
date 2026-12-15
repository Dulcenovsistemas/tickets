
@extends('layouts.app')

@section('content')

<div class="container py-4">

    <div class="mb-4">
        <a href="{{ route('zonas.index') }}" class="text-decoration-none">
            <i class="bi bi-arrow-left"></i> Regresar a zonas
        </a>
        <h2 class="fw-bold mt-3">Nueva zona</h2>
        <p class="text-muted">Registra una nueva zona de operación.</p>
    </div>

    <div class="card dashboard-card">
        <div class="card-body p-4">

            <form action="{{ route('zonas.store') }}" method="POST">
                @csrf

                <div class="mb-3">
                    <label class="form-label">Nombre de la zona</label>

                    <input
                        type="text"
                        name="nombre"
                        class="form-control @error('nombre') is-invalid @enderror"
                        value="{{ old('nombre') }}"
                        placeholder="Ej. Zona Norte"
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
                        class="form-control @error('descripcion') is-invalid @enderror"
                        rows="4"
                        placeholder="Descripción de la zona..."
                    >{{ old('descripcion') }}</textarea>

                    @error('descripcion')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                <div class="d-flex justify-content-end gap-2">
                    <a href="{{ route('zonas.index') }}"
                       class="btn btn-outline-secondary">
                        Cancelar
                    </a>

                    <button type="submit" class="btn btn-pink">
                        <i class="bi bi-save me-2"></i>
                        Guardar zona
                    </button>
                </div>

            </form>

        </div>
    </div>

</div>

@endsection
