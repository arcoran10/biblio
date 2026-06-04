<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\LibroControlador;
use App\Http\Controllers\PrestamoControlador;
use App\Http\Controllers\PersonaControlador;
use App\Http\Controllers\CatalogoControlador;
use App\Http\Controllers\BorrarSesionControlador;
use App\Http\Controllers\RecomendacionesControlador;


Route::get('/', [RecomendacionesControlador::class, 'recomendaciones']);

Route::get('/eventos', function () {
    return view('eventos');
})->name('eventos');

Route::get('/contacto', function () {
    return view('contacto');
})->name('contacto');

Route::get('/libros/gestion', [LibroControlador::class, 'libroComprobar'])->name('libro_registro');


Route::post('persona_comprobar', [PersonaControlador::class, 'personaComprobar']);
Route::post('persona_registrar', [PersonaControlador::class, 'personaCrear']);
Route::post('persona_editar', [PersonaControlador::class, 'personaEditar']);
Route::post('persona_eliminar', [PersonaControlador::class, 'personaEliminar']);

Route::post('libro_registrar', [LibroControlador::class, 'libroCrear']);
Route::post('libro_editar', [LibroControlador::class, 'libroEditar']);
Route::post('libro_filtro', [LibroControlador::class, 'libroFiltro']);
Route::post('libro_proceso', [LibroControlador::class, 'libroResPresDev']);
Route::post('libro_buscar', [LibroControlador::class, 'libroBuscar']);
Route::post('libro_crear', [LibroControlador::class, 'libroCrear']);
Route::post('libro_modificar', [LibroControlador::class, 'libroModificar']);



Route::match(['get', 'post'], '/libro_comprobar', [LibroControlador::class, 'libroComprobar'])
    ->name('libro.buscar');
Route::post('/libro_crear', [LibroControlador::class, 'libroCrear'])
    ->name('libro.crear');
Route::post('/libro_editar', [LibroControlador::class, 'libroEditar'])
    ->name('libro.editar');
Route::post('/libro_eliminar', [LibroControlador::class, 'libroEliminar'])
    ->name('libro.eliminar');


Route::post('comprobar_prestamo', [PrestamoControlador::class, 'prestamoMostrar']);
Route::post('registrar_prestamo', [PrestamoControlador::class, 'prestamoCrear']);
Route::post('validar_prestamo', [PrestamoControlador::class, 'prestamoEditar']);

Route::post('catalogo_mostrar_libros', [CatalogoControlador::class, 'catalogoMostrarLibros']);
Route::post('catalogo_filtros_libros', [CatalogoControlador::class, 'catalogoFiltrosLibros']);

Route::post('cerrar_sesion', [BorrarSesionControlador::class, 'borrarSesion']);
