<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Sucursal;
use App\Models\Zona;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class SucursalController extends Controller
{
    public function index(Request $request)
    {
        $query = Sucursal::with('zona');

        if ($request->filled('zona_id')) {
            $query->where('zona_id', $request->zona_id);
        }

        $sucursales = $query
            ->orderBy('nombre')
            ->paginate(10)
            ->withQueryString();

        $zonas = Zona::orderBy('nombre')->get();

        return view('admin.sucursales.index', compact(
            'sucursales',
            'zonas'
        ));
    }

    public function create()
    {
        $zonas = Zona::where('activo', true)
            ->orderBy('nombre')
            ->get();

        return view('admin.sucursales.create', compact('zonas'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'zona_id' => [
                'required',
                Rule::exists('zonas', 'id')->where('activo', true),
            ],
            'nombre' => ['required', 'string', 'max:150'],
            'codigo' => ['required', 'string', 'max:50', 'unique:sucursales,codigo'],
            'direccion' => ['nullable', 'string', 'max:255'],
            'telefono' => ['nullable', 'string', 'max:20'],
        ]);

        Sucursal::create([
            'zona_id' => $request->zona_id,
            'nombre' => $request->nombre,
            'codigo' => $request->codigo,
            'direccion' => $request->direccion,
            'telefono' => $request->telefono,
            'activo' => true,
        ]);

        return redirect()
            ->route('sucursales.index', ['zona_id' => $request->zona_id])
            ->with('success', 'Sucursal registrada correctamente.');
    }

    public function edit(Sucursal $sucursal)
    {
        $zonas = Zona::where('activo', true)
            ->orWhere('id', $sucursal->zona_id)
            ->orderBy('nombre')
            ->get();

        return view('admin.sucursales.edit', compact(
            'sucursal',
            'zonas'
        ));
    }

    public function update(Request $request, Sucursal $sucursal)
    {
        $request->validate([
            'zona_id' => [
                'required',
                Rule::exists('zonas', 'id')->where('activo', true),
            ],
            'nombre' => ['required', 'string', 'max:150'],
            'codigo' => [
                'required',
                'string',
                'max:50',
                Rule::unique('sucursales', 'codigo')->ignore($sucursal->id),
            ],
            'direccion' => ['nullable', 'string', 'max:255'],
            'telefono' => ['nullable', 'string', 'max:20'],
        ]);

        $sucursal->update($request->only([
            'zona_id',
            'nombre',
            'codigo',
            'direccion',
            'telefono',
        ]));

        return redirect()
            ->route('sucursales.index', ['zona_id' => $sucursal->zona_id])
            ->with('success', 'Sucursal actualizada correctamente.');
    }

    public function cambiarEstado(Sucursal $sucursal)
    {
        $sucursal->update([
            'activo' => !$sucursal->activo,
        ]);

        return back()->with(
            'success',
            'Estado de la sucursal actualizado correctamente.'
        );
    }
}
