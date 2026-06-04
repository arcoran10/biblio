<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class BorrarSesionControlador extends Controller
{
    public function borrarSesion(Request $request)
    {

        Auth::logout();                    // Cierra sesión del usuario
        $request->session()->invalidate();  // Borra todos los datos de sesión
        $request->session()->regenerateToken(); // Genera un nuevo token CSRF seguro

        // Redirige a la página de inicio o login
        return redirect('/')->with('status', 'Sesión cerrada correctamente');
    }
}
