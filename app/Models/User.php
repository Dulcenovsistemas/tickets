<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Spatie\Permission\Traits\HasRoles;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;

class User extends Authenticatable
{
    use HasFactory, Notifiable, HasRoles;

    protected $fillable = [
        'name',
        'email',
        'password',
    ];

    protected $hidden = [
        'password',
        'remember_token',
    ];

    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'password' => 'hashed',
        ];
    }

    // Tickets creados por el usuario
    public function ticketsCreados(): HasMany
    {
        return $this->hasMany(Ticket::class, 'usuario_id');
    }

    // Tickets cerrados por el usuario
    public function ticketsCerrados(): HasMany
    {
        return $this->hasMany(Ticket::class, 'cerrado_por');
    }

    // Verificaciones realizadas como supervisor
    public function verificacionesTickets(): HasMany
    {
        return $this->hasMany(TicketVerificacion::class, 'supervisor_id');
    }

    // Evidencias que ha subido
    public function evidenciasTickets(): HasMany
    {
        return $this->hasMany(TicketEvidencia::class, 'usuario_id');
    }

    // Historial de acciones realizadas
    public function historialTickets(): HasMany
    {
        return $this->hasMany(TicketHistorial::class, 'usuario_id');
    }

    // Respuestas y comentarios registrados
    public function respuestasTickets(): HasMany
    {
        return $this->hasMany(TicketRespuesta::class, 'usuario_id');
    }

    // Zonas asignadas al supervisor
    public function zonasSupervisadas(): BelongsToMany
    {
        return $this->belongsToMany(Zona::class, 'supervisor_zona', 'user_id', 'zona_id')
            ->withTimestamps();
    }
    
    // Sucursales asignadas al usuario
    public function sucursalesAsignadas(): BelongsToMany
    {
        return $this->belongsToMany(
            Sucursal::class,
            'usuario_sucursal',
            'user_id',
            'sucursal_id'
        )->withTimestamps();
    }


    public function manuales()
    {
        return $this->hasMany(Manual::class, 'usuario_id');
    } 


}
