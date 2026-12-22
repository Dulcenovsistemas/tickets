
@extends('layouts.app')

@section('content')
<div class="container-fluid px-4 py-4">

    {{-- Encabezado --}}
    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h2 class="fw-bold mb-1">
                <i class="bi bi-pencil-square me-2"></i>
                Editar manual
            </h2>
            <p class="text-muted mb-0">
                Modifica la información del documento.
            </p>
        </div>

        <a href="{{ route('manuales.index') }}" class="btn btn-outline-secondary">
            <i class="bi bi-arrow-left me-1"></i>
            Regresar
        </a>
    </div>

    <div class="dashboard-card">
        <div class="card-body p-4">

            <form action="{{ route('manuales.update', $manual) }}"
                  method="POST"
                  enctype="multipart/form-data">

                @csrf
                @method('PUT')

                {{-- Título --}}
                <div class="mb-3">
                    <label for="titulo" class="form-label fw-semibold">
                        Título del manual
                    </label>

                    <input type="text"
                           name="titulo"
                           id="titulo"
                           class="form-control @error('titulo') is-invalid @enderror"
                           value="{{ old('titulo', $manual->titulo) }}"
                           maxlength="255"
                           required>

                    @error('titulo')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                {{-- Categoría --}}
                <div class="mb-3">
                    <label for="categoria_manual_id" class="form-label fw-semibold">
                        Categoría
                    </label>

                    <select name="categoria_manual_id"
                            id="categoria_manual_id"
                            class="form-select @error('categoria_manual_id') is-invalid @enderror"
                            required>

                        <option value="">Selecciona una categoría</option>

                        @foreach($categorias as $categoria)
                            <option value="{{ $categoria->id }}"
                                {{ old('categoria_manual_id', $manual->categoria_manual_id) == $categoria->id ? 'selected' : '' }}>
                                {{ $categoria->nombre }}
                            </option>
                        @endforeach

                    </select>

                    @error('categoria_manual_id')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                {{-- Descripción --}}
                <div class="mb-3">
                    <label for="descripcion" class="form-label fw-semibold">
                        Descripción
                    </label>

                    <textarea name="descripcion"
                              id="descripcion"
                              rows="4"
                              class="form-control @error('descripcion') is-invalid @enderror"
                              placeholder="Describe brevemente el contenido del manual...">{{ old('descripcion', $manual->descripcion) }}</textarea>

                    @error('descripcion')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                <hr class="my-4">

                {{-- Archivo actual --}}
                <div class="mb-3">
                    <label class="form-label fw-semibold">
                        Documento actual
                    </label>

                    <div class="d-flex align-items-center gap-3 p-3 bg-light rounded">
                        <i class="bi bi-file-earmark-pdf-fill text-danger fs-2"></i>

                        <div>
                            <div class="fw-semibold">
                                {{ basename($manual->archivo) }}
                            </div>

                            <a href="{{ route('manuales.show', $manual) }}"
                               target="_blank"
                               class="small text-decoration-none">
                                <i class="bi bi-eye me-1"></i>
                                Consultar documento actual
                            </a>
                        </div>
                    </div>
                </div>

                {{-- Reemplazar archivo --}}
                <div class="mb-4">
                    <label for="archivo" class="form-label fw-semibold">
                        Reemplazar PDF (opcional)
                    </label>

                    <input type="file"
                           name="archivo"
                           id="archivo"
                           class="form-control @error('archivo') is-invalid @enderror"
                           accept=".pdf,application/pdf">

                    <div class="form-text">
                        Si no seleccionas otro archivo, se conservará el documento actual.
                        Formato PDF. Tamaño máximo: 20 MB.
                    </div>

                    @error('archivo')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                {{-- Botones --}}
                <div class="d-flex justify-content-end gap-2">
                    <a href="{{ route('manuales.index') }}"
                       class="btn btn-outline-secondary">
                        Cancelar
                    </a>

                    <button type="submit" class="btn btn-pink">
                        <i class="bi bi-save me-1"></i>
                        Guardar cambios
                    </button>
                </div>

            </form>

        </div>
    </div>

</div>
@endsection
