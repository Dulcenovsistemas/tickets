
@extends('layouts.app')

@section('content')
<div class="container-fluid px-4 py-4">

    {{-- Encabezado --}}
    <div class="d-flex flex-wrap justify-content-between align-items-center mb-4">
        <div>
            <h2 class="fw-bold mb-1">
                <i class="bi bi-journal-bookmark-fill me-2"></i>
                Biblioteca de manuales
            </h2>
            <p class="text-muted mb-0">
                Consulta los manuales y documentos disponibles.
            </p>
        </div>

        @if(auth()->user()->hasAnyRole(['admin', 'gestor_manuales']))
            <div class="d-flex gap-2 mt-3 mt-md-0">
                <a href="{{ route('manuales.categorias.index') }}"
                   class="btn btn-outline-secondary">
                    <i class="bi bi-folder me-1"></i>
                    Categorías
                </a>

                <a href="{{ route('manuales.create') }}" class="btn btn-pink">
                    <i class="bi bi-plus-lg me-1"></i>
                    Nuevo manual
                </a>
            </div>
        @endif
    </div>

    {{-- Buscador --}}
    <div class="dashboard-card mb-4">
        <div class="card-body p-3">
            <div class="input-group">
                <span class="input-group-text bg-white">
                    <i class="bi bi-search"></i>
                </span>
                <input type="text"
                       id="buscarManual"
                       class="form-control"
                       placeholder="Buscar manual por título, categoría o descripción...">
            </div>
        </div>
    </div>

    {{-- Biblioteca --}}
    @if($manuales->count())

        <div class="row g-3" id="contenedorManuales">

            @foreach($manuales as $manual)

                <div class="col-12 col-md-6 col-xl-4 manual-item"
                     data-busqueda="{{ strtolower(
                        $manual->titulo . ' ' .
                        ($manual->descripcion ?? '') . ' ' .
                        ($manual->categoria->nombre ?? '')
                     ) }}">

                    <div class="dashboard-card h-100">
                        <div class="card-body p-4 d-flex flex-column">

                            <div class="d-flex align-items-start justify-content-between mb-3">
                                <div class="rounded-3 p-3 bg-light">
                                    <i class="bi bi-file-earmark-pdf-fill text-danger fs-3"></i>
                                </div>

                                <span class="badge bg-light text-dark">
                                    {{ $manual->categoria->nombre ?? 'Sin categoría' }}
                                </span>
                            </div>

                            <h5 class="fw-bold mb-2">
                                {{ $manual->titulo }}
                            </h5>

                            <p class="text-muted small mb-3">
                                {{ $manual->descripcion ?: 'Sin descripción disponible.' }}
                            </p>

                            <div class="mt-auto">
                                <div class="small text-muted mb-3">
                                    <i class="bi bi-person me-1"></i>
                                    {{ $manual->usuario->name ?? 'Usuario' }}
                                </div>

                                <div class="d-flex gap-2">
                                    <a href="{{ route('manuales.show', $manual) }}"
                                       target="_blank"
                                       class="btn btn-pink flex-grow-1">
                                        <i class="bi bi-eye me-1"></i>
                                        Consultar PDF
                                    </a>

                                    @if(auth()->user()->hasAnyRole(['admin', 'gestor_manuales']))
                                        <a href="{{ route('manuales.edit', $manual) }}"
                                           class="btn btn-outline-secondary"
                                           title="Editar manual">
                                            <i class="bi bi-pencil"></i>
                                        </a>

                                        <form action="{{ route('manuales.destroy', $manual) }}"
                                              method="POST"
                                              onsubmit="return confirm('¿Estás seguro de eliminar este manual?');">
                                            @csrf
                                            @method('DELETE')

                                            <button type="submit"
                                                    class="btn btn-outline-danger"
                                                    title="Eliminar manual">
                                                <i class="bi bi-trash"></i>
                                            </button>
                                        </form>
                                    @endif
                                </div>
                            </div>

                        </div>
                    </div>

                </div>

            @endforeach

        </div>

        <div id="sinResultados" class="alert alert-info mt-3 d-none">
            No se encontraron manuales con esa búsqueda.
        </div>

    @else

        <div class="dashboard-card">
            <div class="card-body text-center py-5">
                <i class="bi bi-folder2-open text-muted" style="font-size: 3rem;"></i>

                <h5 class="fw-bold mt-3">Todavía no hay manuales</h5>

                <p class="text-muted mb-0">
                    Cuando se publiquen documentos, aparecerán aquí.
                </p>
            </div>
        </div>

    @endif

</div>

{{-- Buscador en tiempo real --}}
<script>
document.addEventListener('DOMContentLoaded', function () {

    const buscador = document.getElementById('buscarManual');

    if (!buscador) return;

    buscador.addEventListener('input', function () {

        const texto = this.value.toLowerCase().trim();
        const manuales = document.querySelectorAll('.manual-item');

        let visibles = 0;

        manuales.forEach(function (manual) {

            const contenido = manual.dataset.busqueda || '';
            const coincide = contenido.includes(texto);

            manual.classList.toggle('d-none', !coincide);

            if (coincide) visibles++;
        });

        const sinResultados = document.getElementById('sinResultados');

        if (sinResultados) {
            sinResultados.classList.toggle('d-none', visibles > 0);
        }

    });

});
</script>
@endsection
