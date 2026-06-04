<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Libro;
use App\Models\Persona;
use App\Models\PrestamoLibro;
use Carbon\Carbon;

class LibroControlador extends Controller
{
   
    // CARGAR VISTA PRINCIPAL ///////////////////////////////////////////////////////////////   
    public function libroComprobar(Request $req)
    {
        $persona = session()->get('persona');

        if (!$persona || $persona->rol !== 'Administrador') {
            return view('error', ['mensaje' => 'Acceso denegado']);
        }

        $books = Libro::all();

        $libroBuscado = null;

        if ($req->has('buscar')) {
            $libroBuscado = Libro::where('isbn', $req->isbn_buscar)->first();
        }

        return view('libro_registro', [
            'books' => $books,
            'libroBuscado' => $libroBuscado
        ]);
    }

    
    // CREAR LIBRO /////////////////////////////////////////////////////////////    
    public function libroCrear(Request $req)
    {
        if ($req->has('cancelar')) {
            return redirect()->route('libro_registro');
        }

        Libro::create([
            'isbn' => $req->isbn,
            'titulo' => $req->titulo,
            'autor' => $req->autor,
            'editorial' => $req->editorial,
            'formato' => $req->formato,
            'publicacion_anio' => $req->publicacion_anio,
            'edicion_anio' => $req->edicion_anio,
            'edicion_numero' => $req->edicion_numero,
            'genero' => $req->genero,
            'subgenero' => $req->subgenero
        ]);

        return redirect()->route('libro_registro');
    }


   
    // MODIFICAR LIBRO ///////////////////////////////////////////////////////////   
    public function libroEditar(Request $req)
    {
        $libro = Libro::where('isbn', $req->isbn)->first();

        if (!$libro) {
            return redirect()->back()->with('error', 'Libro no encontrado');
        }

        $libro->update([
            'titulo' => $req->titulo,
            'autor' => $req->autor,
            'editorial' => $req->editorial,
            'formato' => $req->formato,
            'publicacion_anio' => $req->publicacion_anio,
            'edicion_anio' => $req->edicion_anio,
            'edicion_numero' => $req->edicion_numero,
            'genero' => $req->genero,
            'subgenero' => $req->subgenero
        ]);

        return redirect()->route('libro_registro');
    }

  
    // ELIMINAR LIBRO //////////////////////////////////////////////////////   
   public function libroEliminar(Request $req)
    {
        // 1. Comprobar si el libro tiene préstamos activos
        $tienePrestamoActivo = PrestamoLibro::where('isbn', $req->isbn)
            ->whereNull('fecha_devolucion')
            ->exists();

        if ($tienePrestamoActivo) {
            return view('error', [
                'mensaje' => 'No se puede eliminar el libro: está actualmente prestado.'
            ]);
        }

 
    
        // Buscar el libro en la base de datos por su ISBN y eliminarlo    
        $libro = Libro::where('isbn', $req->isbn)->first();

        if ($libro) {
            $libro->delete();        
    
        }
    }

    # Función para PRESTAMO Y DEVOLUCIÓN /////////////////////////  
    public function libroResPresDev(Request $req)
    {

        $accion = $req->input('accion');   // "prestar" o "devolver"
        $isbn   = $req->input('isbn');     // se envía desde el botón

        // Recuperar usuario de la sesión
        $persona = session()->get('persona');

        if (!$persona) {
            return view('welcome', ['mensaje' => 'Usuario no autenticado']);
        }

        // Prestar
        if ($accion === 'prestar') {

            $persona = session()->get('persona');

            // Crear registro de préstamo
            $prestamo = new PrestamoLibro();
            $prestamo->dni = $persona->dni;
            $prestamo->isbn = $isbn;
            $prestamo->fecha_inicio_prestamo = Carbon::now();
            $prestamo->fecha_fin_prestamo = Carbon::now()->addDays(15);
            $prestamo->fecha_devolucion = NULL;
            $prestamo->estado = 'Prestado';
            $prestamo->save();

            // Actualizar estado del libro
            $libro = Libro::where('isbn', $isbn)->first();
            if ($libro) {
                $libro->estado = 'Prestado';
                $libro->save();
            } else {
                return view('error', ['mensaje' => 'No se encontró el libro con ISBN ' . $isbn]);
            }

            $catTodosLib = Libro::orderByDesc('valoracion')->get();
            $librosTodos = ['catTodosLib' => $catTodosLib];
            return view('libro_catalogo', $librosTodos);
        }

        // Devolver
        if ($accion === 'devolver') {
            // Buscar préstamo activo para este libro y usuario
            $prestamo = PrestamoLibro::where('isbn', $isbn)
                ->where('dni', $persona->dni)
                ->where('estado', 'Prestado') // Asegura que solo agarre el préstamo activo
                ->first();

            if ($prestamo) {
                // Actualizar préstamo a 'Disponible'
                $prestamo->update([
                    'fecha_devolucion' => Carbon::now(),
                    'estado' => 'Disponible'
                ]);

                // Actualizar estado y valoración del libro
                $libro = Libro::where('isbn', $isbn)->first();

                if ($libro) {
                    $valorUsuario = floatval($req->input('valoracion_usuario'));
                    $prestamosActuales = intval($libro->prestamos);
                    $valoracionActual = floatval($libro->valoracion);

                    // Evitar errores si el libro nunca ha sido valorado y tiene valoracion 0
                    if ($prestamosActuales === 0) {
                        $nuevaValoracion = $valorUsuario;
                    } else {
                        $nuevaValoracion = (($valoracionActual * $prestamosActuales) + $valorUsuario) / ($prestamosActuales + 1);
                    }

                    $libro->update([
                        'estado' => 'Disponible',
                        'prestamos' => $prestamosActuales + 1,
                        'valoracion' => $nuevaValoracion
                    ]);
                }

                // Obtener los libros que le quedan prestados al usuario
                $librosPrestadosIsbn = PrestamoLibro::where('dni', $persona->dni)
                    ->where('estado', 'Prestado') // Simplificado (evita el whereRaw si guardas en minúscula/mayúscula consistente)
                    ->whereNull('fecha_devolucion')
                    ->pluck('isbn')
                    ->toArray();

                $librosPrestados = Libro::whereIn('isbn', $librosPrestadosIsbn)->get();

                return view('persona_editar', [
                    'users' => $persona,
                    'librosPrestados' => $librosPrestados,
                    'mensaje' => 'Libro devuelto y valorado con éxito.'
                ]);
            } else {
                return redirect()->back()->with('error', 'No se encontró un préstamo activo para este libro.');
            }
        } 
    }
}
