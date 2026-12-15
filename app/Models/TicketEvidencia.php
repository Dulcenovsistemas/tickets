<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class TicketEvidencia extends Model
{
    protected $table = 'ticket_evidencias';

    protected $fillable = [
        'ticket_id',
        'tipo',
        'nombre_original',
        'ruta',
        'mime_type',
        'tamano',
        'usuario_id',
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