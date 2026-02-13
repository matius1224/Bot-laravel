<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Ciudadano extends Model
{
    protected $fillable = [
        'nombre_completo',
        'documento_pasaporte',
        'correo',
        'telefono',
    ];
}
