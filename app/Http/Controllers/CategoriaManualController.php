<?php

namespace App\Http\Controllers;

use App\Models\CategoriaManual;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class CategoriaManualController extends Controller
{
    public function index()
    {
        $categorias = CategoriaManual::withCount('manuales')
            ->orderBy('nombre')
            ->get();

        return view('manuales.categorias.index', compact('categorias'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'nombre' => [
                'required',
                'string',
                'max:255',
                'unique:categorias_manuales,nombre',
            ],
            'descripcion' => ['nullable', 'string'],
        ]);

        CategoriaManual::create([
            'nombre' => $request->nombre,
            'descripcion' => $request->descripcion,
            'activo' => true,
        ]);

        return redirect()
            ->route('manuales.categorias.index')
            ->with('success', 'Categoría creada correctamente.');
    }

    public function update(Request $request, CategoriaManual $categoriaManual)
    {
        $request->validate([
            'nombre' => [
                'required',
                'string',
                'max:255',
                Rule::unique('categorias_manuales', 'nombre')
                    ->ignore($categoriaManual->id),
            ],
            'descripcion' => ['nullable', 'string'],
        ]);

        $categoriaManual->update([
            'nombre' => $request->nombre,
            'descripcion' => $request->descripcion,
        ]);

        return redirect()
            ->route('manuales.categorias.index')
            ->with('success', 'Categoría actualizada correctamente.');
    }

    public function toggleActivo(CategoriaManual $categoriaManual)
    {
        $categoriaManual->update([
            'activo' => !$categoriaManual->activo,
        ]);

        return redirect()
            ->route('manuales.categorias.index')
            ->with('success', 'Estado de la categoría actualizado.');
    }
}
