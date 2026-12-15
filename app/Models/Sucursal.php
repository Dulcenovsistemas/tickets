<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;

class Sucursal extends Model
{

     protected $table = 'sucursales';
     
    protected $fillable = [
        'zona_id',
        'nombre',
        'codigo',
        'direccion',
        'telefono',
        'activo',
    ];

    protected function casts(): array
    {
        return [
            'activo' => 'boolean',
        ];
    }

    public function zona(): BelongsTo
    {
        return $this->belongsTo(Zona::class);
    }

    // Usuarios asignados a esta sucursal
    public function usuariosAsignados(): BelongsToMany
    {
        return $this->belongsToMany(
            User::class,
            'usuario_sucursal',
            'sucursal_id',
            'user_id'
        )->withTimestamps();
    }

    
}
