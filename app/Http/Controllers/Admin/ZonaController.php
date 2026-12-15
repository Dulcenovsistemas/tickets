<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Zona;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class ZonaController extends Controller
{
    public function index()
    {
        $zonas = Zona::withCount('sucursales')
            ->orderBy('nombre')
            ->paginate(10);

        return view('admin.zonas.index', compact('zonas'));
    }

    public function create()
    {
        return view('admin.zonas.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'nombre' => ['required', 'string', 'max:255', 'unique:zonas,nombre'],
            'descripcion' => ['nullable', 'string'],
        ]);

        Zona::create([
            'nombre' => $request->nombre,
            'descripcion' => $request->descripcion,
        ]);

        return redirect()
            ->route('zonas.index')
            ->with('success', 'Zona registrada correctamente.');
    }

    public function edit(Zona $zona)
    {
        return view('admin.zonas.edit', compact('zona'));
    }

    public function update(Request $request, Zona $zona)
    {
        $request->validate([
            'nombre' => [
                'required',
                'string',
                'max:255',
                Rule::unique('zonas', 'nombre')->ignore($zona->id),
            ],
            'descripcion' => ['nullable', 'string'],
        ]);

        $zona->update($request->only('nombre', 'descripcion'));

        return redirect()
            ->route('zonas.index')
            ->with('success', 'Zona actualizada correctamente.');
    }

    public function cambiarEstado(Zona $zona)
    {
        $zona->update([
            'activo' => !$zona->activo,
        ]);

        return back()->with(
            'success',
            'Estado de la zona actualizado correctamente.'
        );
    }
}
