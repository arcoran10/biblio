<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Usuario extends Model
{
    use HasFactory;

    protected $table = 'usuarios';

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
        'contrasenia'
    ];
}
