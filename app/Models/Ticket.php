<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Ticket extends Model
{
    protected $fillable = [
        'folio',
        'tipo',
        'sucursal_id',
        'usuario_id',
        'plataforma',
        'presencial',
        'producto_reclamado',
        'fecha_hora_compra',
        'reporte_oportuno',
        'condiciones_conservacion',
        'identificacion_producto',
        'nombre',
        'telefono',
        'correo',
        'reporte',
        'respuesta',
        'estado',
        'cerrado_por',
        'solucion_cierre',
        'fecha_cierre',
    ];

    protected function casts(): array
    {
        return [
            'presencial' => 'boolean',
            'reporte_oportuno' => 'boolean',
            'fecha_hora_compra' => 'datetime',
            'fecha_cierre' => 'datetime',
        ];
    }

    public function sucursal(): BelongsTo
    {
        return $this->belongsTo(Sucursal::class);
    }

    public function usuario(): BelongsTo
    {
        return $this->belongsTo(User::class, 'usuario_id');
    }

    public function usuarioCierre(): BelongsTo
    {
        return $this->belongsTo(User::class, 'cerrado_por');
    }

    public function evidencias(): HasMany
    {
        return $this->hasMany(TicketEvidencia::class);
    }

    public function verificaciones(): HasMany
    {
        return $this->hasMany(TicketVerificacion::class);
    }

    public function historial(): HasMany
    {
        return $this->hasMany(TicketHistorial::class);
    }

    public function respuestas(): HasMany
    {
        return $this->hasMany(TicketRespuesta::class);
    }
}
