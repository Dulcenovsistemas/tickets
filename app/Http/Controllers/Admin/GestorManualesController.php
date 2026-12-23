<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Illuminate\Support\Facades\Hash;

class GestorManualesController extends Controller
{
    public function index()
    {
        $gestores = User::role('gestor_manuales')
            ->orderBy('name')
            ->paginate(10);

        return view('admin.gestores-manuales.index', compact(
            'gestores'
        ));
    }

    public function create()
    {
        return view('admin.gestores-manuales.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'email' => [
                'required',
                'email',
                'max:255',
                'unique:users,email',
            ],
            'password' => [
                'required',
                'string',
                'min:8',
                'confirmed',
            ],
        ], [
            'password.confirmed' => 'Las contraseñas no coinciden.',
        ]);

        $gestor = User::create([
            'name' => $request->name,
            'email' => $request->email,
            'password' => Hash::make($request->password),
        ]);

        $gestor->assignRole('gestor_manuales');

        return redirect()
            ->route('gestores-manuales.index')
            ->with('success', 'Gestor de manuales registrado correctamente.');
    }

    public function edit(User $gestor)
    {
        abort_unless($gestor->hasRole('gestor_manuales'), 404);

        return view('admin.gestores-manuales.edit', compact(
            'gestor'
        ));
    }

    public function update(Request $request, User $gestor)
    {
        abort_unless($gestor->hasRole('gestor_manuales'), 404);

        $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'email' => [
                'required',
                'email',
                'max:255',
                Rule::unique('users', 'email')->ignore($gestor->id),
            ],
            'password' => [
                'nullable',
                'string',
                'min:8',
                'confirmed',
            ],
        ], [
            'password.confirmed' => 'Las contraseñas no coinciden.',
        ]);

        $datos = [
            'name' => $request->name,
            'email' => $request->email,
        ];

        if ($request->filled('password')) {
            $datos['password'] = Hash::make($request->password);
        }

        $gestor->update($datos);

        return redirect()
            ->route('gestores-manuales.index')
            ->with('success', 'Gestor de manuales actualizado correctamente.');
    }
}
