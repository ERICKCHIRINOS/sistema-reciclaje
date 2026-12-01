<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Cliente extends Model
{
    use HasFactory;

    protected $table = 'clientes';

    protected $fillable = [
        'user_id',
        'nombre',
        'tipo_cliente',
        'identidad',
        'telefono',
        'correo_electronico',
        'direccion',
        'nombre_empresa',
        'estado',
    ];

    protected $casts = [
        'estado' => 'boolean',
    ];

    public function user()
    {
        return $this->belongsTo(User::class, 'user_id');
    }

    public function operaciones()
    {
        return $this->hasMany(Operacion::class, 'cliente_id');
    }
}