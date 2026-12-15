<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;

class Zona extends Model
{
    protected $fillable = [
        'nombre',
        'descripcion',
        'activo',
    ];

    protected function casts(): array
    {
        return [
            'activo' => 'boolean',
        ];
    }

    public function sucursales(): HasMany
    {
        return $this->hasMany(Sucursal::class);
    }

    // Supervisores asignados a esta zona
    public function supervisores(): BelongsToMany
    {
        return $this->belongsToMany(User::class, 'supervisor_zona', 'zona_id', 'user_id')
            ->withTimestamps();
    }
}
