<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class CategoriaManual extends Model
{
    protected $table = 'categorias_manuales';

    protected $fillable = [
        'nombre',
        'descripcion',
        'activo',
    ];

    protected $casts = [
        'activo' => 'boolean',
    ];

    public function manuales(): HasMany
    {
        return $this->hasMany(Manual::class, 'categoria_manual_id');
    }
}
