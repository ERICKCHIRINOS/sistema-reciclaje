<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

class User extends Authenticatable
{
    use HasFactory, Notifiable;

    protected $fillable = [
        'name',
        'email',
        'password',
        'role',
        'estado',
    ];

    protected $hidden = [
        'password',
        'remember_token',
    ];

    protected $casts = [
        'email_verified_at' => 'datetime',
        'password' => 'hashed',
        'estado' => 'boolean',
    ];

    public function cliente()
    {
        return $this->hasOne(Cliente::class, 'user_id');
    }

    public function empleado()
    {
        return $this->hasOne(Empleado::class, 'user_id');
    }

    public function pagosRegistrados()
    {
        return $this->hasMany(Pago::class, 'user_id');
    }

    //Métodos auxiliares para middlewares y vistas Blade
    public function esAdministrador(): bool
    {
        return $this->role === 'administrador';
    }

    public function esEmpleado(): bool
    {
        return $this->role === 'empleado';
    }

    public function esCliente(): bool
    {
        return $this->role === 'cliente';
    }
}