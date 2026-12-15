<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\User;
use App\Models\Zona;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Illuminate\Support\Facades\Hash;

class SupervisorController extends Controller
{
    public function index()
    {
        $supervisores = User::role('supervisor')
            ->with('zonasSupervisadas')
            ->orderBy('name')
            ->paginate(10);

        $totalZonas = Zona::where('activo', true)->count();

        return view('admin.supervisores.index', compact(
            'supervisores',
            'totalZonas'
        ));
    }

    public function create()
    {
        $zonas = Zona::where('activo', true)
            ->orderBy('nombre')
            ->get();

        return view('admin.supervisores.create', compact('zonas'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'email', 'max:255', 'unique:users,email'],
            'password' => ['required', 'string', 'min:8', 'confirmed'],
            'zonas' => ['required', 'array', 'min:1'],
            'zonas.*' => [
                'required',
                'distinct',
                Rule::exists('zonas', 'id')->where('activo', true),
            ],
        ], [
            'zonas.required' => 'Debes asignar al menos una zona.',
            'zonas.min' => 'Debes asignar al menos una zona.',
            'password.confirmed' => 'Las contraseñas no coinciden.',
        ]);

        $supervisor = User::create([
            'name' => $request->name,
            'email' => $request->email,
            'password' => Hash::make($request->password),
        ]);

        $supervisor->assignRole('supervisor');
        $supervisor->zonasSupervisadas()->sync($request->zonas);

        return redirect()
            ->route('supervisores.index')
            ->with('success', 'Supervisor registrado correctamente.');
    }

    public function edit(User $supervisor)
    {
        abort_unless($supervisor->hasRole('supervisor'), 404);

        $zonas = Zona::where('activo', true)
            ->orWhereIn('id', $supervisor->zonasSupervisadas()->pluck('zonas.id'))
            ->orderBy('nombre')
            ->get();

        $supervisor->load('zonasSupervisadas');

        return view('admin.supervisores.edit', compact(
            'supervisor',
            'zonas'
        ));
    }

    
    public function update(Request $request, User $supervisor)
    {
        abort_unless($supervisor->hasRole('supervisor'), 404);

        $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'email' => [
                'required',
                'email',
                'max:255',
                Rule::unique('users', 'email')->ignore($supervisor->id),
            ],
            'password' => ['nullable', 'string', 'min:8', 'confirmed'],
            'zonas' => ['required', 'array', 'min:1'],
            'zonas.*' => [
                'required',
                'distinct',
                Rule::exists('zonas', 'id')->where('activo', true),
            ],
        ], [
            'zonas.required' => 'Debes asignar al menos una zona.',
            'zonas.min' => 'Debes asignar al menos una zona.',
            'password.confirmed' => 'Las contraseñas no coinciden.',
        ]);

        $datos = [
            'name' => $request->name,
            'email' => $request->email,
        ];

        if ($request->filled('password')) {
            $datos['password'] = Hash::make($request->password);
        }

        $supervisor->update($datos);

        $supervisor->zonasSupervisadas()->sync($request->zonas);

        return redirect()
            ->route('supervisores.index')
            ->with('success', 'Supervisor actualizado correctamente.');
    }
}
