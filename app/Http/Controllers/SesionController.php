<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class SesionController extends Controller
{
    public function mostrarLogin()
    {
        return view('auth.login');
    }

    public function login(Request $request)
    {
        $datos = $request->validate([
            'email' => 'required|email',
            'password' => 'required',
        ]);

        $ok = Auth::attempt(
            ['email' => $datos['email'], 'password' => $datos['password'], 'activo' => true],
            $request->boolean('recordar')
        );

        if (! $ok) {
            return back()->withErrors(['credenciales' => 'Correo o contraseña incorrectos, o la cuenta está desactivada.'])
                ->onlyInput('email');
        }

        $request->session()->regenerate();

        return redirect()->intended(route('home'));
    }

    public function mostrarRegistro()
    {
        return view('auth.register');
    }

    public function registrar(Request $request)
    {
        $datos = $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|max:255|unique:users,email',
            'password' => 'required|string|min:8|confirmed',
        ]);

        // El rol nunca viene del formulario: todo registro nace como paciente
        $user = new User();
        $user->name = $datos['name'];
        $user->email = $datos['email'];
        $user->password = $datos['password'];
        $user->rol = 'paciente';
        $user->activo = true;
        $user->save();

        Auth::login($user);
        $request->session()->regenerate();

        return redirect()->intended(route('home'));
    }

    public function salir(Request $request)
    {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('home');
    }
}