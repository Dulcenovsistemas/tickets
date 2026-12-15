
@extends('layouts.app')

@section('content')
<div class="container-fluid">

    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h2 class="fw-bold mb-1">Nuevo ticket</h2>
            <p class="text-muted mb-0">Registro de reporte e incidencias.</p>
        </div>

        <a href="{{ route('tickets.index') }}" class="btn btn-outline-secondary">
            <i class="bi bi-arrow-left me-1"></i>
            Regresar
        </a>
    </div>

    <form action="{{ route('tickets.store') }}" method="POST" enctype="multipart/form-data">
        @csrf

        {{-- TIPO DE REPORTE --}}
        <div class="card border-0 shadow-sm mb-4">
            <div class="card-header bg-white py-3">
                <h5 class="mb-0 fw-bold">
                    <i class="bi bi-ticket-perforated me-2"></i>
                    Información del reporte
                </h5>
            </div>

            <div class="card-body">
                <div class="row g-3">

                    <div class="col-md-6">
                        <label class="form-label fw-semibold">
                            Tipo de reporte *
                        </label>

                        <select name="tipo" id="tipo" class="form-select" required>
                            <option value="">Selecciona un tipo</option>
                            <option value="queja_redes" @selected(old('tipo') == 'queja_redes')>
                                Queja de redes
                            </option>
                            <option value="queja_sucursal" @selected(old('tipo') == 'queja_sucursal')>
                                Queja de sucursal
                            </option>
                            <option value="merma" @selected(old('tipo') == 'merma')>
                                Merma
                            </option>
                            <option value="devolucion_cliente" @selected(old('tipo') == 'devolucion_cliente')>
                                Devolución de cliente
                            </option>
                        </select>

                        @error('tipo')
                            <div class="text-danger small">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="col-md-6">
                        <label class="form-label fw-semibold">Sucursal</label>

                        <select name="sucursal_id" class="form-select"
                            @if(auth()->user()->hasRole('sucursal')) required @endif>

                            <option value="">Sin asignar</option>

                            @foreach($sucursales as $sucursal)
                                <option value="{{ $sucursal->id }}"
                                    @selected(old('sucursal_id') == $sucursal->id)>
                                    {{ $sucursal->nombre }} - {{ $sucursal->zona->nombre }}
                                </option>
                            @endforeach
                        </select>

                        @error('sucursal_id')
                            <div class="text-danger small">{{ $message }}</div>
                        @enderror
                    </div>

                    {{-- PLATAFORMA --}}
                    <div class="col-md-6 campo-condicional" data-tipos="queja_redes">
                        <label class="form-label fw-semibold">Plataforma *</label>

                        <select name="plataforma" id="plataforma" class="form-select">
                            <option value="">Selecciona una plataforma</option>
                            <option value="Facebook" @selected(old('plataforma') == 'Facebook')>Facebook</option>
                            <option value="Instagram" @selected(old('plataforma') == 'Instagram')>Instagram</option>
                            <option value="WhatsApp" @selected(old('plataforma') == 'WhatsApp')>WhatsApp</option>
                            <option value="TikTok" @selected(old('plataforma') == 'TikTok')>TikTok</option>
                            <option value="Otra" @selected(old('plataforma') == 'Otra')>Otra</option>
                        </select>

                        @error('plataforma')
                            <div class="text-danger small">{{ $message }}</div>
                        @enderror
                    </div>

                    {{-- PRESENCIAL --}}
                    <div class="col-md-6 campo-condicional" data-tipos="queja_sucursal,devolucion_cliente">
                        <label class="form-label fw-semibold d-block">¿La atención fue presencial?</label>

                        <div class="form-check form-check-inline">
                            <input class="form-check-input" type="radio" name="presencial"
                                value="1" id="presencial_si"
                                @checked(old('presencial') === '1')>
                            <label class="form-check-label" for="presencial_si">Sí</label>
                        </div>

                        <div class="form-check form-check-inline">
                            <input class="form-check-input" type="radio" name="presencial"
                                value="0" id="presencial_no"
                                @checked(old('presencial') === '0')>
                            <label class="form-check-label" for="presencial_no">No</label>
                        </div>

                        @error('presencial')
                            <div class="text-danger small">{{ $message }}</div>
                        @enderror
                    </div>

                </div>
            </div>
        </div>

        {{-- PRODUCTO Y COMPRA --}}
        <div class="card border-0 shadow-sm mb-4">
            <div class="card-header bg-white py-3">
                <h5 class="mb-0 fw-bold">
                    <i class="bi bi-box-seam me-2"></i>
                    Información del producto
                </h5>
            </div>

            <div class="card-body">
                <div class="row g-3">

                    <div class="col-md-6">
                        <label class="form-label fw-semibold">Producto reclamado *</label>
                        <input type="text" name="producto_reclamado" class="form-control"
                            value="{{ old('producto_reclamado') }}" required>

                        @error('producto_reclamado')
                            <div class="text-danger small">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="col-md-6">
                        <label class="form-label fw-semibold">Fecha y hora de compra</label>
                        <input type="datetime-local" name="fecha_hora_compra" class="form-control"
                            value="{{ old('fecha_hora_compra') }}">

                        @error('fecha_hora_compra')
                            <div class="text-danger small">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="col-md-6">
                        <label class="form-label fw-semibold">¿Se reportó oportunamente?</label>

                        <select name="reporte_oportuno" class="form-select">
                            <option value="">Sin especificar</option>
                            <option value="1" @selected(old('reporte_oportuno') === '1')>Sí</option>
                            <option value="0" @selected(old('reporte_oportuno') === '0')>No</option>
                        </select>

                        @error('reporte_oportuno')
                            <div class="text-danger small">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="col-md-6">
                        <label class="form-label fw-semibold">Identificación del producto</label>
                        <input type="text" name="identificacion_producto" class="form-control"
                            value="{{ old('identificacion_producto') }}"
                            placeholder="Lote, etiqueta, código, etc.">

                        @error('identificacion_producto')
                            <div class="text-danger small">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="col-12">
                        <label class="form-label fw-semibold">Condiciones de conservación</label>
                        <textarea name="condiciones_conservacion" class="form-control" rows="3"
                            placeholder="Describe cómo se conservó el producto...">{{ old('condiciones_conservacion') }}</textarea>

                        @error('condiciones_conservacion')
                            <div class="text-danger small">{{ $message }}</div>
                        @enderror
                    </div>

                    {{-- COMPROBANTE --}}
                    <div class="col-md-6 campo-condicional" data-tipos="devolucion_cliente">
                        <label class="form-label fw-semibold">Comprobante de compra</label>
                        <input type="file" name="comprobante" class="form-control"
                            accept="image/*,.pdf">

                        <div class="form-text">Puedes adjuntar una fotografía o PDF.</div>

                        @error('comprobante')
                            <div class="text-danger small">{{ $message }}</div>
                        @enderror
                    </div>

                    {{-- EVIDENCIAS --}}
                    <div class="col-md-6">
                        <label class="form-label fw-semibold">Evidencia fotográfica</label>
                        <input type="file" name="evidencias[]" class="form-control"
                            accept="image/*" multiple>

                        <div class="form-text">Puedes seleccionar varias fotografías.</div>

                        @error('evidencias')
                            <div class="text-danger small">{{ $message }}</div>
                        @enderror

                        @error('evidencias.*')
                            <div class="text-danger small">{{ $message }}</div>
                        @enderror
                    </div>

                </div>
            </div>
        </div>

        {{-- DATOS DEL CLIENTE --}}
        <div class="card border-0 shadow-sm mb-4">
            <div class="card-header bg-white py-3">
                <h5 class="mb-0 fw-bold">
                    <i class="bi bi-person me-2"></i>
                    Datos del cliente
                </h5>
            </div>

            <div class="card-body">
                <div class="row g-3">

                    <div class="col-md-4">
                        <label class="form-label fw-semibold">Nombre *</label>
                        <input type="text" name="nombre" class="form-control"
                            value="{{ old('nombre') }}" required>

                        @error('nombre')
                            <div class="text-danger small">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="col-md-4 campo-condicional" data-tipos="queja_redes,queja_sucursal,devolucion_cliente">
                        <label class="form-label fw-semibold">Teléfono</label>
                        <input type="text" name="telefono" class="form-control"
                            value="{{ old('telefono') }}">

                        @error('telefono')
                            <div class="text-danger small">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="col-md-4 campo-condicional" data-tipos="queja_redes,queja_sucursal,devolucion_cliente">
                        <label class="form-label fw-semibold">Correo electrónico</label>
                        <input type="email" name="correo" class="form-control"
                            value="{{ old('correo') }}">

                        @error('correo')
                            <div class="text-danger small">{{ $message }}</div>
                        @enderror
                    </div>

                </div>
            </div>
        </div>

        {{-- REPORTE Y RESPUESTA --}}
        <div class="card border-0 shadow-sm mb-4">
            <div class="card-header bg-white py-3">
                <h5 class="mb-0 fw-bold">
                    <i class="bi bi-chat-left-text me-2"></i>
                    Detalles del incidente
                </h5>
            </div>

            <div class="card-body">
                <div class="mb-4">
                    <label class="form-label fw-semibold">Reporte del incidente *</label>
                    <textarea name="reporte" class="form-control" rows="5" required
                        placeholder="Describe detalladamente qué ocurrió...">{{ old('reporte') }}</textarea>

                    @error('reporte')
                        <div class="text-danger small">{{ $message }}</div>
                    @enderror
                </div>

                <div>
                    <label class="form-label fw-semibold">Respuesta / conclusión inicial *</label>
                    <textarea name="respuesta" class="form-control" rows="5" required
                        placeholder="Describe qué atención recibió el cliente y qué solución se le proporcionó...">{{ old('respuesta') }}</textarea>

                    @error('respuesta')
                        <div class="text-danger small">{{ $message }}</div>
                    @enderror
                </div>
            </div>
        </div>

        {{-- BOTONES --}}
        <div class="d-flex justify-content-end gap-2 mb-4">
            <a href="{{ route('tickets.index') }}" class="btn btn-outline-secondary">
                Cancelar
            </a>

            <button type="submit" class="btn btn-primary px-4">
                <i class="bi bi-save me-1"></i>
                Registrar ticket
            </button>
        </div>

    </form>
</div>

{{-- CAMPOS DINÁMICOS --}}
<script>
document.addEventListener('DOMContentLoaded', function () {

    const tipoSelect = document.getElementById('tipo');
    const campos = document.querySelectorAll('.campo-condicional');

    function actualizarCampos() {
        const tipo = tipoSelect.value;

        campos.forEach(function (campo) {
            const tiposPermitidos = campo.dataset.tipos.split(',');
            const mostrar = tiposPermitidos.includes(tipo);

            campo.classList.toggle('d-none', !mostrar);

            campo.querySelectorAll('input, select, textarea').forEach(function (input) {
                input.disabled = !mostrar;
            });
        });
    }

    tipoSelect.addEventListener('change', actualizarCampos);

    actualizarCampos();
});
</script>
@endsection
