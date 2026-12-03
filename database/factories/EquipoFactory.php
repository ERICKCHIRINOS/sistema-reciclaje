<?php

namespace Database\Factories;

use App\Models\Equipo;
use Illuminate\Database\Eloquent\Factories\Factory;

class EquipoFactory extends Factory
{
    public function definition(): array
    {
        $lista = [
            'Camión recolector' => ['Transporte', 'Camión equipado para rutas de recolección.'],
            'Vehículo de transporte' => ['Transporte', 'Pick-up para recolecciones en comercios y oficinas.'],
            'Contenedores de reciclaje' => ['Almacenamiento', 'Contenedores con ruedas separados por color.'],
            'Prensa compactadora' => ['Compactación', 'Prensa hidráulica para compactar cartón y plástico.'],
            'Trituradora de plástico' => ['Procesamiento', 'Máquina para triturar envases plásticos.'],
            'Banda transportadora' => ['Clasificación', 'Banda para separación manual de materiales.'],
            'Báscula industrial' => ['Pesaje', 'Báscula digital para pesar los kilogramos recibidos.'],
            'Carretillas de carga' => ['Almacenamiento', 'Carretillas metálicas para mover pacas en planta.'],
        ];

        $nombre = fake()->unique()->randomElement(array_keys($lista));
        $estado = fake()->randomElement(['Activo', 'Activo', 'Activo', 'En mantenimiento', 'Fuera de servicio']);
        $total = fake()->numberBetween(2, 8);

        if ($estado == 'Fuera de servicio') {
            $disponible = 0;
        } elseif ($estado == 'En mantenimiento') {
            $disponible = $total - 1;
        } else {
            $disponible = fake()->numberBetween(1, $total);
        }

        return [
            'nombre' => $nombre,
            'categoria' => $lista[$nombre][0],
            'descripcion' => $lista[$nombre][1],
            'codigo' => 'EQ-' . fake()->unique()->numerify('####'),
            'cantidad_total' => $total,
            'cantidad_disponible' => $disponible,
            'fecha_adquisicion' => fake()->dateTimeBetween('-2 years', '-1 month')->format('Y-m-d'),
            'estado' => $estado,
        ];
    }
}