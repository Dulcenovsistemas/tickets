
@extends('layouts.app')

@section('content')

<div class="container-fluid px-4 py-4">

    {{-- Encabezado --}}
    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h2 class="fw-bold mb-1">
                <i class="bi bi-person-badge-fill me-2"></i>
                Nuevo gestor de manuales
            </h2>
            <p class="text-muted mb-0">
                Registra un usuario para administrar la biblioteca de manuales.
            </p>
        </div>

        <a href="{{ route('gestores-manuales.index') }}"
           class="btn btn-outline-secondary">
            <i class="bi bi-arrow-left me-1"></i>
            Regresar
        </a>
    </div>

    {{-- Formulario --}}
    <div class="card dashboard-card">
        <div class="card-body p-4">

            <form action="{{ route('gestores-manuales.store') }}"
                  method="POST">

                @csrf

                {{-- Nombre --}}
                <div class="mb-3">
                    <label for="name" class="form-label fw-semibold">
                        Nombre completo
                    </label>

                    <input type="text"
                           name="name"
                           id="name"
                           class="form-control @error('name') is-invalid @enderror"
                           value="{{ old('name') }}"
                           placeholder="Nombre del usuario"
                           required>

                    @error('name')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                {{-- Correo --}}
                <div class="mb-3">
                    <label for="email" class="form-label fw-semibold">
                        Correo electrónico
                    </label>

                    <input type="email"
                           name="email"
                           id="email"
                           class="form-control @error('email') is-invalid @enderror"
                           value="{{ old('email') }}"
                           placeholder="correo@ejemplo.com"
                           required>

                    @error('email')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                {{-- Contraseña --}}
                <div class="row">

                    <div class="col-md-6 mb-3">
                        <label for="password" class="form-label fw-semibold">
                            Contraseña
                        </label>

                        <input type="password"
                               name="password"
                               id="password"
                               class="form-control @error('password') is-invalid @enderror"
                               minlength="8"
                               required>

                        @error('password')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror

                        <small class="text-muted">
                            Mínimo 8 caracteres.
                        </small>
                    </div>

                    {{-- Confirmar contraseña --}}
                    <div class="col-md-6 mb-3">
                        <label for="password_confirmation"
                               class="form-label fw-semibold">
                            Confirmar contraseña
                        </label>

                        <input type="password"
                               name="password_confirmation"
                               id="password_confirmation"
                               class="form-control"
                               minlength="8"
                               required>
                    </div>

                </div>

                {{-- Información del rol --}}
                <div class="alert alert-info mt-2">
                    <i class="bi bi-info-circle me-2"></i>
                    Este usuario tendrá el rol
                    <strong>Gestor de manuales</strong> y podrá administrar
                    categorías y documentos de la biblioteca.
                </div>

                {{-- Botones --}}
                <div class="d-flex justify-content-end gap-2 mt-4">

                    <a href="{{ route('gestores-manuales.index') }}"
                       class="btn btn-outline-secondary">
                        Cancelar
                    </a>

                    <button type="submit" class="btn btn-pink">
                        <i class="bi bi-person-plus me-1"></i>
                        Registrar gestor
                    </button>

                </div>

            </form>

        </div>
    </div>

</div>

@endsection
