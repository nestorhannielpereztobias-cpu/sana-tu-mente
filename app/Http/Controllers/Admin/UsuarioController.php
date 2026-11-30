<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Illuminate\Validation\ValidationException;

class UsuarioController extends Controller
{
    public function index(Request $request)
    {
        $q = trim((string) $request->query('q'));
        $rol = $request->query('rol');
        $estado = $request->query('estado');

        $usuarios = User::query()
            ->when($q !== '', fn ($query) => $query->where(function ($w) use ($q) {
                $w->where('name', 'like', "%{$q}%")->orWhere('email', 'like', "%{$q}%");
            }))
            ->when(in_array($rol, User::ROLES, true), fn ($query) => $query->where('rol', $rol))
            ->when($estado === 'activo', fn ($query) => $query->where('activo', true))
            ->when($estado === 'inactivo', fn ($query) => $query->where('activo', false))
            ->orderBy('name')
            ->paginate(10)
            ->withQueryString();

        return view('admin.users.index', compact('usuarios', 'q', 'rol', 'estado'));
    }

    public function edit(User $usuario)
    {
        return view('admin.users.form', ['item' => $usuario]);
    }

    public function update(Request $request, User $usuario)
    {
        $datos = $request->validate([
            'rol' => ['required', Rule::in(User::ROLES)],
        ]);
        $activo = $request->boolean('activo');

        if ($usuario->id === $request->user()->id) {
            throw ValidationException::withMessages([
                'rol' => 'No puedes cambiar tu propio rol ni desactivar tu cuenta.',
            ]);
        }

        // Nunca debe quedar el sistema sin un administrador activo
        if ($usuario->esAdministrador() && ($datos['rol'] !== 'administrador' || ! $activo)) {
            $otros = User::where('rol', 'administrador')
                ->where('activo', true)
                ->where('id', '!=', $usuario->id)
                ->count();

            if ($otros === 0) {
                throw ValidationException::withMessages([
                    'rol' => 'Debe existir al menos un administrador activo.',
                ]);
            }
        }

        $usuario->rol = $datos['rol'];
        $usuario->activo = $activo;
        $usuario->save();

        return redirect()->route('admin.users.index')->with('ok', 'Usuario actualizado.');
    }
}