<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

use App\Models\PrestamoLibro;
use App\Models\Libro;
use App\Models\Persona;

class RecomendacionesControlador extends Controller
{

    public function recomendaciones()
    {
        $persona = session()->get('persona');

        $top5valorados = Libro::orderByDesc('valoracion')->limit(5)->get();
        $top5prestados = Libro::orderByDesc('prestamos')->limit(5)->get();

        // SIEMPRE existe (evita error en la vista)
        $librosRecomendados = collect();

        if ($persona) {

            $prestamosUsuario = PrestamoLibro::where('dni', $persona->dni)->get();

            if ($prestamosUsuario->count() > 0) {

                $isbnPrestados = $prestamosUsuario->pluck('isbn');

                
// Género más prestado  //////////////////////////////////////                
                $generoTop = PrestamoLibro::where('dni', $persona->dni)
                    ->join('libros', 'prestamo_libros.isbn', '=', 'libros.isbn')
                    ->select('libros.genero', DB::raw('COUNT(*) as total'))
                    ->groupBy('libros.genero')
                    ->orderByDesc('total')
                    ->value('libros.genero');


                
// Autor más prestado ////////////////////////////////////////////////                
                $autorTop = PrestamoLibro::where('dni', $persona->dni)
                    ->join('libros', 'prestamo_libros.isbn', '=', 'libros.isbn')
                    ->select('libros.autor', DB::raw('COUNT(*) as total'))
                    ->groupBy('libros.autor')
                    ->orderByDesc('total')
                    ->value('libros.autor');

  
// Libros por género ///////////////////////////////////////////////////               
                $recoGenero = Libro::where('genero', $generoTop)
                    ->whereNotIn('isbn', $isbnPrestados)
                    ->orderByDesc('valoracion')
                    ->limit(3)
                    ->get();

                $isbnGenero = $recoGenero->pluck('isbn');

                
// Libros por autor que no esten en la lista de libros por género /////////////////////////////
// para que no esté el mismo libro 2 veces recomendado.           /////////////////////////////                  
                $recoAutor = Libro::where('autor', $autorTop)
                    ->whereNotIn('isbn', $isbnPrestados)
                    ->whereNotIn('isbn', $isbnGenero)
                    ->orderByDesc('valoracion')
                    ->limit(3)
                    ->get();

             
// Unir en una sola ///////////////////////////////////////////////////                
                $librosRecomendados = $recoGenero->concat($recoAutor);
            }
        }

        return view('welcome', [
            'top5valorados' => $top5valorados,
            'top5prestados' => $top5prestados,
            'librosRecomendados' => $librosRecomendados
        ]);
    }
}
