<?php

namespace Database\Factories;

use App\Models\Cliente;
use App\Models\Empleado;
use App\Models\Operacion;
use App\Models\Paquete;
use Illuminate\Database\Eloquent\Factories\Factory;

class OperacionFactory extends Factory
{
    public function definition(): array
    {
        $fecha_solicitud = fake()->dateTimeBetween('-4 months', 'now');
        $estado = fake()->randomElement(['Pendiente', 'Programada', 'En proceso', 'Finalizada', 'Cancelada']);

        if ($estado == 'Pendiente') {
            $fecha_recoleccion = null;
            $empleado_id = null;
        } else {
            $fecha_recoleccion = fake()->dateTimeBetween($fecha_solicitud, '+7 days')->format('Y-m-d');
            $empleado_id = Empleado::inRandomOrder()->first()->id;
        }

        if (fake()->boolean(60)) {
            $paquete_id = Paquete::inRandomOrder()->first()->id;
        } else {
            $paquete_id = null;
        }

        return [
            'cliente_id' => Cliente::inRandomOrder()->first()->id,
            'paquete_id' => $paquete_id,
            'empleado_id' => $empleado_id,
            'numero_operacion' => 'OP-2026-' . fake()->unique()->numerify('####'),
            'fecha_solicitud' => $fecha_solicitud->format('Y-m-d'),
            'fecha_recoleccion' => $fecha_recoleccion,
            'ubicacion' => fake()->randomElement([
                'Col. Miramontes, calle principal, Tegucigalpa',
                'Bo. La Isla, zona comercial, La Ceiba',
                'Col. Trejo, 10 calle, San Pedro Sula',
                'Blvd. Morazán, edificio corporativo, Tegucigalpa',
            ]),
            'tipo_operacion' => fake()->randomElement([
                'Recolección',
                'Clasificación',
                'Transporte',
                'Procesamiento',
                'Gestión integral',
            ]),
            'descripcion' => fake()->randomElement([
                'Recolección de botellas PET y cartón corrugado.',
                'Retiro de materiales reciclables clasificados.',
                'Gestión integral de residuos comerciales.',
                'Recolección de latas de aluminio y papel de oficina.',
            ]),
            'presupuesto_total' => 0,
            'estado' => $estado,
            'observaciones' => 'Registro generado para pruebas del sistema.',
        ];
    }
}