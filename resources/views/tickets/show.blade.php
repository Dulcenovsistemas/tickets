
@extends('layouts.app')

@section('content')
<div class="container-fluid">

    {{-- ENCABEZADO --}}
    <div class="d-flex flex-wrap justify-content-between align-items-center mb-4 gap-3">
        <div>
            <a href="{{ route('tickets.index') }}"
               class="text-decoration-none text-muted small">
                <i class="bi bi-arrow-left"></i> Volver a tickets
            </a>

            <h2 class="fw-bold mt-2 mb-1">
                {{ $ticket->folio }}
            </h2>

            <p class="text-muted mb-0">
                Detalle del reporte registrado
            </p>
        </div>

        <div>
            @switch($ticket->estado)
                @case('pendiente')
                    <span class="badge bg-warning text-dark fs-6">Pendiente</span>
                    @break
                @case('en_proceso')
                    <span class="badge bg-info text-dark fs-6">En proceso</span>
                    @break
                @case('cerrado')
                    <span class="badge bg-success fs-6">Cerrado</span>
                    @break
            @endswitch
        </div>
    </div>

    {{-- INFORMACIÓN GENERAL --}}
    <div class="card border-0 shadow-sm mb-4">
        <div class="card-header bg-white py-3">
            <h5 class="fw-bold mb-0">
                <i class="bi bi-ticket-perforated me-2"></i>
                Información general
            </h5>
        </div>

        <div class="card-body">
            <div class="row g-4">
                <div class="col-md-3">
                    <small class="text-muted d-block">Folio</small>
                    <strong>{{ $ticket->folio }}</strong>
                </div>

                <div class="col-md-3">
                    <small class="text-muted d-block">Tipo de reporte</small>
                    <strong>
                        @switch($ticket->tipo)
                            @case('queja_redes') Queja de redes @break
                            @case('queja_sucursal') Queja de sucursal @break
                            @case('merma') Merma @break
                            @case('devolucion_cliente') Devolución de cliente @break
                        @endswitch
                    </strong>
                </div>

                <div class="col-md-3">
                    <small class="text-muted d-block">Sucursal</small>
                    <strong>{{ $ticket->sucursal?->nombre ?? 'Sin asignar' }}</strong>
                </div>

                <div class="col-md-3">
                    <small class="text-muted d-block">Zona</small>
                    <strong>{{ $ticket->sucursal?->zona?->nombre ?? 'Sin asignar' }}</strong>
                </div>

                <div class="col-md-3">
                    <small class="text-muted d-block">Registrado por</small>
                    <strong>{{ $ticket->usuario?->name ?? 'No disponible' }}</strong>
                </div>

                <div class="col-md-3">
                    <small class="text-muted d-block">Fecha de registro</small>
                    <strong>{{ $ticket->created_at->format('d/m/Y H:i') }}</strong>
                </div>

                @if($ticket->plataforma)
                    <div class="col-md-3">
                        <small class="text-muted d-block">Plataforma</small>
                        <strong>{{ $ticket->plataforma }}</strong>
                    </div>
                @endif

                @if(!is_null($ticket->presencial))
                    <div class="col-md-3">
                        <small class="text-muted d-block">Atención presencial</small>
                        <strong>{{ $ticket->presencial ? 'Sí' : 'No' }}</strong>
                    </div>
                @endif
            </div>
        </div>
    </div>

    {{-- CLIENTE --}}
    <div class="card border-0 shadow-sm mb-4">
        <div class="card-header bg-white py-3">
            <h5 class="fw-bold mb-0">
                <i class="bi bi-person me-2"></i>
                Datos del cliente
            </h5>
        </div>

        <div class="card-body">
            <div class="row g-4">
                <div class="col-md-4">
                    <small class="text-muted d-block">Nombre</small>
                    <strong>{{ $ticket->nombre }}</strong>
                </div>

                @if($ticket->telefono)
                    <div class="col-md-4">
                        <small class="text-muted d-block">Teléfono</small>
                        <strong>{{ $ticket->telefono }}</strong>
                    </div>
                @endif

                @if($ticket->correo)
                    <div class="col-md-4">
                        <small class="text-muted d-block">Correo</small>
                        <strong>{{ $ticket->correo }}</strong>
                    </div>
                @endif
            </div>
        </div>
    </div>

    {{-- PRODUCTO --}}
    <div class="card border-0 shadow-sm mb-4">
        <div class="card-header bg-white py-3">
            <h5 class="fw-bold mb-0">
                <i class="bi bi-box-seam me-2"></i>
                Información del producto
            </h5>
        </div>

        <div class="card-body">
            <div class="row g-4">
                <div class="col-md-4">
                    <small class="text-muted d-block">Producto reclamado</small>
                    <strong>{{ $ticket->producto_reclamado }}</strong>
                </div>

                <div class="col-md-4">
                    <small class="text-muted d-block">Fecha y hora de compra</small>
                    <strong>
                        {{ $ticket->fecha_hora_compra?->format('d/m/Y H:i') ?? 'No especificada' }}
                    </strong>
                </div>

                <div class="col-md-4">
                    <small class="text-muted d-block">Reporte oportuno</small>
                    <strong>
                        @if(is_null($ticket->reporte_oportuno))
                            No especificado
                        @else
                            {{ $ticket->reporte_oportuno ? 'Sí' : 'No' }}
                        @endif
                    </strong>
                </div>

                <div class="col-md-6">
                    <small class="text-muted d-block">Identificación del producto</small>
                    <p class="mb-0">{{ $ticket->identificacion_producto ?: 'Sin información' }}</p>
                </div>

                <div class="col-md-6">
                    <small class="text-muted d-block">Condiciones de conservación</small>
                    <p class="mb-0">{{ $ticket->condiciones_conservacion ?: 'Sin información' }}</p>
                </div>
            </div>
        </div>
    </div>

    {{-- REPORTE Y RESPUESTA INICIAL --}}
    <div class="card border-0 shadow-sm mb-4">
        <div class="card-header bg-white py-3">
            <h5 class="fw-bold mb-0">
                <i class="bi bi-chat-left-text me-2"></i>
                Reporte y respuesta inicial
            </h5>
        </div>

        <div class="card-body">
            <h6 class="fw-bold">Reporte del incidente</h6>
            <p style="white-space: pre-line">{{ $ticket->reporte }}</p>

            <hr>

            <h6 class="fw-bold">Respuesta / conclusión inicial</h6>
            <p style="white-space: pre-line">{{ $ticket->respuesta }}</p>
        </div>
    </div>

    {{-- EVIDENCIAS --}}
    <div class="card border-0 shadow-sm mb-4">
        <div class="card-header bg-white py-3">
            <h5 class="fw-bold mb-0">
                <i class="bi bi-paperclip me-2"></i>
                Evidencias y comprobantes
            </h5>
        </div>

        <div class="card-body">
            @forelse($ticket->evidencias as $evidencia)

                <div class="mb-3">
                    <div class="fw-semibold">{{ $evidencia->nombre_original }}</div>
                    <small class="text-muted">
                        {{ $evidencia->tipo === 'fotografia' ? 'Fotografía' : 'Comprobante' }}
                    </small>

                    <div class="mt-2">
                        @if($evidencia->tipo === 'fotografia' &&
                            str_starts_with($evidencia->mime_type, 'image/'))

                            <a href="{{ '/storage/' . $evidencia->ruta }}"
                            target="_blank">
                                <img
                                    src="{{ '/storage/' . $evidencia->ruta }}"
                                    alt="Evidencia"
                                    class="img-thumbnail"
                                    style="max-width: 220px; max-height: 180px; object-fit: contain;">
                            </a>

                        @else
                            <a href="{{ '/storage/' . $evidencia->ruta }}"
                            target="_blank"
                            class="btn btn-sm btn-outline-primary">
                                <i class="bi bi-file-earmark-arrow-down"></i>
                                Ver comprobante
                            </a>
                        @endif
                    </div>
                </div>

            @empty
                <p class="text-muted mb-0">No hay evidencias adjuntas.</p>
            @endforelse
        </div>
    </div>

    
    {{-- VERIFICACIONES --}}
    <div class="card border-0 shadow-sm mb-4">

        <div class="card-header bg-white py-3">
            <h5 class="fw-bold mb-0">
                <i class="bi bi-clipboard-check me-2"></i>
                Verificaciones del supervisor
            </h5>
        </div>

        <div class="card-body">

            {{-- VERIFICACIONES ANTERIORES --}}
            @forelse($ticket->verificaciones as $verificacion)

                <div class="border rounded p-3 mb-3">

                    <div class="d-flex justify-content-between flex-wrap gap-2">
                        <strong>
                            {{ $verificacion->supervisor?->name ?? 'Supervisor' }}
                        </strong>

                        <small class="text-muted">
                            {{ $verificacion->fecha_verificacion?->format('d/m/Y H:i') ?? $verificacion->created_at->format('d/m/Y H:i') }}
                        </small>
                    </div>

                    <div class="mt-3">
                        <strong>Resultado:</strong>

                        @switch($verificacion->resultado)
                            @case('coincide')
                                <span class="badge bg-success">Coincide</span>
                                @break

                            @case('no_coincide')
                                <span class="badge bg-danger">No coincide</span>
                                @break

                            @case('no_verificado')
                                <span class="badge bg-secondary">No verificado</span>
                                @break
                        @endswitch
                    </div>

                    <p class="mt-2 mb-1">
                        <strong>Cliente contactado:</strong>
                        {{ $verificacion->cliente_contactado ? 'Sí' : 'No' }}
                    </p>

                    <p class="mb-0" style="white-space: pre-line">
                        {{ $verificacion->observaciones }}
                    </p>

                </div>

            @empty

                <p class="text-muted">
                    Este ticket aún no tiene verificaciones.
                </p>

            @endforelse

            {{-- FORMULARIO PARA NUEVA VERIFICACIÓN --}}
            @hasanyrole('admin|supervisor')

                @if($ticket->estado !== 'cerrado')

                    <hr class="my-4">

                    <h6 class="fw-bold mb-3">
                        Registrar nueva verificación
                    </h6>

                    <form action="{{ route('tickets.verificaciones.store', $ticket) }}"
                        method="POST">

                        @csrf

                        <div class="mb-3">
                            <label class="form-label fw-semibold">
                                Resultado de la revisión *
                            </label>

                            <select name="resultado" class="form-select" required>
                                <option value="">Selecciona un resultado</option>

                                <option value="coincide" @selected(old('resultado') === 'coincide')>
                                    Coincide con lo reportado
                                </option>

                                <option value="no_coincide" @selected(old('resultado') === 'no_coincide')>
                                    No coincide con lo reportado
                                </option>

                                <option value="no_verificado" @selected(old('resultado') === 'no_verificado')>
                                    No fue posible verificar
                                </option>
                            </select>

                            @error('resultado')
                                <div class="text-danger small">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="mb-3">
                            <label class="form-label fw-semibold">
                                ¿Se logró contactar al cliente? *
                            </label>

                            <select name="cliente_contactado" class="form-select" required>
                                <option value="">Selecciona una opción</option>

                                <option value="1" @selected(old('cliente_contactado') === '1')>
                                    Sí
                                </option>

                                <option value="0" @selected(old('cliente_contactado') === '0')>
                                    No
                                </option>
                            </select>

                            @error('cliente_contactado')
                                <div class="text-danger small">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="mb-3">
                            <label class="form-label fw-semibold">
                                Observaciones de la verificación *
                            </label>

                            <textarea name="observaciones"
                                    class="form-control"
                                    rows="5"
                                    required
                                    placeholder="Describe qué comprobaste, qué información obtuviste y si encontraste diferencias con el reporte original...">{{ old('observaciones') }}</textarea>

                            @error('observaciones')
                                <div class="text-danger small">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="text-end">
                            <button type="submit" class="btn btn-primary">
                                <i class="bi bi-clipboard-check me-1"></i>
                                Guardar verificación
                            </button>
                        </div>

                    </form>

                @else

                    <div class="alert alert-success mt-3 mb-0">
                        Este ticket está cerrado. Ya no se pueden agregar verificaciones.
                    </div>

                @endif

            @endhasanyrole

        </div>
    </div>


    {{-- RESPUESTAS DE SEGUIMIENTO --}}
    <div class="card border-0 shadow-sm mb-4">
        <div class="card-header bg-white py-3">
            <h5 class="fw-bold mb-0">
                <i class="bi bi-chat-dots me-2"></i>
                Seguimiento
            </h5>
        </div>

        <div class="card-body">
            @forelse($ticket->respuestas as $respuesta)
                <div class="border-start border-3 ps-3 mb-3">
                    <strong>{{ $respuesta->usuario?->name ?? 'Usuario' }}</strong>
                    <small class="text-muted ms-2">
                        {{ $respuesta->created_at->format('d/m/Y H:i') }}
                    </small>
                    <p class="mb-0 mt-1" style="white-space: pre-line">
                        {{ $respuesta->mensaje }}
                    </p>
                </div>
            @empty
                <p class="text-muted mb-0">No hay comentarios de seguimiento.</p>
            @endforelse
        </div>
    </div>

    
    {{-- SOLUCIÓN FINAL --}}
    @if($ticket->estado === 'cerrado')

        <div class="card border-0 shadow-sm mb-4">

            <div class="card-header bg-success text-white py-3">
                <h5 class="fw-bold mb-0">
                    <i class="bi bi-check-circle me-2"></i>
                    Ticket cerrado - Solución final
                </h5>
            </div>

            <div class="card-body">

                <h6 class="fw-bold">Solución proporcionada</h6>

                <p style="white-space: pre-line">
                    {{ $ticket->solucion_cierre }}
                </p>
                
                <hr>

                <div class="row">
                    <div class="col-md-6">
                        <small class="text-muted d-block">Cerrado por</small>
                        <strong>
                            {{ $ticket->usuarioCierre?->name ?? 'Usuario no disponible' }}
                        </strong>
                    </div>

                    <div class="col-md-6">
                        <small class="text-muted d-block">Fecha de cierre</small>
                        <strong>
                            {{ $ticket->fecha_cierre?->format('d/m/Y H:i') ?? 'No disponible' }}
                        </strong>
                    </div>
                </div>

            </div>
        </div>

    @else

        @hasanyrole('admin|supervisor')

            <div class="card border-0 shadow-sm mb-4">

                <div class="card-header bg-white py-3">
                    <h5 class="fw-bold mb-0">
                        <i class="bi bi-lock me-2"></i>
                        Cerrar ticket
                    </h5>
                </div>

                <div class="card-body">

                    <div class="alert alert-warning">
                        <i class="bi bi-exclamation-triangle me-2"></i>
                        Al cerrar este ticket ya no podrán agregarse verificaciones.
                        Asegúrate de documentar la solución definitiva.
                    </div>

                    <form action="{{ route('tickets.cerrar', $ticket) }}"
                        method="POST"
                        onsubmit="return confirm('¿Estás seguro de cerrar este ticket? Esta acción no se puede deshacer.');">

                        @csrf

                        <div class="mb-3">
                            <label class="form-label fw-semibold">
                                Solución final proporcionada *
                            </label>

                            <textarea
                                name="solucion_cierre"
                                class="form-control"
                                rows="5"
                                minlength="10"
                                maxlength="10000"
                                required
                                placeholder="Describe detalladamente cómo se resolvió el caso, qué acción se realizó y cuál fue el resultado final...">{{ old('solucion_cierre') }}</textarea>

                            @error('solucion_cierre')
                                <div class="text-danger small">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="text-end">
                            <button type="submit" class="btn btn-success">
                                <i class="bi bi-check-circle me-1"></i>
                                Confirmar cierre
                            </button>
                        </div>

                    </form>

                </div>
            </div>

        @endhasanyrole

    @endif

    {{-- HISTORIAL --}}
    <div class="card border-0 shadow-sm mb-4">
        <div class="card-header bg-white py-3">
            <h5 class="fw-bold mb-0">
                <i class="bi bi-clock-history me-2"></i>
                Historial del ticket
            </h5>
        </div>

        <div class="card-body">
            @forelse($ticket->historial->sortByDesc('created_at') as $movimiento)
                <div class="border-start border-3 ps-3 mb-3">
                    <strong>{{ $movimiento->accion }}</strong>
                    <small class="text-muted ms-2">
                        {{ $movimiento->created_at->format('d/m/Y H:i') }}
                    </small>

                    <div class="text-muted small">
                        {{ $movimiento->usuario?->name ?? 'Sistema' }}
                    </div>

                    @if($movimiento->descripcion)
                        <p class="mb-0 mt-1">{{ $movimiento->descripcion }}</p>
                    @endif
                </div>
            @empty
                <p class="text-muted mb-0">No hay movimientos registrados.</p>
            @endforelse
        </div>
    </div>

</div>
@endsection
