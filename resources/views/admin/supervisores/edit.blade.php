
@extends('layouts.app')

@section('content')
<div class="container-fluid px-4">

    {{-- Encabezado --}}
    <div class="mb-4">
        <a href="{{ route('supervisores.index') }}"
           class="text-decoration-none text-muted">
            <i class="bi bi-arrow-left me-1"></i>
            Volver a supervisores
        </a>

        <h2 class="fw-bold mt-3 mb-1">Editar supervisor</h2>
        <p class="text-muted mb-0">
            Modifica los datos y las zonas asignadas a {{ $supervisor->name }}.
        </p>
    </div>

    {{-- Errores --}}
    @if($errors->any())
        <div class="alert alert-danger">
            <strong>Revisa los siguientes campos:</strong>
            <ul class="mb-0 mt-2">
                @foreach($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <form action="{{ route('supervisores.update', ['supervisor' => $supervisor->id]) }}"
          method="POST">

        @csrf
        @method('PUT')

        <div class="row g-4">

            {{-- Datos del supervisor --}}
            <div class="col-lg-7">
                <div class="card dashboard-card h-100">

                    <div class="card-header bg-white py-3">
                        <h5 class="fw-bold mb-0">
                            <i class="bi bi-person-badge me-2"></i>
                            Datos del supervisor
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
                                   value="{{ old('name', $supervisor->name) }}"
                                   required>
                        </div>

                        <div class="mb-3">
                            <label class="form-label fw-semibold">
                                Correo electrónico *
                            </label>

                            <input type="email"
                                   name="email"
                                   class="form-control"
                                   value="{{ old('email', $supervisor->email) }}"
                                   required>
                        </div>

                        <hr>

                        <h6 class="fw-bold mb-2">
                            <i class="bi bi-shield-lock me-2"></i>
                            Cambiar contraseña
                        </h6>

                        <p class="text-muted small">
                            Si no deseas cambiar la contraseña, deja estos campos vacíos.
                        </p>

                        <div class="mb-3">
                            <label class="form-label fw-semibold">
                                Nueva contraseña
                            </label>

                            <input type="password"
                                   name="password"
                                   class="form-control"
                                   autocomplete="new-password">

                            <small class="text-muted">
                                Mínimo 8 caracteres.
                            </small>
                        </div>

                        <div class="mb-3">
                            <label class="form-label fw-semibold">
                                Confirmar nueva contraseña
                            </label>

                            <input type="password"
                                   name="password_confirmation"
                                   class="form-control"
                                   autocomplete="new-password">
                        </div>

                    </div>
                </div>
            </div>

            {{-- Asignación de zonas --}}
            <div class="col-lg-5">
                <div class="card dashboard-card h-100">

                    <div class="card-header bg-white py-3">
                        <h5 class="fw-bold mb-0">
                            <i class="bi bi-geo-alt me-2"></i>
                            Zonas asignadas
                        </h5>
                    </div>

                    <div class="card-body">

                        <p class="text-muted small">
                            Marca las zonas que estarán bajo la responsabilidad
                            de este supervisor.
                        </p>

                        @forelse($zonas as $zona)

                            <div class="form-check border rounded p-3 mb-2">

                                <input class="form-check-input ms-0 me-2"
                                       type="checkbox"
                                       name="zonas[]"
                                       value="{{ $zona->id }}"
                                       id="zona_{{ $zona->id }}"
                                       {{ in_array(
                                            $zona->id,
                                            old('zonas', $supervisor->zonasSupervisadas->pluck('id')->toArray())
                                        ) ? 'checked' : '' }}>

                                <label class="form-check-label fw-semibold"
                                       for="zona_{{ $zona->id }}">
                                    {{ $zona->nombre }}
                                </label>

                                @if($zona->descripcion)
                                    <div class="text-muted small ms-4">
                                        {{ $zona->descripcion }}
                                    </div>
                                @endif

                            </div>

                        @empty
                            <div class="alert alert-warning">
                                No hay zonas disponibles.
                            </div>
                        @endforelse

                    </div>
                </div>
            </div>

        </div>

        {{-- Botones --}}
        <div class="d-flex justify-content-end gap-2 mt-4 mb-4">

            <a href="{{ route('supervisores.index') }}"
               class="btn btn-outline-secondary">
                Cancelar
            </a>

            <button type="submit" class="btn btn-pink">
                <i class="bi bi-check-lg me-1"></i>
                Guardar cambios
            </button>

        </div>

    </form>

</div>
@endsection
