
@extends('layouts.app')

@section('content')
<div class="container-fluid px-4">

    {{-- Encabezado --}}
    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h2 class="fw-bold mb-1">Nueva sucursal</h2>
            <p class="text-muted mb-0">
                Registra una nueva sucursal en el sistema.
            </p>
        </div>

        <a href="{{ route('sucursales.index') }}" class="btn btn-outline-secondary">
            <i class="bi bi-arrow-left me-1"></i>
            Regresar
        </a>
    </div>

    <div class="row justify-content-center">
        <div class="col-lg-8">

            <div class="card dashboard-card">

                <div class="card-header bg-white py-3">
                    <h5 class="fw-bold mb-0">
                        <i class="bi bi-shop me-2"></i>
                        Datos de la sucursal
                    </h5>
                </div>

                <div class="card-body p-4">

                    <form action="{{ route('sucursales.store') }}" method="POST">
                        @csrf

                        <div class="row g-3">

                            {{-- Zona --}}
                            <div class="col-md-12">
                                <label for="zona_id" class="form-label fw-semibold">
                                    Zona <span class="text-danger">*</span>
                                </label>

                                <select name="zona_id"
                                        id="zona_id"
                                        class="form-select @error('zona_id') is-invalid @enderror"
                                        required>

                                    <option value="">Selecciona una zona</option>

                                    @foreach($zonas as $zona)
                                        <option value="{{ $zona->id }}"
                                            {{ old('zona_id', request('zona_id')) == $zona->id ? 'selected' : '' }}>
                                            {{ $zona->nombre }}
                                        </option>
                                    @endforeach

                                </select>

                                @error('zona_id')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                            {{-- Nombre --}}
                            <div class="col-md-8">
                                <label for="nombre" class="form-label fw-semibold">
                                    Nombre de la sucursal <span class="text-danger">*</span>
                                </label>

                                <input type="text"
                                       name="nombre"
                                       id="nombre"
                                       class="form-control @error('nombre') is-invalid @enderror"
                                       value="{{ old('nombre') }}"
                                       placeholder="Ej. Sucursal Centro"
                                       required>

                                @error('nombre')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                            {{-- Código --}}
                            <div class="col-md-4">
                                <label for="codigo" class="form-label fw-semibold">
                                    Código <span class="text-danger">*</span>
                                </label>

                                <input type="text"
                                       name="codigo"
                                       id="codigo"
                                       class="form-control @error('codigo') is-invalid @enderror"
                                       value="{{ old('codigo') }}"
                                       placeholder="Ej. SUC001"
                                       required>

                                @error('codigo')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                            {{-- Dirección --}}
                            <div class="col-md-12">
                                <label for="direccion" class="form-label fw-semibold">
                                    Dirección
                                </label>

                                <textarea name="direccion"
                                          id="direccion"
                                          rows="3"
                                          class="form-control @error('direccion') is-invalid @enderror"
                                          placeholder="Dirección completa de la sucursal">{{ old('direccion') }}</textarea>

                                @error('direccion')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                            {{-- Teléfono --}}
                            <div class="col-md-6">
                                <label for="telefono" class="form-label fw-semibold">
                                    Teléfono
                                </label>

                                <input type="text"
                                       name="telefono"
                                       id="telefono"
                                       class="form-control @error('telefono') is-invalid @enderror"
                                       value="{{ old('telefono') }}"
                                       placeholder="Ej. 6561234567">

                                @error('telefono')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                        </div>

                        <hr class="my-4">

                        {{-- Botones --}}
                        <div class="d-flex justify-content-end gap-2">

                            <a href="{{ route('sucursales.index') }}"
                               class="btn btn-outline-secondary">
                                Cancelar
                            </a>

                            <button type="submit" class="btn btn-pink">
                                <i class="bi bi-save me-1"></i>
                                Guardar sucursal
                            </button>

                        </div>

                    </form>

                </div>
            </div>

        </div>
    </div>

</div>
@endsection
