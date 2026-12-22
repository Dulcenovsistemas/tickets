<?php

namespace App\Http\Controllers;

use App\Models\Manual;
use App\Models\CategoriaManual;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class ManualController extends Controller
{
    // Biblioteca de manuales
    public function index()
    {
        $manuales = Manual::with(['categoria', 'usuario'])
            ->where('activo', true)
            ->latest()
            ->get();

        return view('manuales.index', compact('manuales'));
    }

    // Formulario para registrar manual
    public function create()
    {
        $categorias = CategoriaManual::where('activo', true)
            ->orderBy('nombre')
            ->get();

        return view('manuales.create', compact('categorias'));
    }

    // Guardar manual
    public function store(Request $request)
    {
        $request->validate([
            'categoria_manual_id' => [
                'required',
                'exists:categorias_manuales,id',
            ],
            'titulo' => ['required', 'string', 'max:255'],
            'descripcion' => ['nullable', 'string'],
            'archivo' => ['required', 'file', 'mimes:pdf', 'max:20480'],
        ]);

        $ruta = $request->file('archivo')
            ->store('manuales', 'private');

        Manual::create([
            'categoria_manual_id' => $request->categoria_manual_id,
            'usuario_id' => auth()->id(),
            'titulo' => $request->titulo,
            'descripcion' => $request->descripcion,
            'archivo' => $ruta,
            'activo' => true,
        ]);

        return redirect()
            ->route('manuales.index')
            ->with('success', 'Manual registrado correctamente.');
    }

    // Formulario para editar manual
    public function edit(Manual $manual)
    {
        $categorias = CategoriaManual::where('activo', true)
            ->orWhere('id', $manual->categoria_manual_id)
            ->orderBy('nombre')
            ->get();

        return view('manuales.edit', compact('manual', 'categorias'));
    }

    // Actualizar manual
    public function update(Request $request, Manual $manual)
    {
        $request->validate([
            'categoria_manual_id' => [
                'required',
                'exists:categorias_manuales,id',
            ],
            'titulo' => ['required', 'string', 'max:255'],
            'descripcion' => ['nullable', 'string'],
            'archivo' => ['nullable', 'file', 'mimes:pdf', 'max:20480'],
        ]);

        $datos = [
            'categoria_manual_id' => $request->categoria_manual_id,
            'titulo' => $request->titulo,
            'descripcion' => $request->descripcion,
        ];

        if ($request->hasFile('archivo')) {

            if (Storage::disk('private')->exists($manual->archivo)) {
                Storage::disk('private')->delete($manual->archivo);
            }

            $datos['archivo'] = $request->file('archivo')
                ->store('manuales', 'private');
        }

        $manual->update($datos);

        return redirect()
            ->route('manuales.index')
            ->with('success', 'Manual actualizado correctamente.');
    }

    // Eliminar manual
    public function destroy(Manual $manual)
    {
        Storage::disk('private')->delete($manual->archivo);

        $manual->delete();

        return redirect()
            ->route('manuales.index')
            ->with('success', 'Manual eliminado correctamente.');
    }

    // Visualizar PDF
    public function show(Manual $manual)
    {
        abort_unless($manual->activo, 404);

        abort_unless(
            Storage::disk('private')->exists($manual->archivo),
            404
        );

        return Storage::disk('private')->response(
            $manual->archivo,
            null,
            [
                'Content-Type' => 'application/pdf',
                'Content-Disposition' => 'inline',
                'X-Content-Type-Options' => 'nosniff',
            ]
        );
    }
}
