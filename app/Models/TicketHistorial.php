<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class TicketHistorial extends Model
{
    protected $table = 'ticket_historial';

    protected $fillable = [
        'ticket_id',
        'usuario_id',
        'accion',
        'estado_anterior',
        'estado_nuevo',
        'descripcion',
    ];

    public function ticket(): BelongsTo
    {
        return $this->belongsTo(Ticket::class);
    }

    public function usuario(): BelongsTo
    {
        return $this->belongsTo(User::class, 'usuario_id');
    }
}