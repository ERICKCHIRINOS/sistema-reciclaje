<?php

namespace Database\Seeders;

use App\Models\Cliente;
use App\Models\Empleado;
use App\Models\Equipo;
use App\Models\Material;
use App\Models\Operacion;
use App\Models\Pago;
use App\Models\Paquete;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        User::create([
            'name' => 'Admin CicloDEC',
            'email' => 'admin@ciclodec.com',
            'email_verified_at' => now(),
            'password' => Hash::make('password'),
            'role' => 'administrador',
            'estado' => true,
        ]);

        $user_empleado = User::create([
            'name' => 'Carlos Mendoza',
            'email' => 'empleado@ciclodec.com',
            'email_verified_at' => now(),
            'password' => Hash::make('password'),
            'role' => 'empleado',
            'estado' => true,
        ]);

        Empleado::create([
            'user_id' => $user_empleado->id,
            'nombre' => $user_empleado->name,
            'identidad' => '0801-1995-00112',
            'telefono' => '+504 9988-7766',
            'cargo' => 'Supervisor de Recolección',
            'fecha_contratacion' => '2025-01-15',
            'estado' => true,
        ]);

        $user_cliente = User::create([
            'name' => 'Sofía Castellanos',
            'email' => 'cliente@ciclodec.com',
            'email_verified_at' => now(),
            'password' => Hash::make('password'),
            'role' => 'cliente',
            'estado' => true,
        ]);

        Cliente::create([
            'user_id' => $user_cliente->id,
            'nombre' => $user_cliente->name,
            'tipo_cliente' => 'Persona',
            'identidad' => '0801-2000-12345',
            'telefono' => '+504 9876-5432',
            'correo_electronico' => $user_cliente->email,
            'direccion' => 'Col. Palmira, Tegucigalpa',
            'nombre_empresa' => null,
            'estado' => true,
        ]);

        $materiales = Material::factory(8)->create();
        Equipo::factory(8)->create();
        $paquetes = Paquete::factory(5)->create();

        foreach ($paquetes as $paquete) {
            $ids = $materiales->random(3)->pluck('id');
            $paquete->materiales()->sync($ids);
        }

        Empleado::factory(4)->create();
        Cliente::factory(10)->create();

        $operaciones = Operacion::factory(20)->create();

        foreach ($operaciones as $operacion) {
            $total = 0;

            if ($operacion->paquete_id != null) {
                $total += $operacion->paquete->precio;
            }

            $elegidos = $materiales->random(2);
            foreach ($elegidos as $mat) {
                $cantidad = fake()->randomFloat(2, 10, 80);
                $precio = $mat->precio_referencia;
                $subtotal = round($cantidad * $precio, 2);

                $operacion->materiales()->attach($mat->id, [
                    'cantidad_kg' => $cantidad,
                    'precio_unitario' => $precio,
                    'subtotal' => $subtotal,
                ]);

                $total += $subtotal;
            }

            $operacion->update([
                'presupuesto_total' => round($total, 2),
            ]);
        }

        foreach ($operaciones as $operacion) {
            if ($operacion->estado == 'Finalizada') {
                Pago::factory()->create([
                    'operacion_id' => $operacion->id,
                    'monto' => $operacion->presupuesto_total,
                    'observacion' => 'Pago completo.',
                ]);
            } elseif ($operacion->estado == 'En proceso' || $operacion->estado == 'Programada') {
                Pago::factory()->create([
                    'operacion_id' => $operacion->id,
                    'monto' => round($operacion->presupuesto_total / 2, 2),
                    'observacion' => 'Anticipo del 50%.',
                ]);
            }
        }
    }
}