<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Paquete extends Model
{
    use HasFactory, SoftDeletes;

    protected $table = 'paquetes';

    protected $fillable = [
        'nombre',
        'descripcion',
        'precio',
        'duracion',
        'estado',
    ];

    protected $casts = [
        'precio' => 'decimal:2',
        'estado' => 'boolean',
    ];

    public function materiales()
    {
        return $this->belongsToMany(
            Material::class,
            'paquete_material',
            'paquete_id',
            'material_id'
        );
    }

    public function operaciones()
    {
        return $this->hasMany(Operacion::class, 'paquete_id');
    }
}