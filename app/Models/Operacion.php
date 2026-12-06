<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Operacion extends Model
{
    use HasFactory, SoftDeletes;

    protected $table = 'operaciones';

    protected $fillable = [
        'cliente_id',
        'paquete_id',
        'empleado_id',
        'numero_operacion',
        'fecha_solicitud',
        'fecha_recoleccion',
        'ubicacion',
        'tipo_operacion',
        'descripcion',
        'presupuesto_total',
        'estado',
        'observaciones',
    ];

    protected $casts = [
        'fecha_solicitud' => 'date',
        'fecha_recoleccion' => 'date',
        'presupuesto_total' => 'decimal:2',
    ];

    public function cliente()
    {
        return $this->belongsTo(Cliente::class, 'cliente_id');
    }

    public function paquete()
    {
        return $this->belongsTo(Paquete::class, 'paquete_id');
    }

    public function empleado()
    {
        return $this->belongsTo(Empleado::class, 'empleado_id');
    }

    public function pagos()
    {
        return $this->hasMany(Pago::class, 'operacion_id');
    }

    public function materiales()
    {
        return $this->belongsToMany(
            Material::class,
            'operacion_material',
            'operacion_id',
            'material_id'
        )->withPivot(['cantidad_kg', 'precio_unitario', 'subtotal']);
    }

    //Métodos de negocio para pagos y vistas
    public function totalPagado(): float
    {
        return (float) $this->pagos()->sum('monto');
    }

    public function saldoPendiente(): float
    {
        return max(0, (float) $this->presupuesto_total - $this->totalPagado());
    }

    public function estaPagada(): bool
    {
        return $this->saldoPendiente() <= 0 && (float) $this->presupuesto_total > 0;
    }
}