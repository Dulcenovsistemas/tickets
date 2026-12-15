<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class TicketVerificacion extends Model
{
    protected $table = 'ticket_verificaciones';

    protected $fillable = [
        'ticket_id',
        'supervisor_id',
        'resultado',
        'cliente_contactado',
        'observaciones',
        'fecha_verificacion',
    ];

    protected function casts(): array
    {
        return [
            'cliente_contactado' => 'boolean',
            'fecha_verificacion' => 'datetime',
        ];
    }

    public function ticket(): BelongsTo
    {
        return $this->belongsTo(Ticket::class);
    }

    public function supervisor(): BelongsTo
    {
        return $this->belongsTo(User::class, 'supervisor_id');
    }
}