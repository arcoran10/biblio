<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Libro extends Model
{
    use HasFactory;

    protected $table = 'libros';

    protected $primaryKey = 'isbn';
    public $incrementing = false;
    protected $keyType = 'string';
    public $timestamps = false;

    protected $fillable = [
        'isbn',
        'titulo',
        'autor',
        'editorial',
        'formato',
        'publicacion_anio',
        'edicion_anio',
        'edicion_numero',        
        'genero',
        'subgenero',
        'prestamos',
        'valoracion',
        'estado'
    ];

    public function prestamos()
    {
        return $this->hasMany(\App\Models\PrestamoLibro::class, 'isbn', 'isbn');
    }
}
