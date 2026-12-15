<?php

namespace App\Http\Controllers;

use App\Models\Ticket;
use App\Models\Sucursal;
use App\Models\TicketEvidencia;
use App\Models\TicketHistorial;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;

class TicketController extends Controller
{
    /**
     * Mostrar tickets según los permisos del usuario.
     */
    public function index()
    {
        $usuario = auth()->user();

        $tickets = Ticket::with(['sucursal', 'usuario'])
            ->when($usuario->hasRole('supervisor'), function ($query) use ($usuario) {
                $zonas = $usuario->zonasSupervisadas()->pluck('zonas.id');

                $query->whereHas('sucursal', function ($subquery) use ($zonas) {
                    $subquery->whereIn('zona_id', $zonas);
                });
            })
            ->when($usuario->hasRole('sucursal'), function ($query) use ($usuario) {
                $sucursales = $usuario->sucursalesAsignadas()
                    ->pluck('sucursales.id');

                $query->whereIn('sucursal_id', $sucursales);
            })
            ->latest()
            ->paginate(15);

        return view('tickets.index', compact('tickets'));
    }

    /**
     * Mostrar formulario de creación.
     */
    public function create()
    {
        $usuario = auth()->user();

        if ($usuario->hasAnyRole(['admin', 'redes'])) {
            $sucursales = Sucursal::with('zona')
                ->where('activo', true)
                ->orderBy('nombre')
                ->get();
        } else {
            $sucursales = $usuario->sucursalesAsignadas()
                ->where('sucursales.activo', true)
                ->with('zona')
                ->orderBy('nombre')
                ->get();
        }

        return view('tickets.create', compact('sucursales'));
    }

    /**
     * Guardar un nuevo ticket.
     */
    public function store(Request $request)
    {
        $usuario = auth()->user();

        $reglas = [
            'tipo' => [
                'required',
                Rule::in([
                    'queja_redes',
                    'queja_sucursal',
                    'merma',
                    'devolucion_cliente',
                ]),
            ],

            'producto_reclamado' => ['required', 'string', 'max:255'],
            'fecha_hora_compra' => ['nullable', 'date'],
            'reporte_oportuno' => ['nullable', 'boolean'],
            'condiciones_conservacion' => ['nullable', 'string'],
            'identificacion_producto' => ['nullable', 'string'],

            'nombre' => ['required', 'string', 'max:255'],
            'telefono' => ['nullable', 'string', 'max:30'],
            'correo' => ['nullable', 'email', 'max:255'],

            'reporte' => ['required', 'string'],
            'respuesta' => ['required', 'string'],

            'plataforma' => [
                'nullable',
                'required_if:tipo,queja_redes',
                'string',
                'max:255',
            ],

            'presencial' => ['nullable', 'boolean'],

            'comprobante' => [
                'nullable',
                'required_if:tipo,devolucion_cliente',
                'file',
                'mimes:jpg,jpeg,png,webp,pdf',
                'max:10240',
            ],

            'evidencias' => ['nullable', 'array', 'max:10'],
            'evidencias.*' => [
                'image',
                'mimes:jpg,jpeg,png,webp',
                'max:5120',
            ],
        ];

        // Validar sucursal según el rol.
        if ($usuario->hasRole('sucursal')) {
            $sucursalesPermitidas = $usuario->sucursalesAsignadas()
                ->where('sucursales.activo', true)
                ->pluck('sucursales.id')
                ->toArray();

            $reglas['sucursal_id'] = [
                'required',
                'integer',
                Rule::in($sucursalesPermitidas),
            ];
        } else {
            $reglas['sucursal_id'] = [
                'nullable',
                'integer',
                Rule::exists('sucursales', 'id')
                    ->where('activo', true),
            ];
        }

        $datos = $request->validate($reglas);

        // Evitar guardar campos que no corresponden al tipo.
        if ($datos['tipo'] !== 'queja_redes') {
            $datos['plataforma'] = null;
        }

        if (!in_array($datos['tipo'], ['queja_sucursal', 'devolucion_cliente'])) {
            $datos['presencial'] = null;
        }

        if ($datos['tipo'] === 'merma') {
            $datos['telefono'] = null;
            $datos['correo'] = null;
        }

        $archivosGuardados = [];

        try {
            DB::transaction(function () use (
                $datos,
                $request,
                $usuario,
                &$archivosGuardados
            ) {
                // Crear ticket con folio temporal único.
                $ticket = Ticket::create([
                    'folio' => 'TMP-' . Str::uuid(),
                    'tipo' => $datos['tipo'],
                    'sucursal_id' => $datos['sucursal_id'] ?? null,
                    'usuario_id' => $usuario->id,
                    'plataforma' => $datos['plataforma'] ?? null,
                    'presencial' => $datos['presencial'] ?? null,
                    'producto_reclamado' => $datos['producto_reclamado'],
                    'fecha_hora_compra' => $datos['fecha_hora_compra'] ?? null,
                    'reporte_oportuno' => $datos['reporte_oportuno'] ?? null,
                    'condiciones_conservacion' => $datos['condiciones_conservacion'] ?? null,
                    'identificacion_producto' => $datos['identificacion_producto'] ?? null,
                    'nombre' => $datos['nombre'],
                    'telefono' => $datos['telefono'] ?? null,
                    'correo' => $datos['correo'] ?? null,
                    'reporte' => $datos['reporte'],
                    'respuesta' => $datos['respuesta'],
                    'estado' => 'pendiente',
                ]);

                // Generar folio definitivo.
                $ticket->update([
                    'folio' => 'TK-' . now()->format('Y') . '-' .
                        str_pad($ticket->id, 6, '0', STR_PAD_LEFT),
                ]);

                // Guardar fotografías.
                if ($request->hasFile('evidencias')) {
                    foreach ($request->file('evidencias') as $archivo) {
                        $ruta = $archivo->store(
                            "tickets/{$ticket->id}/fotografias",
                            'public'
                        );

                        $archivosGuardados[] = $ruta;

                        TicketEvidencia::create([
                            'ticket_id' => $ticket->id,
                            'tipo' => 'fotografia',
                            'nombre_original' => $archivo->getClientOriginalName(),
                            'ruta' => $ruta,
                            'mime_type' => $archivo->getMimeType(),
                            'tamano' => $archivo->getSize(),
                            'usuario_id' => $usuario->id,
                        ]);
                    }
                }

                // Guardar comprobante de compra.
                if ($request->hasFile('comprobante')) {
                    $archivo = $request->file('comprobante');

                    $ruta = $archivo->store(
                        "tickets/{$ticket->id}/comprobantes",
                        'public'
                    );

                    $archivosGuardados[] = $ruta;

                    TicketEvidencia::create([
                        'ticket_id' => $ticket->id,
                        'tipo' => 'comprobante',
                        'nombre_original' => $archivo->getClientOriginalName(),
                        'ruta' => $ruta,
                        'mime_type' => $archivo->getMimeType(),
                        'tamano' => $archivo->getSize(),
                        'usuario_id' => $usuario->id,
                    ]);
                }

                // Registrar movimiento inicial en el historial.
                TicketHistorial::create([
                    'ticket_id' => $ticket->id,
                    'usuario_id' => $usuario->id,
                    'accion' => 'ticket_creado',
                    'estado_anterior' => null,
                    'estado_nuevo' => 'pendiente',
                    'descripcion' => 'Registro inicial del ticket.',
                ]);
            });

        } catch (\Throwable $e) {
            // Eliminar archivos si ocurrió un error durante el registro.
            foreach ($archivosGuardados as $ruta) {
                Storage::disk('public')->delete($ruta);
            }

            throw $e;
        }

        return redirect()
            ->route('tickets.index')
            ->with('success', 'Ticket registrado correctamente.');
    }



    /**
     * Mostrar el detalle de un ticket.
     */
    public function show(Ticket $ticket)
    {
        $usuario = auth()->user();

        // Administrador y Redes tienen acceso global.
        if (!$usuario->hasAnyRole(['admin', 'redes'])) {

            // Supervisor: solamente tickets de sus zonas.
            if ($usuario->hasRole('supervisor')) {

                $zonas = $usuario->zonasSupervisadas()
                    ->pluck('zonas.id');

                $tieneAcceso = $ticket->sucursal()
                    ->whereIn('zona_id', $zonas)
                    ->exists();

            }
            // Sucursal: solamente tickets de sus sucursales.
            elseif ($usuario->hasRole('sucursal')) {

                $sucursales = $usuario->sucursalesAsignadas()
                    ->pluck('sucursales.id');

                $tieneAcceso = in_array(
                    $ticket->sucursal_id,
                    $sucursales->toArray()
                );

            } else {
                $tieneAcceso = false;
            }

            abort_unless($tieneAcceso, 403);
        }

        // Cargar información relacionada.
        $ticket->load([
            'sucursal.zona',
            'usuario',
            'usuarioCierre',
            'evidencias.usuario',
            'verificaciones.supervisor',
            'historial.usuario',
            'respuestas.usuario',
        ]);

        return view('tickets.show', compact('ticket'));
    }


    /**
     * Registrar una verificación del ticket.
     */
    public function verificar(Request $request, Ticket $ticket)
    {
        $usuario = auth()->user();

        // Solo administrador o supervisor pueden verificar.
        abort_unless(
            $usuario->hasAnyRole(['admin', 'supervisor']),
            403
        );

        // El ticket debe estar abierto.
        abort_if($ticket->estado === 'cerrado', 403, 'Este ticket ya está cerrado.');

        // El supervisor solo puede verificar tickets de sus zonas.
        if ($usuario->hasRole('supervisor') && !$usuario->hasRole('admin')) {

            $zonas = $usuario->zonasSupervisadas()
                ->pluck('zonas.id');

            $tieneAcceso = $ticket->sucursal()
                ->whereIn('zona_id', $zonas)
                ->exists();

            abort_unless($tieneAcceso, 403);
        }

        $datos = $request->validate([
            'resultado' => [
                'required',
                Rule::in(['coincide', 'no_coincide', 'no_verificado']),
            ],
            'cliente_contactado' => ['required', 'boolean'],
            'observaciones' => ['required', 'string', 'min:5'],
        ]);

        DB::transaction(function () use ($ticket, $usuario, $datos) {

            // Registrar la verificación.
            $ticket->verificaciones()->create([
                'supervisor_id' => $usuario->id,
                'resultado' => $datos['resultado'],
                'cliente_contactado' => $datos['cliente_contactado'],
                'observaciones' => $datos['observaciones'],
                'fecha_verificacion' => now(),
            ]);

            $estadoAnterior = $ticket->estado;

            // Si estaba pendiente, pasa a en proceso.
            if ($ticket->estado === 'pendiente') {
                $ticket->update([
                    'estado' => 'en_proceso',
                ]);
            }

            // Registrar movimiento en el historial.
            TicketHistorial::create([
                'ticket_id' => $ticket->id,
                'usuario_id' => $usuario->id,
                'accion' => 'verificacion_registrada',
                'estado_anterior' => $estadoAnterior,
                'estado_nuevo' => $ticket->fresh()->estado,
                'descripcion' => 'Resultado: ' .
                    str_replace('_', ' ', $datos['resultado']) .
                    '. Cliente contactado: ' .
                    ($datos['cliente_contactado'] ? 'Sí' : 'No') .
                    '. Observaciones: ' . $datos['observaciones'],
            ]);
        });

        return redirect()
            ->route('tickets.show', $ticket)
            ->with('success', 'La verificación se registró correctamente.');
    }



    /**
     * Cerrar un ticket y registrar su solución definitiva.
     */
    public function cerrar(Request $request, Ticket $ticket)
    {
        $usuario = auth()->user();

        // Solo administrador o supervisor pueden cerrar.
        abort_unless(
            $usuario->hasAnyRole(['admin', 'supervisor']),
            403
        );

        // Validar que el supervisor tenga acceso a la zona.
        if ($usuario->hasRole('supervisor') && !$usuario->hasRole('admin')) {

            $zonas = $usuario->zonasSupervisadas()
                ->pluck('zonas.id');

            $tieneAcceso = $ticket->sucursal()
                ->whereIn('zona_id', $zonas)
                ->exists();

            abort_unless($tieneAcceso, 403);
        }

        $datos = $request->validate([
            'solucion_cierre' => [
                'required',
                'string',
                'min:10',
                'max:10000',
            ],
        ], [
            'solucion_cierre.required' => 'Debes explicar la solución final.',
            'solucion_cierre.min' => 'La solución debe tener al menos 10 caracteres.',
        ]);

        DB::transaction(function () use ($ticket, $usuario, $datos) {

            // Volver a consultar y bloquear el ticket durante el cierre.
            $ticketBloqueado = Ticket::whereKey($ticket->id)
                ->lockForUpdate()
                ->firstOrFail();

            abort_if(
                $ticketBloqueado->estado === 'cerrado',
                403,
                'Este ticket ya se encuentra cerrado.'
            );

            $estadoAnterior = $ticketBloqueado->estado;

            $ticketBloqueado->update([
                'estado' => 'cerrado',
                'cerrado_por' => $usuario->id,
                'solucion_cierre' => $datos['solucion_cierre'],
                'fecha_cierre' => now(),
            ]);

            TicketHistorial::create([
                'ticket_id' => $ticketBloqueado->id,
                'usuario_id' => $usuario->id,
                'accion' => 'ticket_cerrado',
                'estado_anterior' => $estadoAnterior,
                'estado_nuevo' => 'cerrado',
                'descripcion' => 'Solución final: ' . $datos['solucion_cierre'],
            ]);
        });

        return redirect()
            ->route('tickets.show', $ticket)
            ->with('success', 'El ticket se cerró correctamente.');
    }



}
