
@extends('layouts.app')

@section('content')
<div class="container-fluid">

    <div class="d-flex flex-wrap justify-content-between align-items-center mb-4 gap-3">
        <div>
            <h2 class="fw-bold mb-1">Tickets</h2>
            <p class="text-muted mb-0">
                Consulta y seguimiento de reportes.
            </p>
        </div>

        @hasanyrole('admin|redes|sucursal')
            <a href="{{ route('tickets.create') }}" class="btn btn-primary">
                <i class="bi bi-plus-circle me-1"></i>
                Nuevo ticket
            </a>
        @endhasanyrole
    </div>

    <div class="card border-0 shadow-sm">
        <div class="card-body">

            <div class="table-responsive">
                <table class="table table-hover align-middle">
                    <thead>
                        <tr>
                            <th>Folio</th>
                            <th>Tipo de reporte</th>
                            <th>Sucursal</th>
                            <th>Registrado por</th>
                            <th>Estado</th>
                            <th>Fecha de registro</th>
                            <th>Acciones</th>
                        </tr>
                    </thead>

                    <tbody>
                        @forelse($tickets as $ticket)
                            <tr>
                                <td class="fw-semibold">
                                    {{ $ticket->folio }}
                                </td>

                                <td>
                                    @switch($ticket->tipo)
                                        @case('queja_redes')
                                            Queja de redes
                                            @break
                                        @case('queja_sucursal')
                                            Queja de sucursal
                                            @break
                                        @case('merma')
                                            Merma
                                            @break
                                        @case('devolucion_cliente')
                                            Devolución de cliente
                                            @break
                                    @endswitch
                                </td>

                                <td>
                                    {{ $ticket->sucursal?->nombre ?? 'Sin asignar' }}
                                </td>

                                <td>
                                    {{ $ticket->usuario?->name ?? 'Usuario no disponible' }}
                                </td>

                                <td>
                                    @switch($ticket->estado)
                                        @case('pendiente')
                                            <span class="badge bg-warning text-dark">
                                                Pendiente
                                            </span>
                                            @break

                                        @case('en_proceso')
                                            <span class="badge bg-info text-dark">
                                                En proceso
                                            </span>
                                            @break

                                        @case('cerrado')
                                            <span class="badge bg-success">
                                                Cerrado
                                            </span>
                                            @break
                                    @endswitch
                                </td>

                                <td>
                                    {{ $ticket->created_at->format('d/m/Y H:i') }}
                                </td>

                                <td>
                                    <a href="{{ route('tickets.show', $ticket) }}"
                                    class="btn btn-sm btn-outline-primary">
                                        <i class="bi bi-eye"></i> Ver detalle
                                    </a>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="6" class="text-center py-5">
                                    <i class="bi bi-inbox fs-1 text-muted"></i>
                                    <p class="text-muted mt-2 mb-0">
                                        No hay tickets registrados.
                                    </p>
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            <div class="d-flex justify-content-end mt-3">
                {{ $tickets->links() }}
            </div>

        </div>
    </div>

</div>
@endsection
