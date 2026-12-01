<?php

namespace Database\Factories;

use App\Models\Cliente;
use Illuminate\Database\Eloquent\Factories\Factory;

class ClienteFactory extends Factory
{
    public function definition(): array
    {
        $tipo = fake()->randomElement(['Persona', 'Empresa']);

        if ($tipo == 'Empresa') {
            $empresa = fake()->randomElement([
                'Comercial Verde S.A.',
                'Supermercado El Ahorro',
                'Hotel Brisas del Mar',
                'Distribuidora del Norte',
                'Café Central',
                'Farmacia Salud Total',
            ]);
        } else {
            $empresa = null;
        }

        return [
            'user_id' => null,
            'nombre' => fake()->name(),
            'tipo_cliente' => $tipo,
            'identidad' => fake()->numerify('0801-199#-#####'),
            'telefono' => fake()->numerify('+504 ####-####'),
            'correo_electronico' => fake()->unique()->safeEmail(),
            'direccion' => fake()->randomElement([
                'Col. Palmira, Tegucigalpa',
                'Col. Miramontes, Tegucigalpa',
                'Bo. El Centro, La Ceiba',
                'Col. Trejo, San Pedro Sula',
                'Res. El Sauce, Tegucigalpa',
            ]),
            'nombre_empresa' => $empresa,
            'estado' => true,
        ];
    }
}