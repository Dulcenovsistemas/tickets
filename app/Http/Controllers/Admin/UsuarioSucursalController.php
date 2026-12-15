<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\User;
use App\Models\Sucursal;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Illuminate\Support\Facades\Hash;

class UsuarioSucursalController extends Controller
{
    public function index()
    {
        $usuarios = User::role('sucursal')
            ->with('sucursalesAsignadas')
            ->orderBy('name')
            ->paginate(10);

        $totalSucursales = Sucursal::where('activo', true)->count();

        return view('admin.usuarios-sucursal.index', compact(
            'usuarios',
            'totalSucursales'
        ));
    }

    public function create()
    {
        $sucursales = Sucursal::where('activo', true)
            ->with('zona')
            ->orderBy('nombre')
            ->get();

        return view('admin.usuarios-sucursal.create', compact('sucursales'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'email', 'max:255', 'unique:users,email'],
            'password' => ['required', 'string', 'min:8', 'confirmed'],
            'sucursales' => ['required', 'array', 'min:1'],
            'sucursales.*' => [
                'required',
                'distinct',
                Rule::exists('sucursales', 'id')->where('activo', true),
            ],
        ], [
            'sucursales.required' => 'Debes asignar al menos una sucursal.',
            'sucursales.min' => 'Debes asignar al menos una sucursal.',
            'password.confirmed' => 'Las contraseñas no coinciden.',
        ]);

        $usuario = User::create([
            'name' => $request->name,
            'email' => $request->email,
            'password' => Hash::make($request->password),
        ]);

        $usuario->assignRole('sucursal');

        $usuario->sucursalesAsignadas()->sync($request->sucursales);

        return redirect()
            ->route('usuarios-sucursal.index')
            ->with('success', 'Usuario de sucursal registrado correctamente.');
    }

    public function edit(User $usuarioSucursal)
    {
        abort_unless($usuarioSucursal->hasRole('sucursal'), 404);

        $sucursales = Sucursal::where('activo', true)
            ->orWhereIn(
                'id',
                $usuarioSucursal->sucursalesAsignadas()->pluck('sucursales.id')
            )
            ->with('zona')
            ->orderBy('nombre')
            ->get();

        $usuarioSucursal->load('sucursalesAsignadas');

        return view('admin.usuarios-sucursal.edit', compact(
            'usuarioSucursal',
            'sucursales'
        ));
    }

    public function update(Request $request, User $usuarioSucursal)
    {
        abort_unless($usuarioSucursal->hasRole('sucursal'), 404);

        $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'email' => [
                'required',
                'email',
                Rule::unique('users', 'email')->ignore($usuarioSucursal->id),
            ],
            'password' => ['nullable', 'string', 'min:8', 'confirmed'],
            'sucursales' => ['required', 'array', 'min:1'],
            'sucursales.*' => [
                'required',
                'distinct',
                Rule::exists('sucursales', 'id')->where('activo', true),
            ],
        ], [
            'sucursales.required' => 'Debes asignar al menos una sucursal.',
            'sucursales.min' => 'Debes asignar al menos una sucursal.',
            'password.confirmed' => 'Las contraseñas no coinciden.',
        ]);

        $datos = [
            'name' => $request->name,
            'email' => $request->email,
        ];

        if ($request->filled('password')) {
            $datos['password'] = Hash::make($request->password);
        }

        $usuarioSucursal->update($datos);

        $usuarioSucursal->sucursalesAsignadas()->sync($request->sucursales);

        return redirect()
            ->route('usuarios-sucursal.index')
            ->with('success', 'Usuario de sucursal actualizado correctamente.');
    }
}
