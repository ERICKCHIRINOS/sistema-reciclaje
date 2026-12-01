<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Equipo extends Model
{
    use HasFactory;

    protected $table = 'equipos';

    protected $fillable = [
        'nombre',
        'categoria',
        'descripcion',
        'codigo',
        'cantidad_total',
        'cantidad_disponible',
        'fecha_adquisicion',
        'estado',
    ];

    protected $casts = [
        'cantidad_total' => 'integer',
        'cantidad_disponible' => 'integer',
        'fecha_adquisicion' => 'date',
    ];
}