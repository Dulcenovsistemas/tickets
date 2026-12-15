
@extends('layouts.app')

@section('content')
<div class="container-fluid px-4">

    {{-- Encabezado --}}
    <div class="mb-4">
        <a href="{{ route('usuarios-sucursal.index') }}"
           class="text-decoration-none text-muted">
            <i class="bi bi-arrow-left me-1"></i>
            Volver a usuarios
        </a>

        <h2 class="fw-bold mt-3 mb-1">Nuevo usuario de sucursal</h2>
        <p class="text-muted mb-0">
            Registra una cuenta y asigna las sucursales que podrá administrar.
        </p>
    </div>

    {{-- Errores --}}
    @if($errors->any())
        <div class="alert alert-danger alert-dismissible fade show">
            <strong>Revisa los siguientes campos:</strong>
            <ul class="mb-0 mt-2">
                @foreach($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    @endif

    <form action="{{ route('usuarios-sucursal.store') }}" method="POST">
        @csrf

        <div class="row g-4">

            {{-- Datos del usuario --}}
            <div class="col-lg-7">
                <div class="card dashboard-card h-100">

                    <div class="card-header bg-white py-3">
                        <h5 class="fw-bold mb-0">
                            <i class="bi bi-person-badge me-2"></i>
                            Datos del usuario
                        </h5>
                    </div>

                    <div class="card-body">

                        <div class="mb-3">
                            <label class="form-label fw-semibold">
                                Nombre completo *
                            </label>

                            <input type="text"
                                   name="name"
                                   class="form-control"
                                   value="{{ old('name') }}"
                                   placeholder="Nombre del usuario"
                                   required>
                        </div>

                        <div class="mb-3">
                            <label class="form-label fw-semibold">
                                Correo electrónico *
                            </label>

                            <input type="email"
                                   name="email"
                                   class="form-control"
                                   value="{{ old('email') }}"
                                   placeholder="usuario@empresa.com"
                                   required>
                        </div>

                        <hr>

                        <h6 class="fw-bold mb-3">
                            <i class="bi bi-shield-lock me-2"></i>
                            Credenciales de acceso
                        </h6>

                        <div class="mb-3">
                            <label class="form-label fw-semibold">
                                Contraseña *
                            </label>

                            <input type="password"
                                   name="password"
                                   class="form-control"
                                   autocomplete="new-password"
                                   required>

                            <small class="text-muted">
                                Mínimo 8 caracteres.
                            </small>
                        </div>

                        <div class="mb-3">
                            <label class="form-label fw-semibold">
                                Confirmar contraseña *
                            </label>

                            <input type="password"
                                   name="password_confirmation"
                                   class="form-control"
                                   autocomplete="new-password"
                                   required>
                        </div>

                    </div>
                </div>
            </div>

            {{-- Asignación de sucursales --}}
            <div class="col-lg-5">
                <div class="card dashboard-card h-100">

                    <div class="card-header bg-white py-3">
                        <h5 class="fw-bold mb-0">
                            <i class="bi bi-shop me-2"></i>
                            Sucursales asignadas
                        </h5>
                    </div>

                    <div class="card-body">

                        <p class="text-muted small">
                            Selecciona una o varias sucursales. El usuario
                            solamente podrá generar y consultar tickets
                            correspondientes a las sucursales seleccionadas.
                        </p>

                        @php
                            $sucursalesPorZona = $sucursales->groupBy(
                                fn($sucursal) => $sucursal->zona->nombre ?? 'Sin zona'
                            );
                        @endphp

                        @forelse($sucursalesPorZona as $nombreZona => $grupoSucursales)

                            <div class="mb-3">

                                <div class="fw-bold text-dark mb-2">
                                    <i class="bi bi-geo-alt me-1"></i>
                                    {{ $nombreZona }}
                                </div>

                                @foreach($grupoSucursales as $sucursal)

                                    <div class="form-check border rounded p-3 mb-2">

                                        <input class="form-check-input ms-0 me-2"
                                               type="checkbox"
                                               name="sucursales[]"
                                               value="{{ $sucursal->id }}"
                                               id="sucursal_{{ $sucursal->id }}"
                                               {{ in_array($sucursal->id, old('sucursales', [])) ? 'checked' : '' }}>

                                        <label class="form-check-label fw-semibold"
                                               for="sucursal_{{ $sucursal->id }}">
                                            {{ $sucursal->nombre }}
                                        </label>

                                        <div class="text-muted small ms-4">
                                            Código: {{ $sucursal->codigo }}
                                        </div>

                                    </div>

                                @endforeach

                            </div>

                        @empty

                            <div class="alert alert-warning">
                                No hay sucursales activas disponibles.
                                Primero registra o activa una sucursal.
                            </div>

                        @endforelse

                    </div>
                </div>
            </div>

        </div>

        {{-- Botones --}}
        <div class="d-flex justify-content-end gap-2 mt-4 mb-4">

            <a href="{{ route('usuarios-sucursal.index') }}"
               class="btn btn-outline-secondary">
                Cancelar
            </a>

            <button type="submit" class="btn btn-pink">
                <i class="bi bi-check-lg me-1"></i>
                Registrar usuario
            </button>

        </div>

    </form>

</div>
@endsection
