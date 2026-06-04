<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Persona extends Model
{
    use HasFactory;

    protected $table = 'personas';

    protected $primaryKey = 'dni';
    public $incrementing = false;
    protected $keyType = 'string';
    public $timestamps = false;

    protected $fillable = [
        'dni',
        'nombre',
        'apellidos',
        'email',
        'edad',
        'direccion',
        'poblacion',
        'telefono',
        'rol',
        'contrasenia'
    ];
}
