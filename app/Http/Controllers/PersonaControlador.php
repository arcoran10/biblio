<?php

namespace App\Http\Controllers;

use App\Models\Persona;
use App\Models\Libro;
use App\Models\PrestamoLibro;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;


// Comprobar ///////////////////////////////////////////////
class PersonaControlador extends Controller
{
    public function personaComprobar(Request $req)
    {
        $dni = $req->dni;
        $contrasenia = $req->contrasenia;

        $persona = Persona::where('dni', $dni)
            ->first();

        if (!$persona || !Hash::check($contrasenia, $persona->contrasenia)) {

            return view('welcome', [
                'mensaje' => 'Datos incorrectos'
            ]);
        }

        session()->put('persona', $persona);

        return redirect('/');
    }

    // Crear /////////////////////////////////////////////////////
    public function personaCrear(Request $req)
    {
        if ($req->has('cancelar')) {
            return view('welcome');
        }
        try {
            $usu = new Persona();
            $usu->dni = $req->dni;
            $usu->nombre = $req->nombre;
            $usu->apellidos = $req->apellidos;
            $usu->email = $req->email;
            $usu->edad = $req->edad;
            $usu->direccion = $req->direccion;
            $usu->poblacion = $req->poblacion;
            $usu->telefono = $req->telefono;
            $usu->rol = 'Usuario';
            $usu->contrasenia = Hash::make($req->contrasenia);
            $usu->save();

            session()->put('persona', $usu);

            return redirect('/');
        } catch (\Exception $e) {
            return view('persona_registro', ['mensaje' => 'El registro no fue insertado: ' . $e->getCode()]);
        }
    }

    // Editar ////////////////////////////////////////////////////
    public function personaEditar(Request $req)
    {
        $personaSesion = session()->get('persona');
        $dni = $personaSesion->dni;

        if ($req->has('editar')) {

            $users = Persona::where('dni', $dni)->first();

            // SOLO PRÉSTAMOS ACTIVOS
            $prestamos = PrestamoLibro::where('dni', $dni)
                ->where('estado', 'Prestado')
                ->whereNull('fecha_devolucion')
                ->get();

            // EXTRAER ISBN
            $isbnPrestados = [];

            foreach ($prestamos as $libPresUsu) {
                $isbnPrestados[] = $libPresUsu->isbn;
            }

            // LIBROS PRESTADOS REALES
            $librosPrestados = Libro::whereIn('isbn', $isbnPrestados)->get();

            return view('persona_editar', [
                'users' => $users,
                'librosPrestados' => $librosPrestados
            ]);
        }


        if ($req->has('modificar')) {
            $personaSesion = session()->get('persona');
            $dni = $personaSesion->dni;

            // Traer al usuario desde la BD
            $usu = Persona::where('dni', $dni)->first();

            if (!$usu) {
                return view('error', ['mensaje' => 'Usuario no encontrado']);
            }

            // Obtener datos del formulario
            $nombre = $req->get('nombre');
            $apellidos = $req->get('apellidos');
            $email = $req->get('email');
            $edad = $req->get('edad');
            $direccion = $req->get('direccion');
            $poblacion = $req->get('poblacion');
            $telefono = $req->get('telefono');
            $contrasenia = $req->get('contrasenia');

            // Actualizar campos
            $usu->nombre = $nombre;
            $usu->apellidos = $apellidos;
            // Solo actualizar contraseña si se ha ingresado
            if ($contrasenia) {
                $usu->contrasenia = Hash::make($contrasenia);
            }
            $usu->edad = $edad;
            $usu->direccion = $direccion;
            $usu->poblacion = $poblacion;
            $usu->telefono = $telefono;

            $usu->save();

            // Actualizamos la sesión
            session()->put('persona', $usu);

            // Devolver a la vista de edición
            $prestamos = PrestamoLibro::where('dni', $dni)
                ->where('estado', 'Prestado')
                ->whereNull('fecha_devolucion')
                ->get();
            $isbnPrestados = $prestamos->pluck('isbn')->toArray();
            $librosPrestados = Libro::whereIn('isbn', $isbnPrestados)->get();

            return view('persona_editar', ['users' => $usu, 'librosPrestados' => $librosPrestados]);
        }

        if ($req->has('eliminar')) {

           // comprobar préstamos activos
    $tienePrestamoActivo = PrestamoLibro::where('dni', $req->dni)
        ->whereNull('fecha_devolucion')
        ->exists();

    if ($tienePrestamoActivo) {

        return view('error', [
            'mensaje' => 'No se puede eliminar el usuario: tiene préstamos activos.'
        ]);
    }

    // eliminar usuario
    $eliminado = Persona::where('dni', $req->dni)->delete();

    if (!$eliminado) {

        return view('error', [
            'mensaje' => 'No se pudo eliminar el usuario.'
        ]);
        }
    }  

    // logout
    session()->forget('persona');
    session()->flush();

    return redirect('/');
}
}
