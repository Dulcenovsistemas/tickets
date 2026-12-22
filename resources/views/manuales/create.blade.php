
@extends('layouts.app')

@section('content')

<div class="container-fluid px-4 py-4">

    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h2 class="fw-bold mb-1">Nuevo manual</h2>
            <p class="text-muted mb-0">
                Agrega un documento a la biblioteca.
            </p>
        </div>

        <a href="{{ route('manuales.index') }}"
           class="btn btn-outline-secondary">
            <i class="bi bi-arrow-left me-2"></i>
            Regresar
        </a>
    </div>

    <div class="card dashboard-card">
        <div class="card-body p-4">

            @if($errors->any())
                <div class="alert alert-danger">
                    <ul class="mb-0">
                        @foreach($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            <form action="{{ route('manuales.store') }}"
                  method="POST"
                  enctype="multipart/form-data">

                @csrf

                <div class="row g-3">

                    <div class="col-md-8">
                        <label class="form-label fw-semibold">
                            Título del manual
                        </label>

                        <input type="text"
                               name="titulo"
                               class="form-control"
                               value="{{ old('titulo') }}"
                               placeholder="Ej. Manual de atención al cliente"
                               required>
                    </div>

                    <div class="col-md-4">
                        <label class="form-label fw-semibold">
                            Categoría
                        </label>

                        <select name="categoria_manual_id"
                                class="form-select"
                                required>

                            <option value="">Seleccionar categoría</option>

                            @foreach($categorias as $categoria)
                                <option value="{{ $categoria->id }}"
                                    {{ old('categoria_manual_id') == $categoria->id ? 'selected' : '' }}>
                                    {{ $categoria->nombre }}
                                </option>
                            @endforeach

                        </select>
                    </div>

                    <div class="col-12">
                        <label class="form-label fw-semibold">
                            Descripción
                        </label>

                        <textarea name="descripcion"
                                  class="form-control"
                                  rows="4"
                                  placeholder="Describe brevemente el contenido del manual">{{ old('descripcion') }}</textarea>
                    </div>

                    <div class="col-12">
                        <label class="form-label fw-semibold">
                            Archivo PDF
                        </label>

                        <input type="file"
                               name="archivo"
                               class="form-control"
                               accept="application/pdf,.pdf"
                               required>

                        <small class="text-muted">
                            Formato permitido: PDF. Tamaño máximo: 20 MB.
                        </small>
                    </div>

                </div>

                <hr class="my-4">

                <div class="d-flex justify-content-end gap-2">

                    <a href="{{ route('manuales.index') }}"
                       class="btn btn-outline-secondary">
                        Cancelar
                    </a>

                    <button type="submit" class="btn btn-pink">
                        <i class="bi bi-cloud-upload me-2"></i>
                        Guardar manual
                    </button>

                </div>

            </form>

        </div>
    </div>

</div>

@endsection
