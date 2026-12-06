<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Material extends Model
{
    use HasFactory, SoftDeletes;

    protected $table = 'materiales';

    protected $fillable = [
        'nombre',
        'categoria',
        'descripcion',
        'unidad_medida',
        'precio_referencia',
        'estado',
    ];

    protected $casts = [
        'precio_referencia' => 'decimal:2',
        'estado' => 'boolean',
    ];

    public function paquetes()
    {
        return $this->belongsToMany(
            Paquete::class,
            'paquete_material',
            'material_id',
            'paquete_id'
        );
    }

    public function operaciones()
    {
        return $this->belongsToMany(
            Operacion::class,
            'operacion_material',
            'material_id',
            'operacion_id'
        )->withPivot(['cantidad_kg', 'precio_unitario', 'subtotal']);
    }
}