<?php

namespace Database\Factories;

use App\Models\Empleado;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;

class EmpleadoFactory extends Factory
{
    public function definition(): array
    {
        $nombre = fake()->name();

        $user = User::factory()->create([
            'name' => $nombre,
            'role' => 'empleado',
        ]);

        return [
            'user_id' => $user->id,
            'nombre' => $nombre,
            'identidad' => fake()->unique()->numerify('0801-199#-#####'),
            'telefono' => fake()->numerify('+504 9###-####'),
            'cargo' => fake()->randomElement([
                'Supervisor de Recolección',
                'Operador de Planta',
                'Conductor de Ruta',
                'Asistente Administrativo',
            ]),
            'fecha_contratacion' => fake()->dateTimeBetween('-2 years', '-1 month')->format('Y-m-d'),
            'estado' => true,
        ];
    }
}