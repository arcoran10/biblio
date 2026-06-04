<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Schema;
use App\Models\Libro;
use App\Models\PrestamoLibro;



class CatalogoControlador extends Controller
{

    //////////// CATALOGO LIBROS ////////////////////////////////
    public function catalogoMostrarLibros(Request $req)
    {
        if ($req->has('mostrar_catalogo_libro')) {
            $catTodosLib = Libro::orderByDesc('valoracion')->get();
            $librosTodos = ['catTodosLib' => $catTodosLib];
            return view('libro_catalogo', $librosTodos);
        }
    }

    public function catalogoFiltrosLibros(Request $req)
    {

        $genero = $req->input('filtro_libro_genero');
        $subgenero = $req->input('filtro_libro_subgenero');
        $formato = $req->input('filtro_libro_formato');
        $estado = $req->input('filtro_libro_estado');
        $valoracion = $req->input('filtro_libro_valoracion');
        $busquedaLibre = $req->input('filtro_libro_busquedaLibre');

        $catTodosLib = Libro::orderBy('titulo');

        if (!empty($genero)) {
            $catTodosLib->where('genero', $genero);
        }

        if (!empty($subgenero)) {
            $catTodosLib->where('subgenero', $subgenero);
        }

        if (!empty($formato)) {
            $catTodosLib->where('formato', $formato);
        }

        if (!empty($estado)) {
            $catTodosLib->where('estado', $estado);
        }

        if ($valoracion !== null && $valoracion !== '') {
            $catTodosLib->where('valoracion', '>=', $valoracion);
        }

        if (!empty($busquedaLibre)) {
            $columnas = Schema::getColumnListing('libros');

            $catTodosLib->where(function ($q) use ($columnas, $busquedaLibre) {
                foreach ($columnas as $i => $col) {
                    if ($i === 0) {
                        $q->where($col, 'like', "%$busquedaLibre%");
                    } else {
                        $q->orWhere($col, 'like', "%$busquedaLibre%");
                    }
                }
            });
        }
        $librosTodos = $catTodosLib->get();


        

        return view('libro_catalogo', [
            'catTodosLib' => $librosTodos
        ]);
    }
}
