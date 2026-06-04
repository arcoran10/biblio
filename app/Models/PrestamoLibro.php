<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class PrestamoLibro extends Model
{
    use HasFactory;

    protected $table = 'prestamo_libros';

    protected $primaryKey = 'id_prestamo_libro';
    public $incrementing = true;
    protected $keyType = 'int';
    public $timestamps = false;

    protected $fillable = [
        'id_prestamo_libro',
        'dni',
        'isbn',
        'estado',
        'fecha_inicio_prestamo',
        'fecha_fin_prestamo',
        'fecha_devolucion'
    ];
}
