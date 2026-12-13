<?php

namespace App\Http\Controllers;

use Illuminate\Auth\Events\PasswordReset;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Password;
use Illuminate\Support\Str;

class PasswordController extends Controller
{
    public function formularioCorreo()
    {
        return view('recuperar');
    }

    public function enviarEnlace(Request $request)
    {
        $request->validate([
            'correo' => ['required', 'email'],
        ]);

        Password::sendResetLink(
            ['correo' => $request->correo],
            function ($user, $token) {
                // Solo para desarrollo: deja el enlace visible en storage/logs/laravel.log
                Log::info('Enlace de restablecimiento: ' . url(route('password.reset', [
                    'token' => $token,
                    'email' => $user->correo,
                ], false)));

                $user->sendPasswordResetNotification($token);
            }
        );

        // Mismo mensaje exista o no el correo, para no revelar qué correos están registrados
        return back()->with('estado', 'Si el correo está registrado, te enviamos un enlace para restablecer tu contraseña.');
    }

    public function formularioRestablecer(Request $request, string $token)
    {
        return view('restablecer', [
            'token'  => $token,
            'correo' => $request->query('email'),
        ]);
    }

    public function restablecer(Request $request)
    {
        $request->validate([
            'token'    => ['required'],
            'correo'   => ['required', 'email'],
            'password' => ['required', 'string', 'min:8', 'regex:/[A-Z]/', 'regex:/[a-z]/', 'regex:/[0-9]/', 'confirmed'],
        ]);

        $estado = Password::reset(
            $request->only('correo', 'password', 'password_confirmation', 'token'),
            function ($user, $password) {
                $user->password = $password;
                $user->setRememberToken(Str::random(60));
                $user->save();

                event(new PasswordReset($user));
            }
        );

        if ($estado === Password::PASSWORD_RESET) {
            return redirect('/login')->with('exito', 'Contraseña actualizada. Ya puedes iniciar sesión.');
        }

        return back()
            ->withErrors(['correo' => 'El enlace no es válido o ya venció. Solicita uno nuevo.'])
            ->withInput($request->only('correo'));
    }
}