<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;

class AuthController extends Controller
{
    public function mostrarRegistro()
    {
        return view('registro');
    }

    public function registrar(Request $request)
    {
        $datos = $request->validate([
            'nombres'   => ['required', 'string', 'max:100'],
            'apellidos' => ['required', 'string', 'max:100'],
            'correo'    => ['required', 'email', 'max:150', 'unique:usuarios,correo'],
            'telefono'  => ['required', 'string', 'max:25'],
            'password'  => ['required', 'string', 'min:8', 'regex:/[A-Z]/', 'regex:/[a-z]/', 'regex:/[0-9]/', 'confirmed'],
            'rol'       => ['required', Rule::in(['jugador', 'organizador', 'arbitro', 'entrenador'])],
        ]);

        $rolId = DB::table('roles')->where('nombre', $datos['rol'])->value('id');

        User::create([
            'rol_id'    => $rolId,
            'nombres'   => $datos['nombres'],
            'apellidos' => $datos['apellidos'],
            'correo'    => $datos['correo'],
            'telefono'  => $datos['telefono'],
            'password'  => $datos['password'],
        ]);

        return redirect('/login')->with('exito', 'Cuenta creada. Ya puedes iniciar sesión.');
    }

    public function mostrarLogin()
    {
        return view('login');
    }

    public function login(Request $request)
    {
        $datos = $request->validate([
            'correo'   => ['required', 'email'],
            'password' => ['required'],
        ]);

        $entro = Auth::attempt([
            'correo'   => $datos['correo'],
            'password' => $datos['password'],
            'estado'   => 'activo',
        ]);

        if (!$entro) {
            return back()
                ->withErrors(['correo' => 'Correo o contraseña incorrectos.'])
                ->onlyInput('correo');
        }

        $request->session()->regenerate();

        $rol = DB::table('roles')->where('id', Auth::user()->rol_id)->value('nombre');

        $destinos = [
            'administrador' => '/dashboard/admin',
            'organizador'   => '/dashboard/organizador',
            'arbitro'       => '/dashboard/arbitro',
            'entrenador'    => '/dashboard/entrenador',
            'jugador'       => '/dashboard/jugador',
        ];

        return redirect($destinos[$rol] ?? '/');
    }

    public function logout(Request $request)
    {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect('/login');
    }
}