<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Database\QueryException;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class AdminController extends Controller
{
    private function soloAdmin(): void
    {
        abort_unless((int) Auth::user()->rol_id === 1, 403);
    }

    public function panel()
    {
        $this->soloAdmin();

        $roles = DB::table('roles')->pluck('nombre', 'id');
        $usuarios = User::orderBy('nombres')->get();

        return view('dashboard-admin', compact('usuarios', 'roles'));
    }

    public function eliminarUsuario(User $usuario)
    {
        $this->soloAdmin();

        if ((int) $usuario->rol_id === 1) {
            return redirect('/dashboard/admin')->with('error', 'No se puede eliminar a un administrador.');
        }

        try {
            $usuario->delete();
        } catch (QueryException $e) {
            return redirect('/dashboard/admin')->with('error', 'No se puede eliminar: el usuario tiene torneos u otros datos asociados.');
        }

        return redirect('/dashboard/admin')->with('exito', 'Usuario eliminado.');
    }
}