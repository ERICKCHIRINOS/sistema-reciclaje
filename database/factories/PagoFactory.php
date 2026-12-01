<?php

namespace Database\Factories;

use App\Models\Operacion;
use App\Models\Pago;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;

class PagoFactory extends Factory
{
    public function definition(): array
    {
        $metodo = fake()->randomElement([
            'Efectivo',
            'Transferencia bancaria',
            'Depósito bancario',
            'Pago con tarjeta',
        ]);

        if ($metodo == 'Efectivo') {
            $referencia = null;
        } else {
            $referencia = 'REF-' . fake()->numerify('######');
        }

        return [
            'operacion_id' => Operacion::inRandomOrder()->first()->id,
            'user_id' => User::whereIn('role', ['administrador', 'empleado'])->inRandomOrder()->first()->id,
            'fecha_pago' => fake()->dateTimeBetween('-2 months', 'now')->format('Y-m-d'),
            'monto' => fake()->randomFloat(2, 100, 1000),
            'metodo_pago' => $metodo,
            'referencia' => $referencia,
            'observacion' => 'Pago aplicado correctamente.',
        ];
    }
}